<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Motor - Aplikasi Penjualan Motor</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('motor.index') }}">🏍️ Penjualan Motor</a>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">Halo, {{ Auth::user()->name ?? 'User' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0 text-dark">Daftar Produk Motor</h2>
                <a href="{{ route('motor.create') }}" class="btn btn-primary px-4">+ Tambah Motor</a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 5%">No</th>
                            <th scope="col">Nama Motor</th>
                            <th scope="col">Merk</th>
                            <th scope="col">Harga (Rp)</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Warna</th>
                            <th scope="col" style="width: 18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($motors as $index => $motor)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $motor->nama_motor }}</strong></td>
                                <td>
                                    <span class="badge bg-secondary px-2 py-1.5">{{ $motor->merk->nama_merk ?? 'N/A' }}</span>
                                </td>
                                <td>Rp {{ number_format($motor->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if($motor->stok <= 2)
                                        <span class="text-danger fw-bold badge bg-danger-subsub bg-danger text-white">{{ $motor->stok }} (Kritis)</span>
                                    @else
                                        <span class="badge bg-success text-white">{{ $motor->stok }}</span>
                                    @endif
                                </td>
                                <td>{{ $motor->warna }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('motor.edit', $motor->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('motor.destroy', $motor->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada data motor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
