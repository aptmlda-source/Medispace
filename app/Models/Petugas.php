<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nama_petugas'])]
class Petugas extends Model
{
    protected $table = 'petugas';

    protected $primaryKey = 'id_petugas';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_petugas');
    }

    public function obatMasuk(): HasMany
    {
        return $this->hasMany(ObatMasuk::class, 'id_petugas');
    }

    public function laporanKunjungan(): HasMany
    {
        return $this->hasMany(LaporanKunjungan::class, 'id_petugas');
    }
}
