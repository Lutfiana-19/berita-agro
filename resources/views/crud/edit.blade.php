<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Artikel</title>
</head>
<body>
    <h1>Edit Artikel</h1>
    <a href="{{ url('/') }}">← Batal dan Kembali</a>
    <hr><br>

    <!-- Jalur diganti ke POST update biar anti-macet -->
    <form action="{{ url('/admin/artikel/' . $artikel->id . '/update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label><b>Judul Artikel:</b></label><br>
        <input type="text" name="title" value="{{ $artikel->title }}" required style="width: 100%; max-width: 600px; padding: 8px;"><br><br>

        <label><b>Isi Artikel:</b></label><br>
        <textarea name="body" rows="10" required style="width: 100%; max-width: 600px; padding: 8px;">{{ $artikel->body }}</textarea><br><br>

        <label><b>Gambar Artikel Saat Ini:</b></label><br>
        @if($artikel->gambar)
            <div style="margin: 10px 0;">
                @if(filter_var($artikel->gambar, FILTER_VALIDATE_URL))
                    <img src="{{ $artikel->gambar }}" style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px; display: block; margin-bottom: 5px;">
                @else
                    <img src="{{ asset('artikel_images/' . $artikel->gambar) }}" style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px; display: block; margin-bottom: 5px;">
                @endif
                
                <label style="color: red; font-weight: bold; cursor: pointer;">
                    <input type="checkbox" name="hapus_gambar" value="1"> ❌ Centang ini untuk Hapus Foto Saat Ini
                </label>
            </div>
        @else
            <p style="color: #888; font-size: 13px;">* Artikel ini belum memiliki gambar.</p>
        @endif
        <br>

        <label><b>Ganti / Unggah Gambar Baru:</b></label><br>
        <input type="file" name="gambar" accept="image/*" style="padding: 8px;"><br>
        <small style="color: #666;">* Abaikan saja jika tidak ingin mengganti foto</small><br><br>

        <button type="submit" style="background: orange; color: white; padding: 10px 20px; border: none; cursor: pointer; font-weight: bold;">
            Perbarui Artikel
        </button>
    </form>
</body>
</html>