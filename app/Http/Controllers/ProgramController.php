<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    private function daftarProgramAwal(): array
    {
        return [
            [
                'nama_program' => 'Santunan dan bantuan sosial',
                'slug' => 'santunan-dan-bantuan-sosial',
                'kategori' => 'Pelayanan Sosial',
                'deskripsi' => 'Pelayanan sosial bagi keluarga yatim dan dhuafa yang membutuhkan.',
                'gambar' => 'program-santunan-bantuan-sosial.webp',
            ],
            [
                'nama_program' => 'Bantuan kesehatan',
                'slug' => 'bantuan-kesehatan',
                'kategori' => 'Kesehatan',
                'deskripsi' => 'Mendukung pemenuhan kebutuhan dasar keluarga, termasuk kebutuhan kesehatan.',
                'gambar' => 'program-bantuan-kesehatan.webp',
            ],
            [
                'nama_program' => 'Pendidikan anak yatim',
                'slug' => 'pendidikan-anak-yatim',
                'kategori' => 'Pendidikan',
                'deskripsi' => 'Mendorong tumbuh kembang dan keberlanjutan pendidikan anak yatim.',
                'gambar' => 'program-pendidikan-anak-yatim.webp',
            ],
            [
                'nama_program' => 'Bantuan kebutuhan pokok',
                'slug' => 'bantuan-kebutuhan-pokok',
                'kategori' => 'Kebutuhan Dasar',
                'deskripsi' => 'Mendukung pemenuhan kebutuhan dasar keluarga, termasuk kebutuhan pangan.',
                'gambar' => 'program-bantuan-kebutuhan-pokok.webp',
            ],
            [
                'nama_program' => 'Pemberdayaan ekonomi keluarga',
                'slug' => 'pemberdayaan-ekonomi-keluarga',
                'kategori' => 'Pemberdayaan Ekonomi',
                'deskripsi' => 'Mengembangkan pemberdayaan ekonomi untuk meningkatkan kapasitas dan kemandirian keluarga.',
                'gambar' => 'program-pemberdayaan-ekonomi-keluarga.webp',
            ],
            [
                'nama_program' => 'Pendampingan keluarga yatim dan dhuafa',
                'slug' => 'pendampingan-keluarga',
                'kategori' => 'Pendampingan',
                'deskripsi' => 'Pendampingan keluarga dengan pendekatan humanis, bermartabat, dan sesuai kebutuhan.',
                'gambar' => 'program-pendampingan-keluarga.webp',
            ],
            [
                'nama_program' => 'Zakat, infak, dan sedekah',
                'slug' => 'zakat-infak-sedekah',
                'kategori' => 'ZIS',
                'deskripsi' => 'Penghimpunan serta penyaluran zakat, infak, dan sedekah sesuai ketentuan syariah, peraturan, dan kewenangan yayasan.',
                'gambar' => 'program-zakat-infak-sedekah.webp',
            ],
        ];
    }

    private function siapkanProgram(array $data, ?Program $record = null): object
    {
        return (object) [
            'nama_program' => $record?->nama_program ?: $data['nama_program'],
            'slug' => $data['slug'],
            'kategori' => $record?->kategori ?: $data['kategori'],
            'deskripsi' => $record?->deskripsi ?: $data['deskripsi'],
            'foto_url' => $record?->gambar
                ? asset('storage/' . $record->gambar)
                : asset('images/gkm/' . $data['gambar']),
        ];
    }

    public function index()
    {
        $published = Program::where('status', 'published')
            ->get()
            ->keyBy('slug');

        $programs = collect($this->daftarProgramAwal())
            ->map(function ($data) use ($published) {
                return $this->siapkanProgram(
                    $data,
                    $published->get($data['slug'])
                );
            });

        return view('program.index', compact('programs'));
    }

    public function show(string $slug)
    {
        $data = collect($this->daftarProgramAwal())
            ->firstWhere('slug', $slug);

        $record = Program::where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$data && !$record) {
            abort(404);
        }

        if (!$data) {
            $data = [
                'nama_program' => $record->nama_program,
                'slug' => $record->slug,
                'kategori' => $record->kategori,
                'deskripsi' => $record->deskripsi,
                'gambar' => null,
            ];
        }

        $program = $this->siapkanProgram($data, $record);

        return view('program.show', compact('program'));
    }
}
