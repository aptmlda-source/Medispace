<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['id_siswa', 'id_petugas', 'tanggal_kunjungan', 'waktu_kunjungan', 'keluhan', 'status_obat'])]
class Kunjungan extends Model
{
    protected $table = 'kunjungan';

    protected $primaryKey = 'id_kunjungan';

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas');
    }

    public function detailPemeriksaan(): HasOne
    {
        return $this->hasOne(DetailPemeriksaan::class, 'id_kunjungan');
    }

    public function obatDiberikan(): HasMany
    {
        return $this->hasMany(ObatDiberikan::class, 'id_kunjungan');
    }

    // Relasi Many-to-Many (Junction Table) antara kunjungan dan obat lewat obat_diberikan
    public function daftarObat(): BelongsToMany
    {
        return $this->belongsToMany(Obat::class, 'obat_diberikan', 'id_kunjungan', 'id_obat')
            ->withPivot(['id_obat_diberikan', 'jumlah', 'aturan_pemberian']);
    }
}
