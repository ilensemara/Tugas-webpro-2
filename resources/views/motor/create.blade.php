<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Motor - Aplikasi Penjualan Motor</title>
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
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h4 mb-0 text-dark">Tambah Motor Baru</h2>
                        <a href="{{ route('motor.index') }}" class="btn btn-secondary px-4">Kembali</a>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('motor.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_motor" class="form-label">Nama Motor</label>
                            <input type="text" class="form-control" id="nama_motor" name="nama_motor" value="{{ old('nama_motor') }}" required placeholder="Contoh: CBR 150R">
                            @if ($errors->has('nama_motor'))
                                <span class="label label-danger" style="color: red;">{{ $errors->first('nama_motor') }}</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="merk_id" class="form-label">Merk Motor</label>
                            <select class="form-select" id="merk_id" name="merk_id" required>
                                <option value="" disabled selected>Pilih Merk</option>
                                @foreach($merks as $m)
                                    <option value="{{ $m->id }}" @if(old('merk_id') == $m->id) selected @endif>
                                        {{ $m->nama_merk }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($errors->has('merk_id'))
                                <span class="label label-danger" style="color: red;">{{ $errors->first('merk_id') }}</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga') }}" required placeholder="Contoh: 35000000">
                            @if ($errors->has('harga'))
                                <span class="label label-danger" style="color: red;">{{ $errors->first('harga') }}</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="qty" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="qty" name="qty" value="{{ old('qty') }}" required placeholder="Contoh: 5">
                            @if ($errors->has('qty'))
                                <span class="label label-danger" style="color: red;">{{ $errors->first('qty') }}</span>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="warna" class="form-label">Warna</label>
                            <input type="text" class="form-control" id="warna" name="warna" value="{{ old('warna') }}" required placeholder="Contoh: Hitam Merah">
                            @if ($errors->has('warna'))
                                <span class="label label-danger" style="color: red;">{{ $errors->first('warna') }}</span>
                            @endif
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-2.5">Simpan Data Motor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
