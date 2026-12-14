<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nis', 'nama_siswa', 'jenis_kelamin', 'tanggal_lahir', 'id_kelas', 'id_rayon'])]
class Siswa extends Model
{
    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class, 'id_rayon');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_siswa');
    }

    /**
     * Resolve the student profile explicitly linked to the given user account.
     */
    public static function findForUser(User $user): ?self
    {
        return static::with(['kelas', 'rayon'])
            ->where('user_id', $user->id)
            ->first();
    }
}
