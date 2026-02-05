<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Kelas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    h1 {
      margin-bottom: 20px;
    }
    .card {
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .table th, .table td {
      vertical-align: middle;
    }
    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.875rem;
    }
    .table-hover tbody tr:hover {
      background-color: #e9f7ff;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">Sistem Sekolah</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('kelas.index') }}">Data Kelas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('siswa.index') }}">Data siswa</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">

  <div class="card">
    <div class="card-body">
      <h1 class="card-title text-center">Data Kelas</h1>

      <!-- Flash message -->
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('kelas.create') }}" class="btn btn-primary">Tambah Kelas</a>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>No.</th>
              <th>Nama Kelas</th>
              <th>Jurusan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $dt)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $dt->nama_kelas }}</td>
              <td>{{ $dt->jurusan }}</td>
              <td>
                <a href="{{ route('kelas.edit', $dt->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                <form action="{{ route('kelas.destroy', $dt->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
              </td>
            </tr>
            @endforeach
            @if($data->isEmpty())
            <tr>
              <td colspan="4" class="text-center">Data kelas belum tersedia.</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>

    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
