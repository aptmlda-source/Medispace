<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_obat', 'id_kategori', 'satuan', 'stok_obat', 'stok_minimum', 'expired_date', 'deskripsi'])]
class Obat extends Model
{
    protected $table = 'obat';

    protected $primaryKey = 'id_obat';

    public $timestamps = false;

    public function isStokMenipis(): bool
    {
        return $this->stok_obat <= $this->stok_minimum;
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriObat::class, 'id_kategori');
    }

    public function obatMasuk(): HasMany
    {
        return $this->hasMany(ObatMasuk::class, 'id_obat');
    }

    public function obatDiberikan(): HasMany
    {
        return $this->hasMany(ObatDiberikan::class, 'id_obat');
    }

    /**
     * Relasi Many-to-Many (Junction Table) antara obat dan kunjungan melalui obat_diberikan.
     */
    public function kunjungan(): BelongsToMany
    {
        return $this->belongsToMany(Kunjungan::class, 'obat_diberikan', 'id_obat', 'id_kunjungan')
            ->withPivot(['id_obat_diberikan', 'jumlah', 'aturan_pemberian']);
    }
}
