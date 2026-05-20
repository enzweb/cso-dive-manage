<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use \Illuminate\Contracts\View\View;

/**
 * This controller handles all actions related to User Groups for
 * the Snipe-IT Asset Management application.
 *
 * @version    v1.0
 */
class GroupsController extends Controller
{
    /**
     * Returns a view that invokes the ajax tables which actually contains
     * the content for the user group listing, which is generated in getDatatable.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::getDatatable() method that generates the JSON response
     * @since [v1.0]
     */
    public function index(): View
    {
        return view('groups/index');
    }

    /**
     * Returns a view that displays a form to create a new User Group.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::postCreate()
     * @since [v1.0]
     */
    public function create(Request $request) : View
    {
        $group = new Group;
        // Get all the available permissions
        $permissions = $this->transformPermissions(config('permissions'));
        $groupPermissions = Helper::selectedPermissionsArray($permissions, $permissions);
        $selectedPermissions = $request->old('permissions', $groupPermissions);

        // Show the page
        return view('groups/edit', compact('permissions', 'selectedPermissions', 'groupPermissions'))->with('group', $group);
    }

    /**
     * Validates and stores the new User Group data.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::getCreate()
     * @since [v1.0]
     */
    public function store(Request $request) : RedirectResponse
    {
        // create a new group instance
        $group = new Group();
        $group->name = $request->input('name');
        $group->permissions = json_encode($request->input('permission'));
        $group->created_by = auth()->id();
        $group->notes = $request->input('notes');

        if ($group->save()) {
            return redirect()->route('groups.index')->with('success', 'Groupe créé avec succès.');
        }

        return redirect()->back()->withInput()->withErrors($group->getErrors());
    }

    /**
     * Returns a view that presents a form to edit a User Group.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::postEdit()
     * @param int $id
     * @since [v1.0]
     */
    public function edit(Group $group) : View | RedirectResponse
    {
        $permissions = $this->transformPermissions(config('permissions'));
        $groupPermissions = $group->decodePermissions();

        if ((!is_array($groupPermissions)) || (!$groupPermissions)) {
            $groupPermissions = [];
        }
        $selected_array = Helper::selectedPermissionsArray($permissions, $groupPermissions);
        return view('groups.edit', compact('group', 'permissions', 'selected_array', 'groupPermissions'));
    }

