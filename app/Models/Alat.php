<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['kategori_id', 'kode', 'nama', 'stok', 'kondisi', 'deskripsi', 'foto'])]
class Alat extends Model
{
    use SoftDeletes;

    protected $table = 'alat';

    public const KONDISI = ['baik' => 'Baik', 'perlu_dicek' => 'Perlu dicek'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /** Menambahkan kolom `dipinjam`: jumlah unit yang sedang dibawa anggota (status disetujui). */
    public function scopeDenganStok(Builder $query): Builder
    {
        return $query->withSum(['peminjaman as dipinjam' => fn ($q) => $q->where('status', Peminjaman::DISETUJUI)], 'jumlah');
    }

    public function tersedia(): int
    {
        $dipinjam = $this->dipinjam ?? $this->peminjaman()->where('status', Peminjaman::DISETUJUI)->sum('jumlah');

        return max(0, $this->stok - (int) $dipinjam);
    }

    public function fotoUrl(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }

    public function labelKondisi(): string
    {
        return self::KONDISI[$this->kondisi] ?? $this->kondisi;
    }
}
