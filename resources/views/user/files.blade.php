<!DOCTYPE html>
<html>
<head>
    <title>Upload Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    {{-- HEADER + TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Upload Berkas Magang</h2>

        <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary">
            ← Kembali ke Beranda
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('user.berkas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Upload CV</label>
            <input type="file" name="cv" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Upload Sertifikat</label>
            <input type="file" name="sertifikat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Upload Surat Magang</label>
            <input type="file" name="surat_magang" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Upload
        </button>
    </form>

    <hr class="my-5">

    <h4>Status Berkas Anda</h4>

    @if($files->count() == 0)
        <p>Belum ada berkas diupload.</p>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Komentar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($files as $file)
                <tr>
                    <td>
                        <a href="{{ asset('storage/'.$file->path) }}" target="_blank">
                            {{ $file->nama_file }}
                        </a>
                    </td>
                    <td>{{ $file->created_at->format('d-m-Y') }}</td>
                    <td>
                        @if($file->status == 'pending')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif ($file->status == 'diterima')
                            <span class="badge bg-success">Diterima</span>
                        @elseif ($file->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>{{ $file->komentar ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

</body>
</html>
