<?php

namespace App\Http\Controllers;

use App\Models\ModelUser;
use App\Models\TesModel;
use Illuminate\Http\Request;
use App\Models\ModelKategori;
use App\Models\ItemModel;
use Illuminate\Support\Facades\Session;


class MasterItem
{

    protected $UserModel;
    protected $session;
    protected $KategoriModel;
    protected $ItemModel;


    public function __construct()
    {

        $this->KategoriModel = new ModelKategori();
        $this->ItemModel = new ItemModel();
    }

    public function index()
    {


        $data = array(
            'item' => $this->ItemModel->getItemWithKategori(),
            'kategori' => $this->KategoriModel->getKategori()
        );
        return view('Item.list', $data);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:master_items,kode',
            'nama' => 'required',
            'harga_beli' => 'required|numeric',
            'laba' => 'required|numeric',
            'supplier' => 'nullable|string',
            'jenis' => 'nullable|string',
            'idkategori' => 'required|exists:kategori,idkategori',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFile = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('foto_item'), $namaFile);

            $validated['foto'] = 'foto_item/' . $namaFile;
        }


        ItemModel::create($validated);

        return redirect()->back()->with('success', 'Item berhasil ditambahkan');
    }


    public function update(Request $request, $id)
    {
        $item = ItemModel::findOrFail($id);

        $validated = $request->validate([
            'kode' => 'required|unique:master_items,kode,' . $id, // unik kecuali dirinya sendiri
            'nama' => 'required',
            'harga_beli' => 'required|numeric',
            'laba' => 'required|numeric',
            'supplier' => 'nullable|string',
            'jenis' => 'nullable|string',
            'idkategori' => 'required|exists:kategori,idkategori',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // jika ada upload foto baru
        if ($request->hasFile('foto')) {
            // hapus foto lama jika ada
            if ($item->foto && file_exists(public_path($item->foto))) {
                unlink(public_path($item->foto));
            }

            $foto = $request->file('foto');
            $namaFile = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('foto_item'), $namaFile);

            $validated['foto'] = 'foto_item/' . $namaFile;
        }

        $item->update($validated);

        return redirect()->back()->with('success', 'Item berhasil diperbarui');
    }


    public function destroy($id)
    {
        $item = ItemModel::findOrFail($id);

        // hapus foto jika ada
        if ($item->foto && file_exists(public_path($item->foto))) {
            unlink(public_path($item->foto));
        }

        $item->delete();

        return redirect()->back()->with('success', 'Item berhasil dihapus');
    }
}
