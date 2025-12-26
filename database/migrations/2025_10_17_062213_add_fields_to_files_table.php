<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('files', function (Blueprint $table) {
            if (!Schema::hasColumn('files', 'sertifikat')) {
                $table->string('sertifikat')->nullable();
            }
            if (!Schema::hasColumn('files', 'cv')) {
                $table->string('cv')->nullable();
            }
            if (!Schema::hasColumn('files', 'surat_magang')) {
                $table->string('surat_magang')->nullable();
            }
            if (!Schema::hasColumn('files', 'status')) {
                $table->string('status')->default('Menunggu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn(['sertifikat', 'cv', 'surat_magang', 'status']);
        });
    }
};

