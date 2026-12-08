<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_kategori', 'deskripsi'])]
class KategoriObat extends Model
{
    protected $table = 'kategori_obat';

    protected $primaryKey = 'id_kategori';

    public $timestamps = false;

    public function obat(): HasMany
    {
        return $this->hasMany(Obat::class, 'id_kategori');
    }
}
