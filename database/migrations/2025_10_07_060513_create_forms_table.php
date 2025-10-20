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
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id') ->constrained()->cascadeOnDelete();
            $table->string('nama_pemesan');
            $table->string('alamat');
            $table->integer('jumlah');
            $table->enum('kurir', ['JNT', 'SiCepat', 'Pos Indonesia', 'AnterAja']);
            $table->enum('metode_pembayaran', ['Transfer Bank', 'E-Wallet', 'COD']);
            $table->enum('status', ['pending', 'processing', 'diantar','dibatalkan'])->default('pending');
            $table->unsignedBigInteger('total_harga')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
