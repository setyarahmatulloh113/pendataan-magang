<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logbook Magang</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

    <h3>Logbook Harian Magang</h3>
    <p>
        <strong>Nama:</strong> {{ $user->name }}<br>
        <strong>Email:</strong> {{ $user->email }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Kendala</th>
                <th>Status</th>
                <th>Catatan Admin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logbooks as $i => $logbook)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($logbook->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $logbook->kegiatan }}</td>
                <td>{{ $logbook->kendala ?? '-' }}</td>
                <td>{{ ucfirst($logbook->status) }}</td>
                <td>{{ $logbook->catatan_admin ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
