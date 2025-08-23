@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalItem">
                    + Tambah Item
                </button>

            </div>
            <div class="card">



                <div class="card-header">Daftar Items</div>

                <div class="card-body">

                    {{-- 🔹 Filter --}}
                    <div class="mb-3 row">
                        <div class="col-md-2">
                            <input type="text" id="filterKode" class="form-control" placeholder="Cari Kode">
                        </div>
                        <div class="col-md-2">
                            <input type="text" id="filterNama" class="form-control" placeholder="Cari Nama">
                        </div>
                        <div class="col-md-2">
                            <input type="number" id="filterHargaMin" class="form-control" placeholder="Harga Min">
                        </div>
                        <div class="col-md-2">
                            <input type="number" id="filterHargaMax" class="form-control" placeholder="Harga Max">
                        </div>
                        <div class="col-md-2">
                            <button id="resetFilter" class="btn btn-secondary w-100">Reset Filter</button>
                        </div>
                    </div>

                    {{-- 🔹 Tabel --}}
                    <table id="table_items" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Harga Beli</th>
                                <th>Laba</th>
                                <th>Supplier</th>
                                <th>Jenis</th>
                                <th>Kategori</th>
                                <th>Foto</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item as $row)
                            <tr>
                                <td>{{ $row->kode }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->harga_beli }}</td>
                                <td>{{ $row->laba }}%</td>
                                <td>{{ $row->supplier }}</td>
                                <td>{{ $row->jenis }}</td>
                                <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>
                                <td>
                                    @if($row->foto)
                                    <a href="#"
                                        class="lihat-foto"
                                        data-foto="{{ asset($row->foto) }}"
                                        data-nama="{{ $row->nama }}">
                                        Lihat Foto
                                    </a>
                                    @else
                                    -
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>





            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="modalFoto" tabindex="-1" aria-labelledby="modalFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFotoLabel">Foto Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewFoto" src="" class="img-fluid" alt="Foto Item">
                <p class="mt-2" id="namaItem"></p>
            </div>
        </div>
    </div>
</div>


<!-- Modal Tambah Item -->
<!-- Modal Tambah Item -->
<div class="modal fade" id="modalItem" tabindex="-1" aria-labelledby="modalItemLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalItemLabel">Tambah Item Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" name="kode" id="kode" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="harga_beli" class="form-label">Harga Beli</label>
                            <input type="number" name="harga_beli" id="harga_beli" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="laba" class="form-label">Laba (%)</label>
                            <input type="number" name="laba" id="laba" class="form-control" required>
                        </div>

                        {{-- Supplier manual --}}
                        <div class="col-md-6">
                            @php $selected = old('supplier') ?? ''; @endphp
                            <label for="supplier" class="form-label">Supplier</label>
                            <select class="form-control" required name="supplier" id="supplier">
                                <option @if($selected=='' ) selected @endif value="">--Pilih--</option>
                                <option @if($selected=='Tokopaedi' ) selected @endif>Tokopaedi</option>
                                <option @if($selected=='Bukulapuk' ) selected @endif>Bukulapuk</option>
                                <option @if($selected=='TokoBagas' ) selected @endif>TokoBagas</option>
                                <option @if($selected=='E Commurz' ) selected @endif>E Commurz</option>
                                <option @if($selected=='Blublu' ) selected @endif>Blublu</option>
                            </select>
                        </div>

                        {{-- Jenis manual --}}
                        <div class="col-md-6">
                            @php $selected = old('jenis') ?? ''; @endphp
                            <label for="jenis" class="form-label">Jenis</label>
                            <select class="form-control" required name="jenis" id="jenis">
                                <option @if($selected=='' ) selected @endif value="">--Pilih--</option>
                                <option @if($selected=='Obat' ) selected @endif>Obat</option>
                                <option @if($selected=='Alkes' ) selected @endif>Alkes</option>
                                <option @if($selected=='Matkes' ) selected @endif>Matkes</option>
                                <option @if($selected=='Umum' ) selected @endif>Umum</option>
                                <option @if($selected=='ATK' ) selected @endif>ATK</option>
                            </select>
                        </div>

                        {{-- Kategori (ambil dari DB) --}}
                        <div class="col-md-6">
                            <label for="idkategori" class="form-label">Kategori</label>
                            <select name="idkategori" id="idkategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $kat)
                                <option value="{{ $kat->idkategori }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Foto --}}
                        <div class="col-md-6">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Item</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditLabel">Edit Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label for="edit_kode" class="form-label">Kode</label>
                        <input type="text" class="form-control" id="edit_kode" name="kode" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_harga" class="form-label">Harga Beli</label>
                        <input type="number" class="form-control" id="edit_harga" name="harga_beli" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_laba" class="form-label">Laba (%)</label>
                        <input type="number" class="form-control" id="edit_laba" name="laba" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_supplier" class="form-label">Supplier</label>
                        <input type="text" class="form-control" id="edit_supplier" name="supplier">
                    </div>

                    <div class="mb-3">
                        <label for="edit_jenis" class="form-label">Jenis</label>
                        <input type="text" class="form-control" id="edit_jenis" name="jenis">
                    </div>

                    <div class="mb-3">
                        <label for="edit_kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="edit_kategori" name="idkategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $kat)
                            <option value="{{ $kat->idkategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_foto" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
                        <div class="mt-2">
                            <img id="preview_edit_foto" src="" alt="Foto Item" class="img-thumbnail" width="100">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Delete -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formDelete" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h5 class="modal-title" id="modalDeleteLabel">Hapus Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus item <strong id="delete_nama"></strong>?</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>










