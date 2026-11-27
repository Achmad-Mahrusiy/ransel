<?php

namespace App\Policies;

use App\Models\Peminjaman;
use App\Models\User;

class PeminjamanPolicy
{
    /** Anggota hanya boleh mengubah pengajuannya sendiri, dan hanya selama masih Menunggu. */
    public function update(User $user, Peminjaman $peminjaman): bool
    {
        return $peminjaman->user_id === $user->id && $peminjaman->status === Peminjaman::MENUNGGU;
    }

    public function delete(User $user, Peminjaman $peminjaman): bool
    {
        return $this->update($user, $peminjaman);
    }
}
