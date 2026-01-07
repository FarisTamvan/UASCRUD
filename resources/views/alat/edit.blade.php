<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat Kesehatan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Alat Kesehatan</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('alat.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">ID Barang</label>
                    <input type="text" name="id_barang" class="form-control" value="{{ $data->id_barang }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="{{ $data->nama_barang }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Merek Barang</label>
                    <input type="text" name="merek_barang" class="form-control" value="{{ $data->merek_barang }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control mb-2">
                    @if ($data->foto)
                        <img src="{{ asset('storage/'.$data->foto) }}" width="120" class="rounded">
                    @endif
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>

    </div>

</div>

</body>
</html>
