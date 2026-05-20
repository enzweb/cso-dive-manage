<?php

namespace App\Services;

use App\Models\KitAudit;
use App\Models\PredefinedKit;

class KitAuditService
{
    /**
     * Compare expected kit content vs actual counts and populate lines.
     * This is a stub to be extended with your actual stock/count inputs.
     */
    public function buildInitialAudit(PredefinedKit $kit, KitAudit $audit): void
    {
        // TODO: Inject real sources of actual counts (scan, inventory input, etc.)
        $this->syncModels($kit, $audit);
        $this->syncAccessories($kit, $audit);
        $this->syncConsumables($kit, $audit);
        $this->syncComponents($kit, $audit);
    }

    protected function syncModels(PredefinedKit $kit, KitAudit $audit): void
    {
        foreach ($kit->models as $item) {
            $audit->lines()->create([
                'item_type'    => 'model',
                'item_id'      => $item->id,
                'expected_qty' => (int)($item->pivot->quantity ?? 0),
                'actual_qty'   => 0,
                'status'       => 'missing',
            ]);
        }
    }

    protected function syncAccessories(PredefinedKit $kit, KitAudit $audit): void
    {
        foreach ($kit->accessories as $item) {
            $audit->lines()->create([
                'item_type'    => 'accessory',
                'item_id'      => $item->id,
                'expected_qty' => (int)($item->pivot->quantity ?? 0),
                'actual_qty'   => 0,
                'status'       => 'missing',
            ]);
        }
    }

    protected function syncConsumables(PredefinedKit $kit, KitAudit $audit): void
    {
        foreach ($kit->consumables as $item) {
            $audit->lines()->create([
                'item_type'    => 'consumable',
                'item_id'      => $item->id,
                'expected_qty' => (int)($item->pivot->quantity ?? 0),
                'actual_qty'   => 0,
                'status'       => 'missing',
            ]);
        }
    }

    protected function syncComponents(PredefinedKit $kit, KitAudit $audit): void
    {
        foreach ($kit->components as $item) {
            $audit->lines()->create([
                'item_type'    => 'component',
                'item_id'      => $item->id,
                'expected_qty' => (int)($item->pivot->quantity ?? 0),
                'actual_qty'   => 0,
                'status'       => 'missing',
            ]);
        }
    }
}
