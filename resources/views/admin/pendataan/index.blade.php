@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Pendataan Magang</h2>

    <!-- Form Input -->
    <div class="card mb-4">
        <div class="card-header">Tambah / Edit Data Magang</div>
        <div class="card-body">
            <form id="formPendataan">
                @csrf
                <input type="hidden" name="id" id="dataId">

                <div class="row mb-3">
                    <div class="col">
                        <input type="text" name="universitas" id="universitas" class="form-control" placeholder="Universitas" required>
                    </div>
                    <div class="col">
                        <input type="number" name="jumlah" id="jumlah" class="form-control" placeholder="Jumlah orang" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <input type="date" name="bulan_masuk" id="bulan_masuk" class="form-control" required>
                    </div>
                    <div class="col">
                        <input type="date" name="bulan_keluar" id="bulan_keluar" class="form-control" required>
                    </div>
                </div>

                <!-- Tombol aksi sejajar -->
                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
                    <button type="button" id="btnEdit" class="btn btn-warning d-none">Edit</button>
                    <button type="button" id="btnDelete" class="btn btn-danger d-none">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card">
        <div class="card-header">Visualisasi Timeline</div>
        <div class="card-body">
            <div id="visualization" style="height: 400px; border: 1px solid #ccc;"></div>
        </div>
    </div>
</div>

<!-- Vis Timeline -->
<link href="https://unpkg.com/vis-timeline@latest/dist/vis-timeline-graph2d.min.css" rel="stylesheet" />
<script src="https://unpkg.com/vis-timeline@latest/dist/vis-timeline-graph2d.min.js"></script>

<script>
    const container = document.getElementById('visualization');

    const items = new vis.DataSet([
        @foreach($data as $d)
        {
            id: {{ $d->id }},
            content: '{{ $d->universitas }} ({{ $d->jumlah }} org)',
            start: '{{ $d->bulan_masuk }}',
            end: '{{ $d->bulan_keluar }}'
        },
        @endforeach
    ]);

    const timeline = new vis.Timeline(container, items, {});
    let selectedId = null;

    // === PILIH ITEM TIMELINE ===
    timeline.on('select', function (props) {
        const btnEdit = document.getElementById('btnEdit');
        const btnDelete = document.getElementById('btnDelete');

        if (props.items.length > 0) {
            selectedId = props.items[0];
            const item = items.get(selectedId);

            document.getElementById('universitas').value = item.content.split(' (')[0];
            document.getElementById('jumlah').value = item.content.match(/\d+/)[0];
            document.getElementById('bulan_masuk').value = item.start.substring(0, 10);
            document.getElementById('bulan_keluar').value = item.end.substring(0, 10);

            btnEdit.classList.remove('d-none');
            btnDelete.classList.remove('d-none');
        }
    });

    // === SIMPAN DATA BARU ===
    document.getElementById('formPendataan').addEventListener('submit', function(e) {
        e.preventDefault();

        fetch("{{ route('admin.pendataan.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: new FormData(this)
        })
        .then(res => res.json())
        .then(data => {
            items.add({
                id: data.id,
                content: `${data.universitas} (${data.jumlah} org)`,
                start: data.bulan_masuk,
                end: data.bulan_keluar
            });

            this.reset();
            alert('Data berhasil ditambahkan');
        });
    });

    // === EDIT DATA ===
    document.getElementById('btnEdit').addEventListener('click', function () {
        if (!selectedId) return;

        const formData = new FormData(document.getElementById('formPendataan'));
        formData.append('_method', 'PUT');

        fetch(`/admin/pendataan/${selectedId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            items.update({
                id: data.id,
                content: `${data.universitas} (${data.jumlah} org)`,
                start: data.bulan_masuk,
                end: data.bulan_keluar
            });

            alert('Data berhasil diupdate');
        });
    });

    // === HAPUS DATA ===
    document.getElementById('btnDelete').addEventListener('click', function () {
        if (!selectedId) return;
        if (!confirm('Yakin ingin menghapus data ini?')) return;

        fetch(`/admin/pendataan/${selectedId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(() => {
            items.remove(selectedId);
            document.getElementById('formPendataan').reset();
            selectedId = null;
            alert('Data berhasil dihapus');
        });
    });
</script>

@endsection
