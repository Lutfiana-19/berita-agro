<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Artikel</title>
</head>
<body>
    <h1>Tambah Artikel Baru</h1>
    <a href="{{ url('/') }}">← Kembali ke Home</a>
    <hr><br>

    <form action="{{ url('/admin/artikel') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label><b>Judul Artikel:</b></label><br>
        <input type="text" name="title" required style="width: 100%; max-width: 600px; padding: 8px;"><br><br>

        <label><b>Isi Artikel:</b></label><br>
        <textarea name="body" rows="10" required style="width: 100%; max-width: 600px; padding: 8px;"></textarea><br><br>

        <label><b>Pilih Gambar Artikel:</b></label><br>
        <input type="file" name="gambar" accept="image/*" style="padding: 8px;"><br><br>

        <button type="submit" style="background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer;">
            Simpan Artikel
        </button>
    </form>
</body>
</html>