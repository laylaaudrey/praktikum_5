<!DOCTYPE html>
<html>
<head>
    <title>Data Mitigasi Berita</title>
</head>
<body>
    <h2>Data Mitigasi Berita</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Lokasi</th>
            <th>Judul</th>
            <th>Deskripsi</th>
        </tr>

        @foreach($Mitigasi as $mt)
        <tr>
            <td>{{ $mt->id }}</td>
            <td>{{ $mt->nama }}</td>
            <td>{{ $mt->lokasi}}</td>
            <td>{{ $mt->judul }}</td>
            <td>{{ $mt->deskripsi }}</td>
        </tr>
        @endforeach
    </table>

   
</body>
</html>
