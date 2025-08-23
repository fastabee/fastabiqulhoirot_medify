<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemModel extends Model
{
    protected $table = 'master_items';       // nama tabel di database
    protected $primaryKey = 'id';           // kolom primary key (id utama)
    protected $fillable = [
        'kode',
        'nama',
        'harga_beli',
        'laba',
        'supplier',
        'jenis',
        'idkategori',
        'foto'
    ];


    public $timestamps = true;

    public function getItem()
    {
        return $this->get();
    }


    public function kategori()
    {
        return $this->belongsTo(ModelKategori::class, 'idkategori', 'idkategori');
    }


    public function getItemWithKategori()
    {
        return $this->with('kategori')->get();
    }
}
