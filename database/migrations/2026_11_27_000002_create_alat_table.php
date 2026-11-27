<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            // restrict: kategori yang masih berisi alat tidak boleh terhapus
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('kode', 20)->unique();
            $table->string('nama');
            $table->unsignedInteger('stok');
            $table->string('kondisi')->default('baik');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            // soft delete supaya riwayat peminjaman alat yang dihapus tetap bisa ditampilkan
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
