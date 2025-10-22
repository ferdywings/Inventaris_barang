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
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->string('kategori');
            $table->string('satuan');
            $table->integer('stok_awal')->default(0);
            $table->integer('stok_sekarang')->default(0);
            $table->string('lokasi_penyimpanan');
            $table->text('keterangan')->nullable();
            $table->date('tanggal_kadaluarsa');
            $table->decimal('harga_beli', 10, 2)->nullable();
            $table->enum('status_kadaluarsa', ['Aman', 'Hampir Kadaluarsa', 'Kadaluarsa'])->default('Aman');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
