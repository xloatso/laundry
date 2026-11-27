<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('no_hp', 20);
            $table->foreignId('layanan_id')
                ->constrained('layanan')
                ->restrictOnDelete();
            $table->decimal('berat', 8, 2);
            $table->unsignedBigInteger('total_harga');
            $table->enum('status', ['Proses', 'Selesai'])
                ->default('Proses');
            $table->date('tanggal_transaksi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
