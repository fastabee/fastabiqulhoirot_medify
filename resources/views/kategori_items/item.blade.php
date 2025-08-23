@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div style="display: flex; justify-content: left; padding: 20px;">
            <a href="{{ route('kategori_item') }}">
                <button style="width: 100px; " class="btn btn-danger">Kembali</button>
            </a>
        </div>

        <div style="display: flex; justify-content: left; padding: 20px; width: 400px;" class="card-header bg-primary text-white">
            <h5 class="mb-0">Items pada Kategori: {{ $kategori->nama_kategori }}</h5>
        </div>
        <div class="card-body">
            <table id="itemsTable" class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Harga Beli</th>
                        <th>Laba</th>
                        <th>Supplier</th>
                        <th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td>{{ $item->laba }}%</td>
                        <td>{{ $item->supplier }}</td>
                        <td>{{ $item->jenis }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada item untuk kategori ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery & DataTables -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#itemsTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
            },
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50],
        });
    });
</script>
@endpush