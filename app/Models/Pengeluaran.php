<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    // 1. Nama tabel (biar tidak jadi 'pengeluarans')
    protected $table = 'pengeluaran';

    // 2. Kolom yang boleh diisi massal
    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'nominal_pengeluaran',
        'status_melebihi_anggaran',
        'status_darurat',
        'keterangan',
        'tanggal_pengeluaran',
    ];

    // 3. Relasi ke pengguna (many-to-one)
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    // 4. Relasi ke kategori (many-to-one)
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}