    /**
     * Localise et filtre les permissions pour l'affichage des groupes.
     * - Supprime la section "Licenses"
     * - Traduit les noms de sections (clés) et les labels des permissions en français
     */
    private function transformPermissions(array $permissions): array
    {
        // 0) Helper de normalisation (insensible casse/espaces/points/underscores)
        $normalize = function (?string $key): string {
            $k = (string) $key;
            $k = str_replace([' ', '.', '-', '_'], '', strtolower($k));
            return $k; // ex: "Status Labels" -> "statuslabels"
        };

        // 1) Dictionnaire de traduction des zones (clés)
        $areaMap = [
            'assets' => 'Actifs',
            'accessories' => 'Accessoires',
            'consumables' => 'Consommables',
            'components' => 'Composants',
            'kits' => 'Kits',
            'users' => 'Utilisateurs',
            'models' => 'Modèles',
            'categories' => 'Catégories',
            'departments' => 'Départements',
            'statuslabels' => 'Étiquettes de statut',
            'customfields' => 'Champs personnalisés',
            'suppliers' => 'Fournisseurs',
            'manufacturers' => 'Fabricants',
            'depreciations' => 'Amortissements',
            'locations' => 'Emplacements',
            'companies' => 'Sociétés',
            'csvimport' => 'Import CSV',
            'global' => 'Global',
            'admin' => 'Admin',
            'reports' => 'Rapports',
        ];

        // 2) Dictionnaire de traduction des labels
        $labelMap = [
            // génériques
            'view' => 'Voir',
            'create' => 'Créer',
            'edit' => 'Modifier',
            'delete' => 'Supprimer',
            'checkin' => 'Retour',
            'checkout' => 'Sortie',
            'audit' => 'Audit',
            // spécifiques
            'viewrequestableassets' => 'Voir les actifs demandables',
            'viewandmodifyencryptedcustomfields' => 'Voir et modifier les champs personnalisés chiffrés',
            'viewandmodifyaccessoryfiles' => 'Voir et modifier les fichiers d’accessoires',
            'viewandmodifyconsumablefiles' => 'Voir et modifier les fichiers de consommables',
            'viewandmodifycomponentfiles' => 'Voir et modifier les fichiers de composants',
            'viewlicensekeys' => 'Voir les clés de licence',
            'viewandmodifylicensefiles' => 'Voir et modifier les fichiers de licence',
        ];

        $translated = [];

        foreach ($permissions as $area => $items) {
            $normArea = $normalize($area);
            // 3) Retirer toute variante de "Licenses"
            if ($normArea === 'licenses' || $normArea === 'licences') {
                continue;
            }

            // 4) Traduire le nom de section si connu
            $newArea = $areaMap[$normArea] ?? $area;

            $newItems = [];
            foreach ($items as $perm) {
                if (!is_array($perm)) { $newItems[] = $perm; continue; }
                $label = $perm['label'] ?? '';
                $normLabel = $normalize($label);
                if (isset($labelMap[$normLabel])) {
                    $perm['label'] = $labelMap[$normLabel];
                } else {
                    // fallback: gérer quelques labels avec espaces de fin
                    $trim = rtrim((string) $label);
                    $normTrim = $normalize($trim);
                    if (isset($labelMap[$normTrim])) {
                        $perm['label'] = $labelMap[$normTrim];
                    }
                }
                $newItems[] = $perm;
            }

            $translated[$newArea] = $newItems;
        }

        // 5) Injecter la section "Inspections" pour l'UI des groupes
        $translated['Inspections'] = [
            [
                'permission' => 'inspections.view',
                'label' => 'Voir',
                'note' => '',
                'display' => true,
            ],
            [
                'permission' => 'inspections.create',
                'label' => 'Créer',
                'note' => '',
                'display' => true,
            ],
            [
                'permission' => 'inspections.edit',
                'label' => 'Modifier',
                'note' => '',
                'display' => true,
            ],
            [
                'permission' => 'inspections.delete',
                'label' => 'Supprimer',
                'note' => '',
                'display' => true,
            ],
        ];

        // 6) Injecter la section "Défauts" (déclaration de défauts)
        $translated['Défauts'] = [
            [
                'permission' => 'defects.create',
                'label' => 'Déclarer un défaut',
                'note' => 'Peut signaler un défaut sur un actif.',
                'display' => true,
            ],
        ];

        return $translated;
    }

    /**
     * Validates and stores the updated User Group data.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::getEdit()
     * @param int $id
     * @since [v1.0]
     */
    public function update(Request $request, Group $group) : RedirectResponse
    {
        $group->name = $request->input('name');
        $group->permissions = json_encode($request->input('permission'));
        $group->notes = $request->input('notes');

        if (! config('app.lock_passwords')) {
            if ($group->save()) {
                return redirect()->route('groups.index')->with('success', 'Groupe mis à jour avec succès.');
            }

            return redirect()->back()->withInput()->withErrors($group->getErrors());
        }

        return redirect()->route('groups.index')->with('error', 'Cette fonctionnalité est désactivée.');
    }

    /**
     * Validates and deletes the User Group.
     *
     * @author [A. Gianotto] [<snipe@snipe.net]
     * @see GroupsController::getEdit()
     * @param int $id
     * @since [v1.0]
     */
    public function destroy($id) : RedirectResponse
    {
        if (! config('app.lock_passwords')) {
            if (! $group = Group::find($id)) {
                return redirect()->route('groups.index')->with('error', 'Groupe introuvable (ID: '.$id.').');
            }
            $group->delete();
            return redirect()->route('groups.index')->with('success', 'Groupe supprimé avec succès.');
        }

        return redirect()->route('groups.index')->with('error', 'Cette fonctionnalité est désactivée.');
    }

    /**
     * Returns a view that invokes the ajax tables which actually contains
     * the content for the group detail page.
     *
     * @author [A. Gianotto] [<snipe@snipe.net>]
     * @param $id
     * @since [v4.0.11]
     */
    public function show(Group $group) : View | RedirectResponse
    {
      return view('groups/view', compact('group'));
    }
}
