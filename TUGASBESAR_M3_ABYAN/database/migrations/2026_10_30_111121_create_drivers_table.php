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
    Schema::create('drivers', function (Blueprint $table) {
        $table->id(); // 
        $table->string('nama', 100);
        $table->string('nomor_sim', 50)->unique(); 
        $table->string('kontak', 20);
        $table->integer('tarif_hari');
        $table->enum('status_aktif', ['Aktif', 'Tidak Aktif'])->default('Aktif');
        $table->timestamps(); 
    }); 
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
