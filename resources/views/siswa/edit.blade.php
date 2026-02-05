<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h3>Edit Data</h3>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nis</label>
        <input
            type="text"
            name="nis"
            class="form-control"
            value="{{ $siswa->nis }}"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <input
            type="text"
            name="nama"
            class="form-control"
            value="{{ $siswa->nama }}"
            required>
    </div>
       <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input
            type="text"
            name="kelas"
            class="form-control"
            value="{{ $siswa->kelas }}"
            required>
    </div>
    <div class="mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <input
            type="text"
            name="jk"
            class="form-control"
            value="{{ $siswa->jk }}"
            required>
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <input
            type="text"
            name="alamat"
            class="form-control"
            value="{{ $siswa->alamat }}"
            required>
    </div>
    <div class="mb-3">
        <label class="form-label">No Hp</label>
        <input
            type="text"
            name="no_hp"
            class="form-control"
            value="{{ $siswa->no_hp }}"
            required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>


</div>
</body>
</html>