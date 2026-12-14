<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;


class LabController extends Controller
{
    // Data statis laboratorium sesuai tampilan gambar
    private function getLabs()
    {
        return [
            [
                'id'        => 1,
                'nama'      => 'Laboratorium Teknik Informatika',
                'prodi'     => 'Teknik Informatika',
                'deskripsi' => 'Laboratorium untuk pemrograman, pengembangan aplikasi, praktikum web, dan pengembangan perangkat lunak.',
                'kapasitas' => '30 orang',
                'lokasi'    => 'Gedung A, Lantai 2',
                'banner'    => '#8ab4f8',
                'ikon'      => '💻',
                'fasilitas' => '30 Unit PC Core i7, Proyektor, AC, Papan Tulis Interaktif, Wi-Fi Kecepatan Tinggi'
            ],
            [
                'id'        => 2,
                'nama'      => 'Laboratorium Sistem Informasi',
                'prodi'     => 'Sistem Informasi',
                'deskripsi' => 'Laboratorium untuk basis data, analisis sistem, pengolahan data, dan perancangan sistem informasi.',
                'kapasitas' => '25 orang',
                'lokasi'    => 'Gedung A, Lantai 1',
                'banner'    => '#93e2b7',
                'ikon'      => '📊',
                'fasilitas' => '25 Unit PC, Server Lokal Database, Proyektor, AC, Smart TV'
            ],
            [
                'id'        => 3,
                'nama'      => 'Laboratorium Teknologi Rekayasa Komputer',
                'prodi'     => 'Teknologi Rekayasa Komputer',
                'deskripsi' => 'Laboratorium untuk jaringan komputer, sistem komputer, perangkat keras, mikrokontroler, dan IoT.',
                'kapasitas' => '20 orang',
                'lokasi'    => 'Gedung B, Lantai 2',
                'banner'    => '#b39ddb',
                'ikon'      => '🖥️',
                'fasilitas' => '20 Unit PC, Router & Switch Cisco, Kit Mikrokontroler & IoT, Oscilloscope'
            ],
            [
                'id'        => 4,
                'nama'      => 'Laboratorium Animasi & Multimedia',
                'prodi'     => 'Animasi',
                'deskripsi' => 'Laboratorium untuk desain grafis, animasi 2D dan 3D, editing video, serta produksi multimedia.',
                'kapasitas' => '25 orang',
                'lokasi'    => 'Gedung B, Lantai 1',
                'banner'    => '#f8b4b4',
                'ikon'      => '🎨',
                'fasilitas' => '25 Unit PC Grafis RTX, Pen Tablet Wacom, Studio Green Screen, Peralatan Audio'
            ],
        ];
    }


    public function dashboard()
    {
        $labs = $this->getLabs();
        return view('pages.dashboard', compact('labs'));
    }


    public function laboratorium()
    {
        $labs = $this->getLabs();
        return view('pages.laboratorium', compact('labs'));
    }


    public function detailLaboratorium($id)
    {
        $labs = collect($this->getLabs());
        $lab = $labs->firstWhere('id', (int) $id) ?? $labs->first();
        return view('pages.laboratorium-detail', compact('lab'));
    }


    public function reservasi(Request $request)
    {
        $labs = $this->getLabs();
        $selectedLab = $request->query('lab_id', 1);
        return view('pages.reservasi', compact('labs', 'selectedLab'));
    }


    public function storeReservasi(Request $request)
    {
        $request->validate([
            'lab_id'    => 'required',
            'tanggal'   => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keperluan' => 'required|string|max:255',
        ]);


        return redirect()->route('riwayat')->with('success', 'Pengajuan reservasi laboratorium berhasil dikirim dan sedang menunggu konfirmasi!');
    }


    public function riwayat()
    {
        $riwayat = [
            [
                'kode'      => 'RSV-2026001',
                'lab'       => 'Laboratorium Teknik Informatika',
                'tanggal'   => '23 November 2026',
                'waktu'     => '08:00 - 10:00 WIB',
                'keperluan' => 'Praktikum Pemrograman Web Lanjut',
                'status'    => 'Disetujui'
            ],
            [
                'kode'      => 'RSV-2026002',
                'lab'       => 'Laboratorium Sistem Informasi',
                'tanggal'   => '25 November 2026',
                'waktu'     => '13:00 - 15:00 WIB',
                'keperluan' => 'Rapat & Pengolahan Data Proyek Akhir',
                'status'    => 'Menunggu Konfirmasi'
            ],
            [
                'kode'      => 'RSV-2026003',
                'lab'       => 'Laboratorium Teknologi Rekayasa Komputer',
                'tanggal'   => '18 November 2026',
                'waktu'     => '10:00 - 12:00 WIB',
                'keperluan' => 'Simulasi Jaringan & IoT',
                'status'    => 'Selesai'
            ],
        ];


        return view('pages.riwayat', compact('riwayat'));
    }
}