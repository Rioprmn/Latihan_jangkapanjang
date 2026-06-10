<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Jurusan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h3>Data Jurusan</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Jurusan</th>
                <th>Akreditasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusans as $j)
            <tr>
                <td>{{ $j->id_jurusan }}</td>
                <td>{{ $j->nama_jurusan }}</td>
                <td>{{ $j->akreditasi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
