<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $artikel->title }}</title>
</head>
<body>
    <a href="{{ url('/') }}">← Kembali ke Home</a>
    
    <h1>{{ $artikel->title }}</h1>
    <small>Diposting pada: {{ $artikel->created_at->format('d M Y') }}</small>
    <hr>

    <div style="margin-top: 20px; line-height: 1.6;">
        {{ $artikel->body }}
    </div>
</body>
</html>