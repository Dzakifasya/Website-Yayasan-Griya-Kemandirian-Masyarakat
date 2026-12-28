<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $berita = [
            [
                'judul' => 'Mengenal Program Bantuan Kesehatan GKM',
                'slug' => 'mengenal-program-bantuan-kesehatan-gkm',
                'ringkasan' => 'Program bantuan kesehatan Yayasan GKM untuk membantu masyarakat memperoleh akses layanan kesehatan.',
                'isi' => 'Yayasan Griya Kemandirian Masyarakat berkomitmen mendukung kesejahteraan masyarakat melalui program bantuan kesehatan.',
                'gambar' => 'berita/berita-kesehatan.webp',
                'tanggal_publikasi' => '2026-12-20',
                'status' => 'published',
            ],
            [
                'judul' => 'Dukungan Pendidikan bagi Anak Yatim',
                'slug' => 'dukungan-pendidikan-bagi-anak-yatim',
                'ringkasan' => 'Dukungan pendidikan sebagai upaya membuka kesempatan belajar yang lebih baik bagi anak yatim.',
                'isi' => 'Yayasan GKM berupaya mendukung pendidikan anak yatim melalui berbagai kegiatan sosial dan pemberdayaan.',
                'gambar' => 'berita/berita-pendidikan.webp',
                'tanggal_publikasi' => '2026-12-20',
                'status' => 'published',
            ],
            [
                'judul' => 'Pemberdayaan Ekonomi Keluarga',
                'slug' => 'pemberdayaan-ekonomi-keluarga',
                'ringkasan' => 'Program pemberdayaan untuk membantu meningkatkan kemandirian ekonomi keluarga.',
                'isi' => 'Yayasan GKM mendorong kemandirian ekonomi keluarga melalui kegiatan pemberdayaan masyarakat.',
                'gambar' => 'berita/berita-pemberdayaan.webp',
                'tanggal_publikasi' => '2026-12-20',
                'status' => 'published',
            ],
            [
                'judul' => 'Foto Bersama',
                'slug' => 'foto-bersama',
                'ringkasan' => 'Dokumentasi kebersamaan dalam kegiatan Yayasan GKM.',
                'isi' => 'Momen kebersamaan dalam kegiatan Yayasan Griya Kemandirian Masyarakat.',
                'gambar' => 'konten/berita/TvDTeqdw1hv82h5t4Pl2I9oaXaxs4DS0AMuUBSp1.jpg',
                'tanggal_publikasi' => '2026-12-28',
                'status' => 'published',
            ],
        ];

        foreach ($berita as $item) {
            Berita::firstOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}

