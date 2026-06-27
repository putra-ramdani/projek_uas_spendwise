<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tantangan extends Model
{
    // 1. Nama tabel
    protected $table = 'tantangan';

    // 2. Kolom yang boleh diisi massal
    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'nama_tantangan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_tantangan',
        'sisa_nyawa',
    ];

    // 3. Relasi ke pengguna
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }

    // 4. Relasi ke kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }
}
