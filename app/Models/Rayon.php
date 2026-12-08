<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_rayon'])]
class Rayon extends Model
{
    protected $table = 'rayon';

    protected $primaryKey = 'id_rayon';

    public $timestamps = false;

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_rayon');
    }
}
