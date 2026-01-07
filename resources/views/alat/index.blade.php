<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h5 class="mb-0">Data Alat Kesehatan</h5>
            <a href="{{ route('alat.create') }}" class="btn btn-light btn-sm">
                + Tambah Alat
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Merek</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->id_barang }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->merek_barang }}</td>
                        <td class="text-center">
                            @if ($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}" width="80" class="rounded">
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('alat.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <a href="{{ route('alat.delete', $item->id) }}"
                               onclick="return confirm('Yakin hapus data ini?')"
                               class="btn btn-danger btn-sm">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data belum ada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
