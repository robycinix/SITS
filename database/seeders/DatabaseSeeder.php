<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Rione;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ruoli e Permessi
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleOperatore = Role::create(['name' => 'operatore']);

        Permission::create(['name' => 'view famiglie']);
        Permission::create(['name' => 'edit famiglie']);

        $roleAdmin->givePermissionTo(Permission::all());
        $roleOperatore->givePermissionTo('view famiglie');

        // 2. Utente Admin
        $user = User::create([
            'name' => 'Admin Comune',
            'email' => 'admin@comune.it',
            'password' => bcrypt('password'),
            'comune_id' => 'default',
        ]);
        $user->assignRole($roleAdmin);

        // 3. Rioni Demo
        Rione::create([
            'nome' => 'Centro Storico',
            'codice_zona' => 'Z1',
            'comune_id' => 'default',
        ]);

        Rione::create([
            'nome' => 'Zona Industriale',
            'codice_zona' => 'Z2',
            'comune_id' => 'default',
        ]);
    }
}
