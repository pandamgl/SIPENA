<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pengaju', 'admin', 'super_admin') NOT NULL DEFAULT 'pengaju'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pengaju', 'admin') NOT NULL DEFAULT 'pengaju'");
    }
};
