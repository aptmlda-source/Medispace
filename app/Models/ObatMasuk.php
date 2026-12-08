<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_obat', 'id_petugas', 'tanggal_masuk', 'jumlah', 'sumber_obat', 'deskripsi'])]
class ObatMasuk extends Model
{
    protected $table = 'obat_masuk';

    protected $primaryKey = 'id_obat_masuk';

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas');
    }
}
