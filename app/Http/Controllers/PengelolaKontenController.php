<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Program;
use App\Models\ProfilYayasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengelolaKontenController extends Controller
{
    // ==========================================
    // DAFTAR KONTEN
    // ==========================================

    public function index()
    {
        $berita = Berita::select('id', 'judul', 'status', 'created_at')->latest()->get();
        $galeri = Galeri::select('id', 'judul', 'status', 'created_at')->latest()->get();
        $program = Program::select('id', 'nama_program', 'status', 'urutan')->orderBy('urutan')->get();
        $profil = ProfilYayasan::select('id', 'nama_yayasan')->first();

        return view('pengelola.konten.index', compact(
            'berita',
            'galeri',
            'program',
            'profil'
        ));
    }

    // ==========================================
    // FORM TAMBAH KONTEN
    // ==========================================

    public function create()
    {
        return view('pengelola.konten.create');
    }

    // ==========================================
    // SIMPAN KONTEN BARU
    // ==========================================

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');

        // BERITA
        if ($jenis === 'berita') {
            $data = $request->validate([
                'judul' => 'required|string|max:255',
                'ringkasan' => 'nullable|string|max:255',
                'isi' => 'nullable|string',
                'tanggal_publikasi' => 'nullable|date',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);

            $data['slug'] = $this->buatSlug($data['judul'], Berita::class);

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')
                    ->store('konten/berita', 'public');
            }

            Berita::create($data);
        }

        // GALERI
        elseif ($jenis === 'galeri') {
            $data = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'tanggal_kegiatan' => 'nullable|date',
                'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);

            $data['gambar'] = $request->file('gambar')
                ->store('konten/galeri', 'public');

            Galeri::create($data);
        }

        // PROGRAM
        elseif ($jenis === 'program') {
            $data = $request->validate([
                'nama_program' => 'required|string|max:255',
                'kategori' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'urutan' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);

            $data['slug'] = $this->buatSlug(
                $data['nama_program'],
                Program::class
            );

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')
                    ->store('konten/program', 'public');
            }

            Program::create($data);
            Cache::forget('footer.programs.v2');
        }

        // PROFIL YAYASAN
        elseif ($jenis === 'profil') {
            $data = $request->validate([
                'nama_yayasan' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'sejarah' => 'nullable|string',
                'visi' => 'nullable|string',
                'misi' => 'nullable|string',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            ]);

            $profil = ProfilYayasan::firstOrNew();

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')
                    ->store('konten/profil', 'public');
            }

            $profil->fill($data);
            $profil->save();
        }

        else {
            return back()
                ->withInput()
                ->withErrors(['jenis' => 'Jenis konten tidak valid.']);
        }

        return redirect()
            ->route('pengelola.konten.index')
            ->with('success', 'Konten berhasil disimpan.');
    }

    // ==========================================
    // FORM EDIT KONTEN
    // ==========================================

    public function edit(string $jenis, int $id)
    {
        $model = $this->ambilModel($jenis);
        $konten = $model::findOrFail($id);

        return view('pengelola.konten.edit', compact(
            'jenis',
            'konten'
        ));
    }

    // ==========================================
    // UPDATE KONTEN
    // ==========================================

    public function update(Request $request, string $jenis, int $id)
    {
        $model = $this->ambilModel($jenis);
        $konten = $model::findOrFail($id);

        if ($jenis === 'berita') {
            $data = $request->validate([
                'judul' => 'required|string|max:255',
                'ringkasan' => 'nullable|string|max:255',
                'isi' => 'nullable|string',
                'tanggal_publikasi' => 'nullable|date',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);

            $data['slug'] = $this->buatSlug(
                $data['judul'],
                Berita::class,
                $id
            );
        }

        elseif ($jenis === 'galeri') {
            $data = $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'tanggal_kegiatan' => 'nullable|date',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);
        }

        elseif ($jenis === 'program') {
            $data = $request->validate([
                'nama_program' => 'required|string|max:255',
                'kategori' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'urutan' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
                'status' => 'required|in:draft,published',
            ]);

            $data['slug'] = $this->buatSlug(
                $data['nama_program'],
                Program::class,
                $id
            );
        }

        elseif ($jenis === 'profil') {
            $data = $request->validate([
                'nama_yayasan' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'sejarah' => 'nullable|string',
                'visi' => 'nullable|string',
                'misi' => 'nullable|string',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            ]);
        }

        else {
            abort(404);
        }

        $kolomGambar = $jenis === 'profil' ? 'foto' : 'gambar';

        if ($request->hasFile($kolomGambar)) {
            if ($konten->$kolomGambar) {
                Storage::disk('public')->delete($konten->$kolomGambar);
            }

            $folder = 'konten/' . $jenis;

            $data[$kolomGambar] = $request
                ->file($kolomGambar)
                ->store($folder, 'public');
        }

        $konten->update($data);

        if ($jenis === 'program') {
            Cache::forget('footer.programs.v2');
        }

        return redirect()
            ->route('pengelola.konten.index')
            ->with('success', 'Konten berhasil diperbarui.');
    }

    // ==========================================
    // HAPUS KONTEN
    // ==========================================

    public function destroy(string $jenis, int $id)
    {
        $model = $this->ambilModel($jenis);
        $konten = $model::findOrFail($id);

        $kolomGambar = $jenis === 'profil' ? 'foto' : 'gambar';
        $pathGambar = $konten->$kolomGambar;

        // Hapus record dari database terlebih dahulu.
        $berhasilDihapus = $konten->delete();

        if (!$berhasilDihapus) {
            return redirect()
                ->route('pengelola.konten.index')
                ->with('error', 'Konten gagal dihapus dari database.');
        }

        // Hapus file gambar setelah record berhasil dihapus.
        if ($pathGambar) {
            Storage::disk('public')->delete($pathGambar);
        }

        if ($jenis === 'program') {
            Cache::forget('footer.programs.v2');
        }

        return redirect()
            ->route('pengelola.konten.index')
            ->with('success', 'Konten berhasil dihapus.');
    }

    // ==========================================
    // HELPER
    // ==========================================

    private function ambilModel(string $jenis): string
    {
        return match ($jenis) {
            'berita' => Berita::class,
            'galeri' => Galeri::class,
            'program' => Program::class,
            'profil' => ProfilYayasan::class,
            default => abort(404),
        };
    }

    private function buatSlug(
        string $judul,
        string $model,
        ?int $kecualiId = null
    ): string {
        $slugDasar = Str::slug($judul);
        $slug = $slugDasar;
        $nomor = 1;

        while (
            $model::where('slug', $slug)
                ->when($kecualiId, fn ($query) =>
                    $query->where('id', '!=', $kecualiId)
                )
                ->exists()
        ) {
            $slug = $slugDasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }
}