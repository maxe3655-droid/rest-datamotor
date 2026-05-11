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
    Schema::create('motors', function (Blueprint $table) {
        $table->id();
        $table->string('nama_motor');
        $table->string('merk');
        $table->year('thn_produksi');
        $table->string('bahan_bakar');
        $table->decimal('harga', 12, 2); // format: 999.999.999,99
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
