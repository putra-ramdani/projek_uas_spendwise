<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hadiah extends Model
{
    // 1. Nama tabel
    protected $table = 'hadiah';

    // 2. Kolom yang boleh diisi massal
    protected $fillable = [
        'nama_hadiah',
        'poin_dibutuhkan',
        'stok',
    ];

    // 3. Relasi ke penukaran hadiah (one-to-many)
    public function penukaran(): HasMany
    {
        return $this->hasMany(PenukaranHadiah::class, 'id_hadiah');
    }
}