<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Edit
        document.querySelectorAll(".btn-edit").forEach(btn => {
            btn.addEventListener("click", function() {
                let id = this.dataset.id;
                let kode = this.dataset.kode;
                let nama = this.dataset.nama;

                document.getElementById("edit_id").value = id;
                document.getElementById("edit_kode").value = kode;
                document.getElementById("edit_nama").value = nama;
                // Tidak perlu modal.show(), karena pakai data-bs-toggle
            });
        });

        // Delete
        document.querySelectorAll(".btn-delete").forEach(btn => {
            btn.addEventListener("click", function() {
                let id = this.dataset.id;
                let nama = this.dataset.nama;

                document.getElementById("delete_id").value = id;
                document.getElementById("delete_nama").innerText = nama;
                // Tidak perlu modal.show()
            });
        });
    });
</script>

<script>
    $(document).on('click', '.lihat-foto', function(e) {
        e.preventDefault();
        let foto = $(this).data('foto');
        let nama = $(this).data('nama');

        $('#previewFoto').attr('src', foto);
        $('#namaItem').text(nama);
        $('#modalFoto').modal('show');
    });
</script>


<script>
    // Modal Edit
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        let kode = $(this).data('kode');
        let nama = $(this).data('nama');
        let harga = $(this).data('harga');
        let laba = $(this).data('laba');
        let supplier = $(this).data('supplier');
        let jenis = $(this).data('jenis');
        let kategori = $(this).data('kategori');

        $('#edit_id').val(id);
        $('#edit_kode').val(kode);
        $('#edit_nama').val(nama);
        $('#edit_harga').val(harga);
        $('#edit_laba').val(laba);
        $('#edit_supplier').val(supplier);
        $('#edit_jenis').val(jenis);
        $('#edit_kategori').val(kategori);

        // set form action ke route update, misalnya /items/{id}
        $('#formEdit').attr('action', '/items/' + id);

        // jika ada foto, bisa load via ajax atau simpan di data-foto
        $('#preview_edit_foto').attr('src', $(this).data('foto') || '');
    });

    // Modal Delete
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        let nama = $(this).data('nama');

        $('#delete_nama').text(nama);
        $('#formDelete').attr('action', '/items/' + id);
    });
</script>



<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        let table = $('#table_items').DataTable();

        // 🔹 Custom filter
        $.fn.dataTable.ext.search.push(function(settings, data) {
            let kode = $('#filterKode').val().toLowerCase();
            let nama = $('#filterNama').val().toLowerCase();
            let hargaMin = parseInt($('#filterHargaMin').val()) || 0;
            let hargaMax = parseInt($('#filterHargaMax').val()) || Infinity;

            let kodeTable = data[0].toLowerCase(); // kolom kode
            let namaTable = data[1].toLowerCase(); // kolom nama
            let hargaTable = parseInt(data[2].replace(/\D/g, '')) || 0; // kolom harga

            if (kode && !kodeTable.includes(kode)) return false;
            if (nama && !namaTable.includes(nama)) return false;
            if (hargaTable < hargaMin || hargaTable > hargaMax) return false;

            return true;
        });

        // 🔹 Event filter
        $('#filterKode, #filterNama, #filterHargaMin, #filterHargaMax').on('keyup change', function() {
            table.draw();
        });

        // 🔹 Reset filter
        $('#resetFilter').on('click', function() {
            $('#filterKode').val('');
            $('#filterNama').val('');
            $('#filterHargaMin').val('');
            $('#filterHargaMax').val('');
            table.search('').columns().search('').draw();
        });
    });
</script>



@endsection
@section('js')
@include('master_items.index.js')
@endsection