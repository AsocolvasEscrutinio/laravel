<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta todos los seeders en el orden correcto.
     *
     * Uso: php artisan db:seed
     * O combinado con migración fresca: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🗳️  Sistema de Escrutinio Electoral — Inicializando base de datos...');
        $this->command->info('');

        // 1. Candidatos (base del sistema)
        $this->call(CandidateSeeder::class);

        // 2. Usuario administrador
        $this->call(AdminUserSeeder::class);

        $this->command->info('');
        $this->command->info('✅  Base de datos lista.');
        $this->command->info('   Admin: admin@escrutinio.local / Asocolvas12345');
        $this->command->info('   Inicia el servidor: php artisan serve');
    }
}
