@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Daftar Berkas User</h2>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Nama User</th>
                        <th>Sertifikat</th>
                        <th>CV</th>
                        <th>Surat Magang</th>
                        <th>Status</th>
                        <th width="320">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($files as $file)
                    <tr>
                        <td>{{ $file->user->name }}</td>

                        <td class="text-center">
                            <a href="{{ asset('storage/'.$file->sertifikat) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                Lihat
                            </a>
                        </td>

                        <td class="text-center">
                            <a href="{{ asset('storage/'.$file->cv) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                Lihat
                            </a>
                        </td>

                        <td class="text-center">
                            <a href="{{ asset('storage/'.$file->surat_magang) }}" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                Lihat
                            </a>
                        </td>

                        {{-- Status --}}
                        <td class="text-center">
                            <span class="badge 
                                {{ $file->status == 'diterima' ? 'bg-success' : 
                                   ($file->status == 'ditolak' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($file->status) }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <form action="{{ route('admin.berkas.update', $file->id) }}" method="POST">
                                @csrf

                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="pending" {{ $file->status=='pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="diterima" {{ $file->status=='diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="ditolak" {{ $file->status=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </div>

                                    <div class="col-md-5">
                                        <input type="text" 
                                               name="komentar" 
                                               class="form-control form-control-sm"
                                               placeholder="Komentar (jika ditolak)"
                                               value="{{ $file->komentar }}">
                                    </div>

                                    <div class="col-md-3 d-grid">
                                        <button class="btn btn-sm btn-primary">
                                            Update
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada berkas yang diupload
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
