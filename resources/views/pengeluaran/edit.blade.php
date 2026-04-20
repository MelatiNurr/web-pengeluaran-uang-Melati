<!DOCTYPE html>
<html>
<head>
    <title>Edit Pengeluaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="text-center mb-4">Edit Pengeluaran</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali inputanmu:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pengeluaran.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $data->tanggal }}" required>
            </div>

            <div class="mb-3">
                <label>Nama Pengeluaran</label>
                <input type="text" name="nama_pengeluaran" class="form-control" value="{{ $data->nama_pengeluaran }}" required>
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ $data->jumlah }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" value="{{ $data->kategori }}" required>
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ $data->keterangan }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>