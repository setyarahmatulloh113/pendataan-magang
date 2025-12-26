@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-3">Kelola Logbook</h2>
    <p class="text-muted mb-4">
        Halaman untuk memeriksa logbook harian peserta magang.
    </p>

    @if($logbooks->count() == 0)
        <div class="alert alert-info">
            Belum ada logbook yang dikirim oleh peserta.
        </div>
    @else
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Peserta</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Kendala</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logbooks as $logbook)
                    <tr>
                        <td>{{ $logbook->user->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($logbook->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $logbook->kegiatan }}</td>
                        <td>{{ $logbook->kendala ?? '-' }}</td>
                        <td>
                            <span class="badge 
                                {{ $logbook->status == 'approved' ? 'bg-success' : 
                                   ($logbook->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($logbook->status) }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.logbook.update', $logbook->id) }}">
                                @csrf
                                <select name="status" class="form-select form-select-sm mb-2" required>
                                    <option value="pending" {{ $logbook->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved">Approve</option>
                                    <option value="rejected">Reject</option>
                                </select>

                                <textarea name="catatan_admin"
                                    class="form-control form-control-sm mb-2"
                                    placeholder="Catatan (wajib jika ditolak)">{{ $logbook->catatan_admin }}</textarea>

                                <button class="btn btn-sm btn-primary w-100">
                                    Simpan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
