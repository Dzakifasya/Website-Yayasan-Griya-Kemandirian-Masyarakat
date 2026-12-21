@extends('layouts.app')

@section('title', 'Ajukan Kerja Sama - Yayasan GKM')

@section('content')

<section class="partnership-page">

    <div class="partnership-hero">
        <div class="site-container">
            <span class="eyebrow">PENGAJUAN KEMITRAAN</span>

            <h1>Ajukan Kerja Sama</h1>

            <p>
                Sampaikan rencana kolaborasi Anda bersama Yayasan GKM.
                Tim kami dapat menghubungi Anda untuk membahas lebih lanjut.
            </p>
        </div>
    </div>

    <section class="partnership-form-section">
        <div class="site-container">

            <div class="partnership-form-heading">
                <span class="eyebrow">FORMULIR KEMITRAAN</span>
                <h2>Ceritakan rencana kerja sama Anda</h2>
                <p>
                    Lengkapi informasi berikut agar kami memahami
                    bentuk kolaborasi yang ingin Anda ajukan.
                </p>
            </div>

            <form id="partnershipForm" class="partnership-form">

                <div class="form-group">
                    <label for="nama">Nama lengkap / nama organisasi</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama Anda atau organisasi"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="whatsapp">Nomor WhatsApp aktif</label>
                    <input
                        type="tel"
                        id="whatsapp"
                        name="whatsapp"
                        placeholder="Contoh: 08xxxxxxxxxx"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis calon mitra</label>
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih jenis mitra</option>
                        <option value="Yayasan dan lembaga sosial">
                            Yayasan dan lembaga sosial
                        </option>
                        <option value="Komunitas masyarakat">
                            Komunitas masyarakat
                        </option>
                        <option value="Dunia usaha">
                            Dunia usaha
                        </option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bentuk">Bentuk kerja sama yang ditawarkan</label>
                    <textarea
                        id="bentuk"
                        name="bentuk"
                        rows="4"
                        placeholder="Ceritakan bentuk kerja sama yang ingin diajukan"
                        required
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="pesan">Informasi tambahan (opsional)</label>
                    <textarea
                        id="pesan"
                        name="pesan"
                        rows="3"
                        placeholder="Tambahkan informasi lain jika diperlukan"
                    ></textarea>
                </div>

                <button type="submit" class="button button--primary">
                    Kirim Pengajuan via WhatsApp
                </button>

            </form>

        </div>
    </section>

</section>

<script>
document.getElementById('partnershipForm').addEventListener('submit', function (event) {
    event.preventDefault();

    const nama = document.getElementById('nama').value.trim();
    const whatsapp = document.getElementById('whatsapp').value.trim();
    const jenis = document.getElementById('jenis').value;
    const bentuk = document.getElementById('bentuk').value.trim();
    const pesan = document.getElementById('pesan').value.trim();

    const isiPesan =
        'Halo Yayasan GKM, saya ingin mengajukan kerja sama.%0A%0A' +
        '*Nama / Organisasi:* ' + encodeURIComponent(nama) + '%0A' +
        '*Nomor WhatsApp:* ' + encodeURIComponent(whatsapp) + '%0A' +
        '*Jenis Mitra:* ' + encodeURIComponent(jenis) + '%0A' +
        '*Bentuk Kerja Sama:* ' + encodeURIComponent(bentuk) + '%0A' +
        '*Informasi Tambahan:* ' + encodeURIComponent(pesan || '-');

    window.open(
        'https://wa.me/6285780313834?text=' + isiPesan,
        '_blank'
    );
});
</script>

@endsection