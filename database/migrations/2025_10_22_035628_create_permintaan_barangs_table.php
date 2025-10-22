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
        Schema::create('permintaan_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permintaan')->unique();
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->integer('jumlah_diminta');
            $table->integer('jumlah_disetujui')->nullable();
            $table->string('tujuan_penggunaan');
            $table->string('prioritas')->default('Normal'); // Urgent, High, Normal, Low
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Partially_Approved'])->default('Pending');
            $table->text('alasan_admin')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Staff yang request
            $table->foreignId('admin_id')->nullable()->constrained('users')->onDelete('set null'); // Admin yang approve
            $table->timestamp('tanggal_permintaan');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_barangs');
    }
};
