<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_kunjungan', 'suhu_tubuh', 'tekanan_darah', 'kondisi_siswa', 'tindakan', 'catatan'])]
class DetailPemeriksaan extends Model
{
    protected $table = 'detail_pemeriksaan';

    protected $primaryKey = 'id_detail';

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan');
    }
}
