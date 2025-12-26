<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('files', function (Blueprint $table) {
            // Ubah kolom status menjadi string agar bisa menampung teks panjang
            $table->string('status', 50)->default('Menunggu')->change();
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            // Jika ingin revert ke enum atau tipe sebelumnya (opsional)
            $table->string('status', 20)->default('Menunggu')->change();
        });
    }
};
