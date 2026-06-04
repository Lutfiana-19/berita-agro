<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        .btn { padding: 10px 15px; text-decoration: none; color: white; font-weight: bold; border-radius: 3px; border: none; cursor: pointer; display: inline-block; }
        .btn-green { background-color: #00a65a; }
        .btn-purple { background-color: #605ca8; }
        .btn-orange { background-color: #f39c12; }
        .btn-red { background-color: #dd4b39; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 3px; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .alert-info { background-color: #d1ecf1; color: #0c5460; }
        .artikel-item { display: flex; gap: 20px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        .artikel-img { width: 150px; height: 100px; object-fit: cover; background-color: #eee; display: flex; align-items: center; justify-content: center; color: #888; font-size: 12px; border-radius: 5px; }
        .artikel-content { flex: 1; }
        .artikel-title { margin: 0 0 10px 0; font-size: 20px; }
        .artikel-title a { color: #007bff; text-decoration: none; }
        .artikel-title a:hover { text-decoration: underline; }
        .artikel-meta { color: #666; font-size: 13px; margin-bottom: 15px; }
        .artikel-action { margin-top: 15px; display: flex; gap: 10px; }
    </style>
</head>
<body>

    <h1>Daftar Berita Terbaru</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div style="margin-bottom: 30px; display: flex; gap: 10px;">
        <a href="{{ url('/admin/artikel/create') }}" class="btn btn-green">+ Tambah Artikel Baru</a>
        <a href="{{ url('/admin/fetch-aggregator') }}" class="btn btn-purple">🔄 Ambil Berita Otomatis (Aggregator)</a>
    </div>

    @if($artikels->count() > 0)
        @foreach($artikels as $artikel)
            <div class="artikel-item">
                
                <div>
                    @if($artikel->gambar)
                        @if(filter_var($artikel->gambar, FILTER_VALIDATE_URL))
                            <img src="{{ $artikel->gambar }}" alt="Gambar" style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px;">
                        @else
                            <img src="{{ asset('artikel_images/' . $artikel->gambar) }}" alt="Gambar" style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px;">
                        @endif
                    @else
                        <div class="artikel-img">No Image</div>
                    @endif
                </div>

                <div class="artikel-content">
                    <h2 class="artikel-title">
                        <a href="{{ url('/artikel/' . $artikel->slug) }}">{{ $artikel->title }}</a>
                    </h2>
                    
                    <div style="margin-bottom: 10px; color: #333;">
                        {!! $artikel->body !!}
                    </div>

                    <div class="artikel-meta">
                        Diposting pada: {{ $artikel->created_at->translatedFormat('d M Y') }}
                    </div>

                    <div class="artikel-action">
                        <a href="{{ url('/admin/artikel/' . $artikel->id . '/edit') }}" class="btn btn-orange" style="padding: 5px 10px; font-size: 13px;">Edit Berita</a>
                        
                        <form action="{{ url('/admin/artikel/' . $artikel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-red" style="padding: 5px 10px; font-size: 13px;">Hapus Berita</button>
                        </form>
                    </div>
                </div>

            </div>
        @endforeach
    @else
        <p style="color: #666; font-style: italic;">Belum ada berita yang tersedia.</p>
    @endif

</body>
</html>