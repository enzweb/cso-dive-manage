<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Statuslabel;
use Illuminate\Support\Facades\DB;

class DistribueStatusSeeder extends Seeder
{
    public function run(): void
    {
        // Create 'Distribué' status label if it doesn't exist
        DB::transaction(function () {
            $exists = Statuslabel::where('name', 'Distribué')->first();
            if (!$exists) {
                $label = new Statuslabel();
                $label->name = 'Distribué';
                $label->deployable = 1;   // Type: Déployé
                $label->pending = 0;
                $label->archived = 0;
                $label->color = '#3c8dbc'; // default blue
                $label->show_in_nav = 1;   // visible in nav if applicable
                $label->default_label = 0;
                $label->notes = 'Créé automatiquement par DistribueStatusSeeder';
                $label->created_by = auth()->id() ?? 1; // fallback admin id
                $label->save();
            }
        });
    }
}
