<?php

namespace Database\Seeders;

use App\Models\Statuslabel;
use App\Models\User;
use Illuminate\Database\Seeder;

class StatuslabelSeeder extends Seeder
{
    public function run()
    {
        Statuslabel::truncate();

        $admin = User::where('permissions->superuser', '1')->first() ?? User::factory()->firstAdmin()->create();

        Statuslabel::factory()->rtd()->create([
            'name' => 'Prêt à déployer',
            'created_by' => $admin->id,
        ]);

        Statuslabel::factory()->pending()->create([
            'name' => 'En attente',
            'created_by' => $admin->id,
        ]);

        Statuslabel::factory()->archived()->create([
            'name' => 'Archivé',
            'created_by' => $admin->id,
        ]);

        Statuslabel::factory()->outForDiagnostics()->create([
            'name' => 'En diagnostic',
            'created_by' => $admin->id
        ]);
        
        Statuslabel::factory()->outForRepair()->create([
            'name' => 'En réparation',
            'created_by' => $admin->id
        ]);
        
        Statuslabel::factory()->broken()->create([
            'name' => 'Hors service - Non réparable',
            'created_by' => $admin->id
        ]);
        
        Statuslabel::factory()->lost()->create([
            'name' => 'Perdu/Volé',
            'created_by' => $admin->id
        ]);
    }
}
