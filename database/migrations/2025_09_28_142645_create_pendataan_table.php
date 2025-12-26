<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('pendataan', function (Blueprint $table) {
    $table->id();
    $table->string('universitas');
    $table->integer('jumlah');
    $table->date('bulan_masuk');
    $table->date('bulan_keluar');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendataan');
    }
};
