<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE users SET role = 'testigo' WHERE role = 'delegado'");
    }

    public function down(): void
    {
        DB::statement("UPDATE users SET role = 'delegado' WHERE role = 'testigo'");
    }
};
