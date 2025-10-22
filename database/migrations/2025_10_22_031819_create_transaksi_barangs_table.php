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
        Schema::create('transaksi_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->enum('jenis_transaksi', ['Barang Masuk', 'Barang Keluar']);
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 10, 2)->nullable();
            $table->decimal('total_harga', 10, 2)->nullable();
            $table->date('tanggal_transaksi');
            $table->string('keterangan')->nullable();
            $table->string('dokumen_referensi')->nullable(); // No. PO, Invoice, dll
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // User yang melakukan transaksi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_barangs');
    }
};
