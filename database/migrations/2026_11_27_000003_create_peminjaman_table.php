<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('alat_id')->constrained('alat')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->string('keperluan');
            $table->string('status')->default('menunggu');
            $table->string('catatan_admin')->nullable();
            $table->timestamp('dikembalikan_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_kembali']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
