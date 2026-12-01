<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\BugReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@qa.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD') ?: 'password'),
                'role' => 'admin',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'tester@qa.test'],
            [
                'name' => 'Dina Kusuma',
                'password' => Hash::make(env('SEED_STAFF_PASSWORD') ?: 'password'),
                'role' => 'staff',
            ]
        );

        $p1 = Project::create([
            'name' => 'SIMRS Medika Care v2',
            'client_name' => 'RS Harapan Sentosa',
            'description' => 'Sistem Informasi Manajemen Rumah Sakit mencakup pendaftaran pasien, rekam medis elektronik, farmasi, dan billing rawat inap.',
            'status' => 'active',
        ]);

        $p2 = Project::create([
            'name' => 'E-Commerce Grosir Nusantara',
            'client_name' => 'PT Niaga Mandiri Tbk',
            'description' => 'Platform transaksi B2B grosir sembako dengan manajemen stok gudang, keranjang pesanan massal, dan integrasi payment gateway.',
            'status' => 'active',
        ]);

        $p3 = Project::create([
            'name' => 'Portal Akademik & Siakad Kampus',
            'client_name' => 'Institut Teknologi Prima',
            'description' => 'Portal akademik mahasiswa dan dosen untuk pengisian KRS, presensi perkuliahan, penjadwalan ruang, dan cetak transkrip nilai.',
            'status' => 'completed',
        ]);

        $bugs = [
            [
                'bug_code' => 'BUG-001',
                'project_id' => $p2->id,
                'user_id' => $staff->id,
                'title' => 'Error 500 saat klik tombol "Bayar Sekarang" dua kali pada halaman Checkout',
                'description' => 'Klik ganda tombol konfirmasi pembayaran mengirim dua request bersamaan dan memicu SQLSTATE 23000 Duplicate Entry pada nomor invoice.',
                'steps_to_reproduce' => "1. Login sebagai buyer grosir.\n2. Tambahkan minimal 2 produk ke keranjang dan lanjut ke Checkout.\n3. Pilih metode Transfer Virtual Account.\n4. Klik tombol Bayar Sekarang dua kali secara cepat.",
                'severity' => 'high',
                'status' => 'open',
                'reported_at' => '2026-11-29',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-001) dengan status Open.', '2026-11-29 14:20:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-002',
                'project_id' => $p1->id,
                'user_id' => $staff->id,
                'title' => 'Kolom Total Biaya terpotong di tepi kanan saat ekspor PDF Billing Rawat Inap',
                'description' => 'Saat mencetak rekap billing rawat inap ukuran A4 portrait, kolom paling kanan melewati margin halaman sehingga 2 digit terakhir tidak tercetak.',
                'steps_to_reproduce' => "1. Buka menu Billing -> Rawat Inap.\n2. Pilih periode November 2026.\n3. Klik tombol Cetak Rekap PDF.\n4. Periksa kolom Total Biaya pada sisi kanan PDF.",
                'severity' => 'high',
                'status' => 'on_progress',
                'reported_at' => '2026-11-28',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-002) dengan status Open.', '2026-11-28 10:05:00'],
                    [$admin->id, 'Mengubah status dari Open ke On Progress', '2026-11-28 15:40:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-003',
                'project_id' => $p1->id,
                'user_id' => $staff->id,
                'title' => 'Validasi NIK 16 digit ditolak pada Form Pendaftaran Pasien Baru',
                'description' => 'Form pendaftaran pasien menolak input NIK valid 16 digit dengan pesan error batas maksimal 15 karakter.',
                'steps_to_reproduce' => "1. Masuk ke modul Pendaftaran -> Pasien Baru.\n2. Isi kolom NIK dengan 16 digit angka valid.\n3. Lengkapi nama pasien dan poli tujuan.\n4. Klik Simpan.",
                'severity' => 'high',
                'status' => 'fixed',
                'reported_at' => '2026-11-24',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-003) dengan status Open.', '2026-11-24 09:15:00'],
                    [$admin->id, 'Mengubah status dari Open ke On Progress', '2026-11-24 13:10:00'],
                    [$staff->id, 'Mengubah status dari On Progress ke Fixed', '2026-11-25 11:30:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-004',
                'project_id' => $p3->id,
                'user_id' => $staff->id,
                'title' => 'Sidebar menu mobile tertutup tombol sticky "Simpan KRS" pada layar 390px',
                'description' => 'Pada viewport mobile < 420px, slide-over drawer navigasi memiliki z-index lebih rendah dibanding tombol aksi sticky Simpan KRS.',
                'steps_to_reproduce' => "1. Buka halaman Pengisian KRS pada layar 390x844.\n2. Ketuk ikon menu hamburger di kiri atas.\n3. Tombol Simpan KRS muncul menimpa daftar menu.",
                'severity' => 'medium',
                'status' => 'fixed',
                'reported_at' => '2026-11-18',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-004) dengan status Open.', '2026-11-18 13:45:00'],
                    [$admin->id, 'Mengubah status dari Open ke On Progress', '2026-11-19 08:50:00'],
                    [$admin->id, 'Mengubah status dari On Progress ke Fixed', '2026-11-19 16:20:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-005',
                'project_id' => $p2->id,
                'user_id' => $admin->id,
                'title' => 'Filter kategori produk tidak mereset nomor halaman pagination ke halaman 1',
                'description' => 'Jika pengguna berada di halaman ke-4 katalog lalu mengganti filter kategori, parameter ?page=4 tetap terbawa sehingga hasil tampak kosong.',
                'steps_to_reproduce' => "1. Buka halaman Katalog Produk.\n2. Klik pagination halaman 4.\n3. Pilih filter kategori Bahan Kue.",
                'severity' => 'medium',
                'status' => 'on_progress',
                'reported_at' => '2026-11-27',
                'logs' => [
                    [$admin->id, 'Membuat laporan bug baru (BUG-005) dengan status Open.', '2026-11-27 11:12:00'],
                    [$staff->id, 'Mengubah status dari Open ke On Progress', '2026-11-28 09:25:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-006',
                'project_id' => $p1->id,
                'user_id' => $staff->id,
                'title' => 'Stok obat Farmasi tidak otomatis berkurang saat resep dibatalkan lalu diproses ulang',
                'description' => 'Saat petugas farmasi mengaktifkan kembali resep yang sempat dibatalkan, pencatatan mutasi keluar stok obat tidak mengurangi stok gudang utama.',
                'steps_to_reproduce' => "1. Buka Farmasi -> Antrean Resep.\n2. Ubah resep #RSP-104 menjadi Dibatalkan.\n3. Aktifkan kembali resep dan klik Serahkan Obat.\n4. Cek kartu stok obat terkait.",
                'severity' => 'high',
                'status' => 'open',
                'reported_at' => '2026-11-30',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-006) dengan status Open.', '2026-11-30 08:40:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-007',
                'project_id' => $p2->id,
                'user_id' => $staff->id,
                'title' => 'Diskon grosir tier 3 tidak terhitung jika kuantitas diubah manual lewat keyboard',
                'description' => 'Perhitungan subtotal otomatis hanya terpicu saat klik tombol +/- dan tidak terpicu saat user mengetik angka kuantitas langsung.',
                'steps_to_reproduce' => "1. Buka Keranjang Belanja.\n2. Ketik angka 50 langsung pada input Qty.\n3. Harga satuan tetap menggunakan harga normal.",
                'severity' => 'medium',
                'status' => 'open',
                'reported_at' => '2026-11-29',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-007) dengan status Open.', '2026-11-29 16:05:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-008',
                'project_id' => $p3->id,
                'user_id' => $admin->id,
                'title' => 'Format tanggal lahir pada cetak Transkrip Nilai masih menggunakan bahasa Inggris',
                'description' => 'Label bulan pada tanggal lahir mahasiswa tercetak dalam bahasa Inggris (December/August) alih-alih bahasa Indonesia.',
                'steps_to_reproduce' => "1. Login sebagai staf akademik.\n2. Buka data mahasiswa dengan bulan lahir Agustus/Desember.\n3. Klik Pratinjau Cetak Transkrip.",
                'severity' => 'low',
                'status' => 'fixed',
                'reported_at' => '2026-11-15',
                'logs' => [
                    [$admin->id, 'Membuat laporan bug baru (BUG-008) dengan status Open.', '2026-11-15 10:30:00'],
                    [$staff->id, 'Mengubah status dari Open ke Fixed', '2026-11-16 14:15:00'],
                ],
            ],
            [
                'bug_code' => 'BUG-009',
                'project_id' => $p1->id,
                'user_id' => $staff->id,
                'title' => 'Placeholder input pencarian pasien tidak konsisten pada modul IGD',
                'description' => 'Kotak pencarian pada halaman IGD masih bertuliskan "Search..." sementara seluruh modul lain berbahasa Indonesia.',
                'steps_to_reproduce' => "1. Buka modul Instalasi Gawat Darurat (IGD).\n2. Perhatikan placeholder kotak pencarian di kanan atas tabel.",
                'severity' => 'low',
                'status' => 'on_progress',
                'reported_at' => '2026-11-26',
                'logs' => [
                    [$staff->id, 'Membuat laporan bug baru (BUG-009) dengan status Open.', '2026-11-26 15:10:00'],
                    [$staff->id, 'Mengubah status dari Open ke On Progress', '2026-11-27 09:00:00'],
                ],
            ],
        ];

        foreach ($bugs as $data) {
            $logs = $data['logs'];
            unset($data['logs']);
            $bug = BugReport::create($data);
            foreach ($logs as [$uid, $note, $at]) {
                ActivityLog::create([
                    'bug_report_id' => $bug->id,
                    'user_id' => $uid,
                    'action_note' => $note,
                    'created_at' => $at,
                ]);
            }
        }
    }
}
