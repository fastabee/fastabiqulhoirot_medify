<?php

namespace App\Http\Controllers;

use App\Models\ModelUser;
use App\Models\TesModel;
use GuzzleHttp\Psr7\Request;
use App\Models\ModelKategori;

class KategoriItems
{

    protected $UserModel;
    protected $session;
    protected $KategoriModel;


    public function __construct()
    {

        $this->KategoriModel = new ModelKategori();
    }

    public function index()
    {
        $data = array(
            'kategori' => $this->KategoriModel->getKategori()
        );
        return view('kategori_items.list', $data);
    }

    public function insert()
    {
        $kode_kategori = Request('kode_kategori');
        $nama_kategori = Request('nama_kategori');

        $data = array(
            'kode_kategori' => $kode_kategori,
            'nama_kategori' => $nama_kategori
        );
        $this->KategoriModel->insert($data);
        return redirect()->to('kategori_item');
    }

    public function update()
    {
        $kode_kategori = Request('kode_kategori');
        $nama_kategori = Request('nama_kategori');
        $id_kategori = Request('id_kategori');


        $this->KategoriModel::where('idkategori', $id_kategori)
            ->update([
                'kode_kategori' => $kode_kategori,
                'nama_kategori' => $nama_kategori
            ]);

        return redirect()->to('kategori_item');
    }

    public function destroy()
    {
        $id_kategori = Request('id_kategori');

        $kategori = ModelKategori::find($id_kategori);

        $this->KategoriModel->where('idkategori', $id_kategori)->delete();

        return redirect()->to('kategori_item')->with('success', 'Kategori berhasil dihapus');
    }



    public function showItems($id)
    {
        // Ambil kategori berdasarkan id
        $kategori = \App\Models\ModelKategori::findOrFail($id);

        // Ambil semua item yang punya idkategori = $id
        $items = \App\Models\ItemModel::where('idkategori', $id)->get();

        return view('kategori_items.item', [
            'kategori' => $kategori,
            'items' => $items
        ]);
    }
}
