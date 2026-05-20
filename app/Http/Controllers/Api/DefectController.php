<?php

namespace App\Http\Controllers\Api;

use App\Models\Asset;
use App\Models\Actionlog;
use App\Models\Statuslabel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Transformers\ActionlogsTransformer;
use App\Helpers\Helper;

class DefectController extends Controller
{
    /**
     * Store a newly created defect in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'defect_severity' => 'required|in:mineur,important,critique',
            'defect_category' => 'required|in:autre,respiratoire,flottabilite,vision,protection,propulsion,instrumentation',
            'defect_description' => 'required|string|max:65535',
        ]);

        $asset = Asset::findOrFail($validated['asset_id']);
        // Autoriser si l'utilisateur a la permission granulaire 'defects.create',
        // OU s'il possède au moins l'un de ces droits sur l'actif: update, checkin, checkout, audit.
        // Sinon, retomber sur l'autorisation standard d'édition de l'actif.
        $user = auth()->user();
        $hasDefectCreate = false;
        if ($user && method_exists($user, 'hasAccess')) {
            try {
                $hasDefectCreate = (bool) $user->hasAccess('defects.create');
            } catch (\Throwable $e) {
                $hasDefectCreate = false;
            }
        }
        $canAnyAssetAction = false;
        if ($user) {
            try {
                $canAnyAssetAction = (
                    $user->can('update', $asset) ||
                    $user->can('checkin', $asset) ||
                    $user->can('checkout', $asset) ||
                    $user->can('audit', $asset)
                );
            } catch (\Throwable $e) {
                $canAnyAssetAction = false;
            }
        }
        if (!$hasDefectCreate && !$canAnyAssetAction) {
            $this->authorize('update', $asset);
        }

        // Construire le message de défaut structuré
        $defectNote = '[DÉFAUT]';
        $defectNote .= ' [GRAVITÉ:' . strtoupper($validated['defect_severity']) . ']';
        $defectNote .= ' [CATÉGORIE:' . strtoupper($validated['defect_category']) . ']';
        $defectNote .= ' ' . $validated['defect_description'];

        // Créer l'entrée dans action_logs
        $actionlog = new Actionlog();
        $actionlog->item_type = \App\Models\Asset::class;
        $actionlog->item_id = $asset->id;
        $actionlog->action_type = 'defect_declaration';
        $actionlog->note = $defectNote;
        $actionlog->created_by = auth()->id();
        $actionlog->created_at = now();
        $actionlog->save();

        // Mettre l'actif en statut "En attente" (pending)
        try {
            // Essayer de trouver un statut dont le nom contient "attente"
            $pendingStatus = Statuslabel::where('pending', 1)
                ->where('archived', 0)
                ->where('deployable', 0)
                ->orderByRaw("CASE WHEN LOWER(name) LIKE '%attente%' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->first();
            if ($pendingStatus) {
                $asset->status_id = $pendingStatus->id;
                $asset->save();
            }
        } catch (\Exception $e) {
            \Log::warning("Impossible de passer l'actif en statut 'En attente'", [
                'asset_id' => $asset->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Journalisation pour le suivi
        \Log::info('Défaillance déclarée', [
            'asset_id' => $asset->id,
            'asset_tag' => $asset->asset_tag,
            'severity' => $validated['defect_severity'],
            'category' => $validated['defect_category'],
            'description' => $validated['defect_description'],
            'user_id' => auth()->id(),
            'new_status_id' => $asset->status_id ?? null,
        ]);

        // Retourner une réponse JSON pour l'AJAX ou redirection classique
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Défaillance signalée avec succès. Elle apparaîtra dans la synthèse des défauts.',
                'asset' => [
                    'id' => $asset->id,
                    'status_id' => $asset->status_id,
                ]
            ]);
        }
        
        return redirect()->route('hardware.show', $asset->id)
            ->with('success', 'Défaillance signalée avec succès. Elle apparaîtra dans la synthèse des défauts.');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Actionlog::class);

        $defects = Actionlog::with(['item', 'target', 'adminuser', 'acknowledgedBy'])
            ->where('action_type', 'defect_declaration')
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('defects.index', compact('defects'));
    }

    /**
     * Get all defects for a specific asset
     *
     * @param int $assetId
     * @return \Illuminate\Http\Response
     */
    public function getByAsset($assetId)
    {
        try {
            \Log::info('Début de getByAsset', ['asset_id' => $assetId]);
            
            $asset = Asset::findOrFail($assetId);
            $this->authorize('view', $asset);

            // Vérifier si la classe Actionlog existe
            if (!class_exists(Actionlog::class)) {
                \Log::error('La classe Actionlog n\'existe pas');
                return response()->json(['error' => 'Erreur interne du serveur'], 500);
            }

            // Récupérer uniquement les défauts actifs (exclure les obsolètes et ceux déjà traités)
            // Afficher les défauts encore "ouverts". Inclure les enregistrements historiques identifiables
            // par la présence de tags dans la note (GRAVITÉ/CATÉGORIE), pas uniquement ceux créés via
            // action_type = defect_declaration.
            $defects = Actionlog::with(['adminuser', 'acknowledgedBy'])
                ->where(function($q){
                    $q->where('item_type', '=', 'App\\Models\\Asset')
                      ->orWhere('item_type', 'like', '%Asset')
                      ->orWhere('item_type', '=', 'asset')
                      ->orWhere('item_type', '=', 'assets');
                })
                ->where('item_id', '=', $assetId)
                // Inclure soit les nouveaux défauts, soit les historiques avec tags
                ->where(function($q){
                    $q->where('action_type', 'defect_declaration')
                      ->orWhere(function($q2){
                          // Legacy: n'inclure que les notes qui contiennent explicitement un tag défaut
                          $q2->where(function($q3){
                                  $q3->where('note', 'like', '%[DÉFAUT]%')
                                     ->orWhere('note', 'like', '%[DEFAUT]%')
                                     ->orWhere('note', 'like', '%[DEFECT]%');
                              })
                              ->whereNotIn('action_type', ['defect_obsolete','defect_status_change','defect_deleted']);
                      });
                })
                // Exclure les entrées déjà traitées (résolu/non réparable)
                ->where(function($q){
                    $q->whereNull('is_acknowledged')
                      ->orWhere('is_acknowledged', false);
                })
                // Sécurité supplémentaire: exclure si la note contient n'importe où un marqueur de traitement/suppression
                ->where(function($q){
                    $q->where('note', 'not like', '%[RÉSOLU]%')
                      ->where('note', 'not like', '%[Résolu]%')
                      ->where('note', 'not like', '%[RESOLU]%')
                      ->where('note', 'not like', '%[RESOLVED]%')
                      ->where('note', 'not like', '%[NON RÉPARABLE]%')
                      ->where('note', 'not like', '%[Non réparable]%')
                      ->where('note', 'not like', '%[NON REPARABLE]%')
                      ->where('note', 'not like', '%[UNREPAIRABLE]%')
                      ->where('note', 'not like', '%[SUPPRIMÉ]%')
                      ->where('note', 'not like', '%[SUPPRIME]%')
                      ->where('note', 'not like', '%[DELETED]%');
                })
                ->orderBy('created_at', 'desc')
                ->get();

            // Fallback: si rien trouvé, élargir la recherche aux notes avec tag défaut explicite uniquement
            if ($defects->count() === 0) {
                $defects = Actionlog::with(['adminuser', 'acknowledgedBy'])
                    ->where(function($q){
                        $q->where('item_type', '=', 'App\\Models\\Asset')
                          ->orWhere('item_type', 'like', '%Asset')
                          ->orWhere('item_type', '=', 'asset')
                          ->orWhere('item_type', '=', 'assets');
                    })
                    ->where('item_id', '=', $assetId)
                    ->where(function($q){
                        $q->where('note', 'like', '%[DÉFAUT%')
                          ->orWhere('note', 'like', '%[DEFAUT%')
                          ->orWhere('note', 'like', '%[DEFECT%');
                    })
                    ->whereNotIn('action_type', ['defect_obsolete','defect_status_change','defect_deleted'])
                    ->where(function($q){
                        $q->where('note', 'not like', '%[RÉSOLU]%')
                          ->where('note', 'not like', '%[RESOLU]%')
                          ->where('note', 'not like', '%[RESOLVED]%')
                          ->where('note', 'not like', '%[NON RÉPARABLE]%')
                          ->where('note', 'not like', '%[NON REPARABLE]%')
                          ->where('note', 'not like', '%[UNREPAIRABLE]%')
                          ->where('note', 'not like', '%[SUPPRIMÉ]%')
                          ->where('note', 'not like', '%[SUPPRIME]%')
                          ->where('note', 'not like', '%[DELETED]%');
                    })
                    ->orderBy('created_at', 'desc')
                    ->limit(50)
                    ->get();
            }

            \Log::info('Défauts trouvés', ['count' => $defects->count()]);

            // Formatage des données
            $rows = [];
            $seen = [];
            foreach ($defects as $defect) {
                try {
                    // Informations de l'utilisateur qui a déclaré le défaut (créateur)
                    $userData = null;
                    if ($defect->adminuser) {
                        $userData = [
                            'id' => $defect->adminuser->id,
                            'name' => $defect->adminuser->getFullNameAttribute(),
                            'first_name' => $defect->adminuser->first_name,
                            'last_name' => $defect->adminuser->last_name,
                        ];
                    }

                    // Informations de l'utilisateur qui a traité le défaut
                    $acknowledgedByData = null;
                    if ($defect->acknowledgedBy) {
                        $acknowledgedByData = [
                            'id' => $defect->acknowledgedBy->id,
                            'name' => $defect->acknowledgedBy->getFullNameAttribute(),
                        ];
                    }

                    // Extraire les informations structurées de la note
                    $severity = null;
                    $category = null;
                    $description = $defect->note;
                    $status = 'open';
                    
                    // Détecter le statut basé sur le préfixe de la note (pour robustesse, même si on a filtré)
                    if (preg_match('/^\[RÉSOLU\]/i', $defect->note)) {
                        $status = 'resolved';
                        $description = trim(str_ireplace('[RÉSOLU]', '', $defect->note));
                    } elseif (preg_match('/^\[NON RÉPARABLE\]/i', $defect->note)) {
                        $status = 'unrepairable';
                        $description = trim(str_ireplace('[NON RÉPARABLE]', '', $defect->note));
                    } elseif ($defect->is_acknowledged) {
                        $status = 'acknowledged';
                    }
                    
                    // Extraire la gravité et la catégorie des notes
                    if (preg_match('/\[GRAVITÉ:([^\]]+)\]/i', $description, $matches)) {
                        $severity = strtolower(trim($matches[1]));
                        $description = trim(preg_replace('/\[GRAVITÉ:[^\]]+\]/i', '', $description));
                    }
                    
                    if (preg_match('/\[CATÉGORIE:([^\]]+)\]/i', $description, $matches)) {
                        $category = strtolower(trim($matches[1]));
                        $description = trim(preg_replace('/\[CATÉGORIE:[^\]]+\]/i', '', $description));
                    }

                    // Extraire la gravité et la catégorie si présentes
                    if (preg_match('/\[GRAVITÉ:([^\]]+)\]/i', $defect->note, $matches)) {
                        $severity = strtolower(trim($matches[1]));
                    }
                    
                    if (preg_match('/\[CATÉGORIE:([^\]]+)\]/i', $defect->note, $matches)) {
                        $category = strtolower(trim($matches[1]));
                    }

                    // Nettoyer la description des balises (corrige le libellé DÉFAUT)
                    $description = $defect->note;
                    $description = preg_replace('/\[DÉFAUT\]\s*/i', '', $description);
                    $description = preg_replace('/\[GRAVITÉ:[^\]]+\]/i', '', $description);
                    $description = preg_replace('/\[CATÉGORIE:[^\]]+\]/i', '', $description);
                    $description = trim($description);

                    // Clé de déduplication basique sur note nettoyée + date (minute)
                    $dedupKey = md5(mb_strtolower($description, 'UTF-8').'|'.($defect->created_at->format('Y-m-d H:i')));
                    if (isset($seen[$dedupKey])) {
                        continue; // ignorer doublon
                    }
                    $seen[$dedupKey] = true;

                    $rows[] = [
                        'id' => $defect->id,
                        'created_at' => $defect->created_at->format('d/m/Y H:i'),
                        'created_at_iso' => $defect->created_at->toIso8601String(),
                        'note' => $description,
                        'severity' => $severity,
                        'category' => $category,
                        'status' => $status,
                        'user' => $userData,
                        'acknowledged_by' => $acknowledgedByData,
                        'raw_note' => $defect->note, // Pour le débogage
                        'is_acknowledged' => (bool)$defect->is_acknowledged,
                        'acknowledged_at' => $defect->acknowledged_at ? $defect->acknowledged_at->format('d/m/Y H:i') : null,
                        'acknowledgement_notes' => $defect->acknowledgement_notes
                    ];
                } catch (\Exception $e) {
                    \Log::error('Erreur lors du formatage d\'un défaut', [
                        'defect_id' => $defect->id,
                        'error' => $e->getMessage()
                    ]);
                    continue;
                }
            }

            $response = [
                'total' => count($rows),
                'rows' => $rows
            ];

            \Log::info('Réponse JSON préparée', ['total' => count($rows)]);
            return response()->json($response);

        } catch (\Exception $e) {
            \Log::error('Erreur dans getByAsset', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Une erreur est survenue lors de la récupération des défauts',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified defect status.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $actionlog = Actionlog::findOrFail($id);
        $asset = $actionlog->item;
        
        if (!$asset) {
            return response()->json([
                'success' => false,
                'message' => 'L\'équipement associé à ce défaut n\'existe plus.'
            ], 404);
        }
        
        $this->authorize('update', $asset);

        $status = $request->input('status');
        $statusText = '';
        $statusPrefix = '';

        switch ($status) {
            case 'resolved':
                $statusText = 'Résolu';
                $statusPrefix = '[Résolu] ';
                break;
            case 'unrepairable':
                $statusText = 'Non réparable';
                $statusPrefix = '[Non réparable] ';
                break;
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Statut invalide.'
                ], 400);
        }

        // Vérifie si le défaut n'est pas déjà marqué comme résolu ou non réparable
        if (!preg_match('/^\[RÉSOLU\]|^\[NON RÉPARABLE\]/i', $actionlog->note)) {
            $actionlog->note = $statusPrefix . $actionlog->note;
            $actionlog->is_acknowledged = true;
            $actionlog->acknowledged_by = auth()->id();
            $actionlog->acknowledged_at = now();
            $actionlog->save();

            // Ajouter une note de suivi
            $followUp = new Actionlog();
            $followUp->item_type = get_class($asset);
            $followUp->item_id = $asset->id;
            $followUp->action_type = 'defect_status_change';
            $followUp->note = "Défaut marqué comme " . strtolower($statusText) . " (ID: $id)";
            $followUp->created_by = auth()->id();
            $followUp->save();

            return response()->json([
                'success' => true,
                'message' => 'Le statut du défaut a été mis à jour avec succès.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Ce défaut a déjà été traité.'
        ], 400);
    }

    /**
     * Remove the specified defect from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $actionlog = Actionlog::findOrFail($id);
        $asset = $actionlog->item;
        
        $this->authorize('delete', $asset);

        // Ajouter une note de suivi avant la suppression
        $followUp = new Actionlog();
        $followUp->item_type = get_class($asset);
        $followUp->item_id = $asset->id;
        $followUp->action_type = 'defect_deleted';
        $followUp->note = "Défaut supprimé: " . substr($actionlog->note, 0, 100) . (strlen($actionlog->note) > 100 ? '...' : '');
        $followUp->created_by = auth()->id();
        $followUp->save();

        // Supprimer le défaut
        $actionlog->delete();

        // Si plus aucun défaut ouvert ne subsiste pour cet actif, repasser l'actif en statut "Disponible"
        try {
            $openDefectsCount = Actionlog::where('item_type', '=', 'App\\Models\\Asset')
                ->where('item_id', '=', $asset->id)
                ->where('action_type', 'defect_declaration')
                ->where(function($q){
                    $q->whereNull('is_acknowledged')->orWhere('is_acknowledged', false);
                })
                ->count();

            if ($openDefectsCount === 0) {
                $deployable = Statuslabel::where('pending', 0)
                    ->where('archived', 0)
                    ->where('deployable', 1)
                    ->orderByRaw("CASE WHEN LOWER(name) LIKE '%disponible%' THEN 0 ELSE 1 END")
                    ->orderBy('id')
                    ->first();

                if ($deployable) {
                    $asset->status_id = $deployable->id;
                    $asset->save();

                    // Historiser le changement de statut
                    try {
                        $statusHistory = new Actionlog();
                        $statusHistory->item_type = get_class($asset);
                        $statusHistory->item_id = $asset->id;
                        $statusHistory->action_type = 'defect_status_change';
                        $statusHistory->created_by = auth()->id();
                        $who = auth()->user() ? auth()->user()->getFullNameAttribute() : 'Utilisateur';
                        $when = now()->format('d/m/Y H:i');
                        $statusHistory->note = "Aucun défaut ouvert restant. Statut repassé à DISPONIBLE par ${who} le ${when}.";
                        $statusHistory->save();
                    } catch (\Exception $e) {
                        \Log::warning('Impossible d\'historiser le changement de statut post-suppression de défaut', [
                            'asset_id' => $asset->id,
                            'error' => $e->getMessage(),
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning("Mise à jour du statut de l'actif après suppression du défaut impossible", [
                'asset_id' => $asset->id,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Le défaut a été supprimé avec succès.',
            'asset' => [
                'id' => $asset->id,
                'status_id' => $asset->status_id,
            ],
        ]);
    }

    /**
     * Acknowledge a defect (mark as resolved or unrepairable)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function acknowledgeDefect(Request $request, $id)
    {
        try {
            $actionlog = Actionlog::findOrFail($id);
            $asset = $actionlog->item;
            
            if (!$asset) {
                return response()->json([
                    'success' => false,
                    'message' => 'L\'équipement associé à ce défaut n\'existe plus.'
                ], 404);
            }
            
            $this->authorize('update', $asset);

            $validated = $request->validate([
                'status' => 'required|in:resolved,unrepairable',
                'notes' => 'nullable|string|max:65535',
            ]);

            $statusText = '';
            $statusPrefix = '';

            switch ($validated['status']) {
                case 'resolved':
                    $statusText = 'RÉSOLU';
                    $statusPrefix = '[RÉSOLU] ';
                    break;
                case 'unrepairable':
                    $statusText = 'NON RÉPARABLE';
                    $statusPrefix = '[NON RÉPARABLE] ';
                    break;
            }

            // Vérifier si le défaut n'est pas déjà marqué comme résolu ou non réparable
            if (!preg_match('/^\[RÉSOLU\]|^\[NON RÉPARABLE\]/i', $actionlog->note)) {
                // Créer une nouvelle entrée pour le suivi
                $newActionLog = $actionlog->replicate();
                $newActionLog->note = $statusPrefix . $actionlog->note;
                $newActionLog->is_acknowledged = true;
                $newActionLog->acknowledged_by = auth()->id();
                $newActionLog->acknowledged_at = now();
                $newActionLog->acknowledgement_notes = $validated['notes'] ?? null;
                $newActionLog->save();

                // Marquer l'ancienne entrée comme obsolète
                $actionlog->action_type = 'defect_obsolete';
                $actionlog->save();

                // Mettre à jour le statut de l'actif selon la résolution
                try {
                    if ($validated['status'] === 'resolved') {
                        // Cherche un statut déployable, priorité à un libellé contenant "disponible"
                        $deployable = Statuslabel::where('pending', 0)
                            ->where('archived', 0)
                            ->where('deployable', 1)
                            ->orderByRaw("CASE WHEN LOWER(name) LIKE '%disponible%' THEN 0 ELSE 1 END")
                            ->orderBy('id')
                            ->first();
                        if ($deployable) {
                            $asset->status_id = $deployable->id;
                            $asset->save();
                        }
                    } elseif ($validated['status'] === 'unrepairable') {
                        // Cherche un statut non déployable (hors service), priorité à libellé contenant "hors service" ou "hs"
                        $undeployable = Statuslabel::where('pending', 0)
                            ->where('archived', 0)
                            ->where('deployable', 0)
                            ->orderByRaw("CASE WHEN LOWER(name) LIKE '%hors service%' OR LOWER(name) LIKE '%hs%' THEN 0 ELSE 1 END")
                            ->orderBy('id')
                            ->first();
                        if ($undeployable) {
                            $asset->status_id = $undeployable->id;
                            $asset->save();
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning("Impossible de mettre à jour le statut de l'actif post-résolution", [
                        'asset_id' => $asset->id,
                        'status' => $validated['status'] ?? null,
                        'error' => $e->getMessage(),
                    ]);
                }

                // Journalisation
                \Log::info('Statut du défaut mis à jour', [
                    'defect_id' => $newActionLog->id,
                    'status' => $validated['status'],
                    'user_id' => auth()->id(),
                    'asset_id' => $asset->id,
                    'asset_new_status_id' => $asset->status_id ?? null,
                ]);

                // Historiser explicitement l'action menée (entrée dédiée)
                try {
                    $statusHistory = new Actionlog();
                    $statusHistory->item_type = get_class($asset);
                    $statusHistory->item_id = $asset->id;
                    $statusHistory->action_type = 'defect_status_change';
                    $statusHistory->created_by = auth()->id();
                    $label = ($validated['status'] === 'resolved') ? 'RÉPARÉ' : 'NON RÉPARABLE';
                    $who = auth()->user() ? auth()->user()->getFullNameAttribute() : 'Utilisateur';
                    $when = now()->format('d/m/Y H:i');
                    $notes = $newActionLog->acknowledgement_notes ? (' | Notes: ' . $newActionLog->acknowledgement_notes) : '';
                    $statusHistory->note = "Défaut marqué comme ${label} par ${who} le ${when}${notes}";
                    $statusHistory->save();
                } catch (\Exception $e) {
                    \Log::warning('Impossible d\'historiser le changement de statut du défaut', [
                        'error' => $e->getMessage(),
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Le défaut a été marqué comme ' . strtolower($statusText) . ' avec succès.',
                    'defect' => [
                        'id' => $newActionLog->id,
                        'status' => $validated['status'],
                        'acknowledged_at' => $newActionLog->acknowledged_at->format('d/m/Y H:i'),
                        'acknowledged_by' => [
                            'id' => auth()->id(),
                            'name' => auth()->user()->getFullNameAttribute()
                        ],
                        'acknowledgement_notes' => $newActionLog->acknowledgement_notes
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Ce défaut a déjà été traité.'
            ], 400);

        } catch (\Exception $e) {
            \Log::error('Erreur lors de la mise à jour du statut du défaut', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour du statut du défaut.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
