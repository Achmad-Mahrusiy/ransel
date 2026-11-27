<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'keterangan'])]
class Kategori extends Model
{
    protected $table = 'kategori';

    public function alat(): HasMany
    {
        return $this->hasMany(Alat::class);
    }
}
