<?php

namespace App\Http\Controllers;

use App\Models\KitAudit;
use App\Models\KitAuditLine;
use App\Models\PredefinedKit;
use App\Services\KitAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KitAuditController extends Controller
{
    public function start($kit_id, KitAuditService $service)
    {
        $this->authorize('view', PredefinedKit::class);
        $kit = PredefinedKit::findOrFail($kit_id);

        // Crée un audit en mode "draft" s'il n'existe pas (ou en crée un nouveau)
        $audit = KitAudit::create([
            'kit_id' => $kit->id,
            'performed_by' => auth()->id(),
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $service->buildInitialAudit($kit, $audit);

        return redirect()->route('audits.show', $audit->id);
    }

    public function show($audit_id)
    {
        $this->authorize('view', PredefinedKit::class);
        $audit = KitAudit::with(['kit', 'lines'])->findOrFail($audit_id);

        return view('kits.audit', compact('audit'));
    }

    public function updateLine(Request $request, $audit_id, $line_id)
    {
        $this->authorize('update', PredefinedKit::class);
        $audit = KitAudit::findOrFail($audit_id);
        $line = KitAuditLine::where('kit_audit_id', $audit->id)->findOrFail($line_id);

        $actual = max(0, (int)$request->input('actual_qty', 0));
        $line->actual_qty = $actual;

        // Déterminer le statut automatiquement
        if ($line->expected_qty === $line->actual_qty) {
            $line->status = 'match';
        } elseif ($line->actual_qty === 0) {
            $line->status = 'missing';
        } elseif ($line->actual_qty > $line->expected_qty) {
            $line->status = 'extra';
        } else {
            $line->status = 'mismatch';
        }

        $line->save();

        return back()->with('success', 'Ligne mise à jour');
    }

    public function complete($audit_id)
    {
        $this->authorize('update', PredefinedKit::class);
        $audit = KitAudit::findOrFail($audit_id);
        $audit->status = 'completed';
        $audit->completed_at = now();
        $audit->save();

        return redirect()->route('audits.show', $audit->id)->with('success', 'Audit terminé');
    }

    public function exportCsv($audit_id)
    {
        $this->authorize('view', PredefinedKit::class);
        $audit = KitAudit::with('lines')->findOrFail($audit_id);

        $filename = 'audit_kit_'.$audit->kit_id.'_'.$audit->id.'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($audit) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Type', 'ID', 'Attendu', 'Réel', 'Statut', 'Commentaire']);
            foreach ($audit->lines as $line) {
                fputcsv($handle, [
                    $line->item_type,
                    $line->item_id,
                    $line->expected_qty,
                    $line->actual_qty,
                    $line->status,
                    $line->comment,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
