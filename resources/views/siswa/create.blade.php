<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <h3>Tambah siswa</h3>
        <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nis" class="form-label">Nis</label>
            <input type="text" class="form-control" id="nis" name="nis">
</div>
<div class="mb-3">
    <label for="nama" class="form-label">Nama Siswa</label>
    <input type="text" class ="form-control" id="nama" name="nama">
    
</div>
<div class="mb-3">
    <label for="kelas" class="form-label">Kelas</label>
    <input type="text" class ="form-control" id="kelas" name="kelas">
    
</div>
<div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>

    <div class="form-check">
        <input class="form-check-input" type="radio" name="jk" value="L">
        <label class="form-check-label">Laki-laki</label>
    </div>

    <div class="form-check">
        <input class="form-check-input" type="radio" name="jk" value="P">
        <label class="form-check-label">Perempuan</label>
    </div>

</div>
<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <input type="text" class ="form-control" id="alamat" name="alamat">
    
</div>
<div class="mb-3">
    <label for="no_hp" class="form-label">No Hp</label>
    <input type="text" class ="form-control" id="no_hp" name="no_hp">
    
</div>
<button type="submit" class="btn btn-primary">Simpan</button>

<form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>