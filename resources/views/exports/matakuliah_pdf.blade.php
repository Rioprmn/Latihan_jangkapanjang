<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Matakuliah</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h3>Data Matakuliah</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Matakuliah</th>
                <th>SKS</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($matakuliahs as $m)
            <tr>
                <td>{{ $m->id_matakuliah }}</td>
                <td>{{ $m->nama_matakuliah }}</td>
                <td>{{ $m->sks }}</td>
                <td>{{ optional($m->jurusan)->nama_jurusan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
