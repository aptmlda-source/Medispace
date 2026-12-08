<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_kunjungan', 'id_obat', 'jumlah', 'aturan_pemberian'])]
class ObatDiberikan extends Model
{
    protected $table = 'obat_diberikan';

    protected $primaryKey = 'id_obat_diberikan';

    public $timestamps = false;

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan');
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
