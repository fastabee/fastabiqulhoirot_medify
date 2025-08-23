<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelKategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';
    protected $fillable = ['idkategori', 'kode_kategori', 'nama_kategori'];
    public $timestamps = false;

    public function getKategori()
    {
        return $this->get();
    }

    public function items()
    {
        return $this->hasMany(ItemModel::class, 'idkategori', 'idkategori');
    }
}
