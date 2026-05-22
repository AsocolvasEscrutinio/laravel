<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crea el usuario Administrador inicial del sistema.
     *
     * Credenciales de acceso:
     *   Usuario (nombre de usuario): Responsable
     *   Contraseña: Asocolvas12345
     *
     * IMPORTANTE PARA PRODUCCIÓN:
     * Cambia la contraseña inmediatamente después del primer login.
     * Puedes también mover las credenciales a variables de entorno (.env).
     *
     * Uso: php artisan db:seed --class=AdminUserSeeder
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            // Clave de búsqueda: si ya existe este admin, lo actualiza
            ['email' => 'admin@escrutinio.local'],
            [
                'name'                => 'Responsable',
                'username'            => 'coordinador',
                'email'               => 'admin@escrutinio.local',
                'password'            => Hash::make('Asocolvas12345'),
                'role'                => 'admin',
                'activo'              => true,
                'telefono_verificado' => true,
                // El admin no necesita fecha de nacimiento ni teléfono de acceso
                'fecha_nacimiento'    => null,
                'telefono'            => null,
            ]
        );

        $this->command->info('');
        $this->command->info('✅ Usuario Administrador creado:');
        $this->command->table(
            ['Campo', 'Valor'],
            [
                ['Email',      $admin->email],
                ['Nombre',     $admin->name],
                ['Contraseña', 'Asocolvas12345  ← ¡Cámbiala en producción!'],
                ['Rol',        $admin->role],
            ]
        );
        $this->command->info('');
        $this->command->warn('⚠️  Recuerda cambiar la contraseña del admin antes de ir a producción.');
    }
}
