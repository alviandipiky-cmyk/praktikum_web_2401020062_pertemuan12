<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom buku sudah dibuat pada migrasi create_bukus_table.
    }

    public function down(): void
    {
        // Tidak perlu menghapus kolom dari migrasi pertama.
    }
};
