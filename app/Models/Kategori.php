<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['id_pengguna','nama_kategori','batas_anggaran_bulanan','jenis_kategori',];

public function pengguna(): BelongsTo
{
    return $this->belongsTo(User::class,'id_penggna');
}

}
