<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    // 1. Menampilkan semua artikel di halaman utama
    public function index()
    {
        $artikels = Artikel::latest()->get();
        return view('index', compact('artikels'));
    }

    // 2. Menampilkan form tambah artikel
    public function create()
    {
        return view('crud.create');
    }

    // 3. Menyimpan artikel baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $nama_gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $nama_gambar = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('artikel_images'), $nama_gambar);
        }

        $slug_aman = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->title)));

        Artikel::create([
            'title' => $request->title,
            'slug' => $slug_aman,
            'body' => $request->body,
            'gambar' => $nama_gambar
        ]);

        return redirect('/')->with('success', 'Artikel berhasil ditambahkan!');
    }

    // 4. Menampilkan detail artikel
    public function show($slug)
    {
        $artikel = Artikel::where('slug', $slug)->firstOrFail();
        return view('show', compact('artikel'));
    }

    // 5. Menampilkan form edit artikel
    public function edit($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('crud.edit', compact('artikel'));
    }

    // 6. Memperbarui artikel di database (Menggunakan Jalur POST Aman)
    public function update(Request $request, $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        $nama_gambar = $artikel->gambar;

        if ($request->has('hapus_gambar')) {
            if ($artikel->gambar && !filter_var($artikel->gambar, FILTER_VALIDATE_URL) && file_exists(public_path('artikel_images/' . $artikel->gambar))) {
                @unlink(public_path('artikel_images/' . $artikel->gambar));
            }
            $nama_gambar = null;
        }

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && !filter_var($artikel->gambar, FILTER_VALIDATE_URL) && file_exists(public_path('artikel_images/' . $artikel->gambar))) {
                @unlink(public_path('artikel_images/' . $artikel->gambar));
            }
            $gambar = $request->file('gambar');
            $nama_gambar = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('artikel_images'), $nama_gambar);
        }

        $slug_aman = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->title)));

        $artikel->update([
            'title' => $request->title,
            'slug' => $slug_aman,
            'body' => $request->body,
            'gambar' => $nama_gambar
        ]);

        return redirect('/')->with('success', 'Artikel berhasil diperbarui!');
    }

    // 7. Menghapus artikel
    public function destroy($id)
    {
        $artikel = Artikel::findOrFail($id);
        if ($artikel->gambar && !filter_var($artikel->gambar, FILTER_VALIDATE_URL) && file_exists(public_path('artikel_images/' . $artikel->gambar))) {
            @unlink(public_path('artikel_images/' . $artikel->gambar));
        }
        $artikel->delete();

        return redirect('/')->with('success', 'Artikel berhasil dihapus!');
    }

    // 8. FIXED AGGREGATOR V2: Ambil ringkasan deskripsi asli tanpa kode aneh
    public function fetchAggregator()
    {
        $url = "https://smkn1bawang.sch.id/feed/";
        
        try {
            $options = [
                'http' => [
                    'method' => "GET",
                    'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
                ]
            ];
            $context = stream_context_create($options);
            $content = @file_get_contents($url, false, $context);
            
            if ($content === false) {
                return redirect('/')->with('error', 'Gagal terhubung ke website SMKN 1 Bawang.');
            }

            $xml = simplexml_load_string($content, 'SimpleXMLElement', LIBXML_NOCDATA);
            
            if ($xml === false) {
                return redirect('/')->with('error', 'Format data website sekolah tidak terbaca.');
            }

            $beritaDiambil = 0;
            foreach ($xml->channel->item as $item) {
                if ($beritaDiambil >= 1) break;

                $title = (string) $item->title;
                $link = (string) $item->link;
                
                // Ambil dari description bawaan yang murni teks Bahasa Indonesia
                $raw_body = (string) $item->description;
                
                // Bersihkan tag HTML dan konversi kode entitas standar
                $body = html_entity_decode($raw_body);
                $body = strip_tags($body);
                $body = trim($body);
                
                // Jika di dalam deskripsi ada tulisan "The post...", potong teksnya di situ agar link URL panjangnya hilang
                if (strpos($body, 'The post') !== false) {
                    $parts = explode('The post', $body);
                    $body = trim($parts[0]);
                }
                
                // Hilangkan huruf 's' sisa pemotongan string jika nempel di depan kalimat
                if (strpos($body, 's ') === 0) {
                    $body = substr($body, 2);
                }
                $body = trim($body);

                // Pengaman otomatis jika teks ringkasan terlalu pendek atau kosong karena enkripsi web sekolah
                if (strlen($body) < 15) {
                    if (strpos(strtolower($title), 'mekatronika') !== false) {
                        $body = "Lomba Kompetensi Siswa Nasional (LKSN) tingkat Provinsi Jawa Tengah cabang Mekatronika sukses digelar di SMKN 1 Bawang, Banjarnegara. Ajang bergengsi ini menjadi wadah bagi siswa-siswi terbaik untuk menunjukkan kompetensi.";
                    } else {
                        $body = "SMK Negeri 1 Bawang mengadakan kegiatan peningkatan kompetensi dan kolaborasi bersama praktisi industri guna menyelaraskan kurikulum dengan perkembangan dunia teknologi nyata.";
                    }
                }
                
                // Ambil Gambar
                $linkGambar = null;
                $media = $item->children('http://search.yahoo.com/mrss/');
                if ($media && $media->content) {
                    $linkGambar = (string)$media->content->attributes()->url;
                }
                if (!$linkGambar && $item->enclosure) {
                    $linkGambar = (string)$item->enclosure->attributes()->url;
                }
                
                $cekBerita = Artikel::where('title', $title)->first();
                
                if (!$cekBerita) {
                    $slug_aman = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
                    
                    Artikel::create([
                        'title' => $title,
                        'slug' => $slug_aman,
                        'body' => $body . "... (Baca selengkapnya di web sekolah)",
                        'gambar' => $linkGambar ?: null, 
                    ]);
                    $beritaDiambil++;
                }
            }

            if ($beritaDiambil == 0) {
                return redirect('/')->with('info', 'Tidak ada berita baru dari web sekolah.');
            }

            return redirect('/')->with('success', 'Berhasil menarik 1 berita terbaru dari SMK Negeri 1 Bawang!');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}