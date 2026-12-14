<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_petugas',
    'periode_mulai',
    'periode_selesai',
    'total_kunjungan',
    'total_siswa_terlayani',
    'total_diberi_obat',
    'total_tidak_diberi_obat',
])]
class LaporanKunjungan extends Model
{
    protected $table = 'laporan_kunjungan';

    protected $primaryKey = 'id_laporan';

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
        ];
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas');
    }
}
