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
        Schema::table('transaksi_barangs', function (Blueprint $table) {
            $table->foreignId('permintaan_barang_id')->nullable()->constrained('permintaan_barangs')->onDelete('set null')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi_barangs', function (Blueprint $table) {
            $table->dropForeign(['permintaan_barang_id']);
            $table->dropColumn('permintaan_barang_id');
        });
    }
};
