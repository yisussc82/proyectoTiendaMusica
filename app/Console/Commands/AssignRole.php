<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class AssignRole extends Command
{
    protected $signature = 'users:assign-role {email : Email del usuario} {role : admin, catalog, warehouse, support o customer}';

    protected $description = 'Asigna un rol a un usuario';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No existe ningún usuario con ese email.');

            return self::FAILURE;
        }

        $roleName = $this->argument('role');

        if (! in_array($roleName, Role::ALL, true)) {
            $this->error('El rol no existe. Roles válidos: '.implode(', ', Role::ALL).'.');

            return self::FAILURE;
        }

        $role = Role::firstOrCreate(['name' => $roleName]);
        $user->roles()->syncWithoutDetaching([$role->id]);

        $this->info("{$user->email} ahora tiene el rol {$roleName}.");

        return self::SUCCESS;
    }
}
