<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InformationPageController extends Controller
{
    public function __invoke(string $page): View
    {
        $pages = [
            'tentang' => ['title' => 'Tentang Tagaroa', 'lead' => 'Tagaroa adalah pers mahasiswa yang merawat fakta, gagasan, dan cerita dari Nusa Utara.', 'sections' => [['Tagaroa', 'Kami menerbitkan karya jurnalistik yang relevan bagi kampus dan masyarakat, dengan mengutamakan ketelitian, keberagaman perspektif, dan kepentingan publik.'], ['Independensi redaksi', 'Keputusan editorial dibuat oleh redaksi. Iklan, kerja sama, dan kepentingan di luar redaksi tidak menentukan isi pemberitaan.']]],
            'redaksi' => ['title' => 'Redaksi', 'lead' => 'Informasi pengelolaan dan tanggung jawab editorial Tagaroa.', 'sections' => [['Pengelolaan', 'Tagaroa dikelola oleh tim pers mahasiswa Politeknik Negeri Nusa Utara. Susunan pengurus dan penanggung jawab dapat diperbarui setiap periode kepengurusan.'], ['Tanggung jawab isi', 'Setiap karya yang diterbitkan melalui Tagaroa berada dalam proses penyuntingan redaksi dan tunduk pada kebijakan editorial yang berlaku.']]],
            'kontak' => ['title' => 'Kontak', 'lead' => 'Hubungi redaksi untuk pertanyaan, kerja sama, atau informasi publik.', 'sections' => [['Kirim tulisan', 'Gunakan formulir Kirim Tulisan untuk mengajukan karya ke rubrik Suara. Naskah akan diperiksa oleh redaksi sebelum diproses lebih lanjut.'], ['Hak jawab dan koreksi', 'Untuk keberatan atas pemberitaan atau pembetulan fakta, gunakan halaman Hak Jawab dan Koreksi agar permintaan dapat ditangani secara tertib.']]],
            'pedoman-media-siber' => ['title' => 'Pedoman Media Siber', 'lead' => 'Pedoman ini menjadi acuan penerbitan dan interaksi pembaca di platform digital Tagaroa.', 'sections' => [['Verifikasi dan pembaruan', 'Redaksi berupaya memverifikasi informasi sebelum terbit. Jika ditemukan kekeliruan material, redaksi akan melakukan koreksi secara jelas pada artikel terkait.'], ['Konten pengguna', 'Kiriman pembaca, komentar, atau materi dari pihak ketiga dapat disunting, ditunda, atau tidak diterbitkan apabila melanggar hukum, privasi, atau standar editorial.']]],
            'kode-etik-jurnalistik' => ['title' => 'Kode Etik Jurnalistik', 'lead' => 'Tagaroa menjunjung akurasi, independensi, keberimbangan, dan penghormatan terhadap martabat manusia.', 'sections' => [['Prinsip kerja', 'Wartawan dan editor menghindari konflik kepentingan, memisahkan fakta dari opini, serta memberi ruang klarifikasi kepada pihak yang relevan.'], ['Perlindungan narasumber', 'Redaksi mempertimbangkan keselamatan, privasi, dan kerentanan narasumber, terutama anak dan penyintas kekerasan.']]],
            'hak-jawab-koreksi' => ['title' => 'Hak Jawab dan Koreksi', 'lead' => 'Tagaroa membuka ruang untuk koreksi fakta dan hak jawab atas karya jurnalistik yang telah diterbitkan.', 'sections' => [['Ajukan permintaan', 'Sertakan tautan artikel, bagian yang dipersoalkan, koreksi atau tanggapan yang diusulkan, serta identitas dan cara menghubungi Anda.'], ['Penanganan', 'Redaksi akan menelaah permintaan secara proporsional. Koreksi yang disetujui akan diperbarui pada artikel, sedangkan hak jawab dapat dimuat sesuai relevansi dan ruang yang tersedia.']]],
            'kebijakan-privasi' => ['title' => 'Kebijakan Privasi', 'lead' => 'Kami menghormati data pribadi pengunjung dan kontributor.', 'sections' => [['Data yang dikirimkan', 'Data pada formulir kirim tulisan digunakan untuk memproses naskah dan menghubungi pengirim. Data tersebut tidak ditampilkan pada artikel tanpa persetujuan yang sesuai.'], ['Keamanan', 'Akses terhadap data dibatasi untuk kebutuhan operasional redaksi. Kebijakan ini dapat diperbarui bila layanan atau kebutuhan pengelolaan data berubah.']]],
            'syarat-ketentuan' => ['title' => 'Syarat dan Ketentuan', 'lead' => 'Dengan menggunakan situs ini, pengunjung setuju memakai konten dan layanan secara bertanggung jawab.', 'sections' => [['Penggunaan konten', 'Konten Tagaroa dilindungi hak cipta. Pengutipan diperbolehkan secara wajar dengan mencantumkan sumber dan tautan ke artikel asal.'], ['Layanan redaksi', 'Redaksi dapat memperbarui, menunda, atau menghentikan layanan dan konten sesuai kebutuhan editorial serta ketentuan yang berlaku.']]],
            'disclaimer' => ['title' => 'Disclaimer', 'lead' => 'Informasi di Tagaroa diterbitkan untuk kepentingan jurnalistik dan informasi publik.', 'sections' => [['Ketelitian informasi', 'Redaksi berupaya menjaga ketepatan informasi, tetapi tidak menjamin setiap konten selalu lengkap atau sesuai dengan kebutuhan pembaca pada setiap waktu.'], ['Tautan eksternal', 'Situs dapat memuat tautan ke layanan lain. Isi dan praktik layanan tersebut berada di luar kendali Tagaroa.']]],
        ];

        abort_unless(isset($pages[$page]), 404);

        return view('information', ['page' => $pages[$page]]);
    }
}
