<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['alat_id', 'jumlah', 'tanggal_pinjam', 'tanggal_kembali', 'keperluan'])]
class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public const MENUNGGU = 'menunggu';

    public const DISETUJUI = 'disetujui';

    public const DITOLAK = 'ditolak';

    public const SELESAI = 'selesai';

    public const STATUS = [
        self::MENUNGGU => 'Menunggu',
        self::DISETUJUI => 'Disetujui',
        self::SELESAI => 'Selesai',
        self::DITOLAK => 'Ditolak',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_kembali' => 'date',
            'dikembalikan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alat(): BelongsTo
    {
        // withTrashed: riwayat tetap tampil walau alatnya sudah dihapus
        return $this->belongsTo(Alat::class)->withTrashed();
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function durasi(): int
    {
        return (int) $this->tanggal_pinjam->diffInDays($this->tanggal_kembali) + 1;
    }

    public function rentang(): string
    {
        $awal = $this->tanggal_pinjam;
        $akhir = $this->tanggal_kembali;
        $formatAwal = $awal->isSameMonth($akhir) ? 'j' : 'j M';

        return $awal->translatedFormat($formatAwal).' sampai '.$akhir->translatedFormat('j M Y');
    }
}
