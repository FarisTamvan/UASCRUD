<form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" required>
    </div>

    <div>
        <label>Merek Barang</label>
        <input type="text" name="merek_barang" required>
    </div>

    <div>
        <label>Foto</label>
        <input type="file" name="foto">
    </div>

    <button type="submit">Simpan</button>
</form>
