<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logbook Harian</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h4 class="mb-3">Logbook Harian</h4>

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
            ⬅️ Kembali ke Beranda
        </a>

        <a href="{{ route('user.logbook.download') }}" class="btn btn-danger">
            📥 Download Logbook (PDF)
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Form Input Logbook --}}
    <div class="card mb-4">
        <div class="card-header">Isi Logbook</div>
        <div class="card-body">
            <form method="POST" action="{{ route('user.logbook.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kegiatan</label>
                    <textarea name="kegiatan" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kendala</label>
                    <textarea name="kendala" class="form-control" rows="2"></textarea>
                </div>

                <button class="btn btn-primary">
                    💾 Simpan Logbook
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat Logbook --}}
    <div class="card">
        <div class="card-header">Riwayat Logbook</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="15%">Tanggal</th>
                        <th>Kegiatan</th>
                        <th width="15%">Status</th>
                        <th width="25%">Catatan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logbooks as $logbook)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($logbook->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $logbook->kegiatan }}</td>
                        <td>
                            <span class="badge
                                {{ $logbook->status == 'approved' ? 'bg-success' :
                                   ($logbook->status == 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($logbook->status) }}
                            </span>
                        </td>
                        <td>{{ $logbook->catatan_admin ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada logbook
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
