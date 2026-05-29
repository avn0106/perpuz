<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: MODIFY COLUMN untuk tambah 'pending' dan 'rejected' ke enum
        DB::statement("ALTER TABLE loans MODIFY COLUMN status ENUM('pending','borrowed','returned','overdue','rejected') NOT NULL DEFAULT 'borrowed'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE loans MODIFY COLUMN status ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed'");
    }
};
