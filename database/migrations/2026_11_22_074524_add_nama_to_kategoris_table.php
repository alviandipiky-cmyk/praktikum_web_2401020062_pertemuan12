<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom nama sudah dibuat pada migrasi create_kategoris_table.
    }

    public function down(): void
    {
        // Tidak perlu menghapus kolom nama karena dimiliki
        // oleh migrasi create_kategoris_table.
    }
};
