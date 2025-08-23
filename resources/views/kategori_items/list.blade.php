@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalKategori">
                    + Master Items Kategori
                </button>
                <a href="{{ route('master-items') }}">
                    <button type="button" class="btn btn-secondary">
                        Kembali Ke Master Item
                    </button>
                </a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Kategori</div>

                <div class="card-body">
                    <table id="table_kategori" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Kode Kategori</th>
                                <th>Nama Kategori</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kategori as $row) : ?>
                                <tr>
                                    <td><?= $row->kode_kategori ?></td>
                                    <td><?= $row->nama_kategori ?></td>
                                    <td>
                                        <button
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit"
                                            class="btn btn-sm btn-warning btn-edit"
                                            data-id="{{ $row->idkategori }}"
                                            data-kode="{{ $row->kode_kategori }}"
                                            data-nama="{{ $row->nama_kategori }}">
                                            Edit
                                        </button>


                                        <button
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDelete"
                                            class="btn btn-sm btn-danger btn-delete"
                                            data-id="{{ $row->idkategori }}"
                                            data-nama="{{ $row->nama_kategori }}">
                                            Hapus
                                        </button>
                                        <a href="{{ route('kategori.items', $row->idkategori) }}">
                                            <button class="btn btn-success">
                                                Lihat Items
                                            </button>
                                        </a>


                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>


                </div>
            </div>
        </div>
    </div>
</div>


{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="modalKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKategoriLabel">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url('kategori/store') }}" method="POST" enctype="application/x-www-form-urlencoded">
                @csrf
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="kode_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" name="kode_kategori" id="kode_kategori" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- edit kategori -->

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('kategori.update') }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_kategori" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_kode" class="form-label">Kode Kategori</label>
                        <input type="text" class="form-control" name="kode_kategori" id="edit_kode" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="nama_kategori" id="edit_nama" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>



<!-- delete kategori -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('kategori_destroy') }}">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input hidden name="id_kategori" id="delete_id">
                    <p>Apakah Anda yakin ingin menghapus kategori <strong id="delete_nama"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>




<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table_kategori').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            lengthMenu: [5, 10, 25, 50],
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json"
            }
        });
    });
</script>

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




@endsection
@section('js')
@include('master_items.index.js')
@endsection