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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            
            // Data Customer (BARU)
            $table->string('nama_customer');
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            
            // Detail Transaksi
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->decimal('berat', 8, 2);
            $table->decimal('harga_per_kilo', 10, 2);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['proses', 'selesai', 'diambil'])->default('proses');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};