<!DOCTYPE html>
<html>
<head>
    <title>Form Input Mitigasi Berita</title>
</head>
<body>
    <h2>Input Data Berita</h2>

    <form action="/save" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>

        <label>Lokasi:</label><br>
        <input type="text" name="lokasi"><br><br>

        <label>Judul:</label><br>
        <input type="text" name="judul"><br><br>

        <label>Deskripsi:</label><br>
        <input type="text" name="deskripsi"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>