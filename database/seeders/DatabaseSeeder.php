<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Facility;
use App\Models\Kost;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use App\Models\RoommatePost;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 0. Akun Administrator Sistem Kosthub
        User::factory()->create([
            'name' => 'Admin Kosthub',
            'email' => 'admin@kosthub.test',
            'role' => 'admin',
            'gender' => null,
        ]);

        // 1. Akun Pencari Kost (Putra) - Sudah Menempati Kamar (Penghuni)
        $pencariPutra = User::factory()->create([
            'name' => 'Ahmad (Penghuni Putra)',
            'email' => 'pencari.putra@kosthub.test',
            'role' => 'pencari',
            'gender' => 'putra',
        ]);

        // 1b. Akun Pencari Kost (Putra) - Aktif Mencari Kost (Belum Menempati)
        $pencariPutra2 = User::factory()->create([
            'name' => 'Budi Pratama (Pencari Putra)',
            'email' => 'pencari.putra2@kosthub.test',
            'role' => 'pencari',
            'gender' => 'putra',
            'current_room_id' => null,
        ]);

        // 2. Akun Pencari Kost (Putri)
        $pencariPutri = User::factory()->create([
            'name' => 'Fatimah (Pencari Putri)',
            'email' => 'pencari.putri@kosthub.test',
            'role' => 'pencari',
            'gender' => 'putri',
        ]);

        // 3. Akun Pemilik Kost
        $pemilik = User::factory()->create([
            'name' => 'Pak Haji Mansur (Pemilik Kost)',
            'email' => 'pemilik@kosthub.test',
            'role' => 'pemilik',
            'gender' => 'putra',
        ]);

        // 4. Master Data Fasilitas Kost (Slide 7 & 12)
        $fWifi = Facility::create(['nama' => 'WiFi Cepat', 'icon' => '📶']);
        $fKmDalam = Facility::create(['nama' => 'Kamar Mandi Dalam', 'icon' => '🚿']);
        $fAc = Facility::create(['nama' => 'AC Dingin', 'icon' => '❄️']);
        $fKasur = Facility::create(['nama' => 'Kasur & Lemari', 'icon' => '🛏️']);
        $fParkir = Facility::create(['nama' => 'Parkiran Luas & Aman', 'icon' => '🛵']);

        // 5. Data Sample Kost di sekitar Reuleut & Lhokseumawe (Unimal)
        $k1 = Kost::create([
            'user_id' => $pemilik->id,
            'nama_kost' => 'Kost Putra Garuda Reuleut',
            'tipe_kost' => 'putra',
            'alamat' => 'Jl. Kampus Unimal Reuleut, Muara Satu, Aceh Utara',
            'latitude' => 5.23120000,
            'longitude' => 97.06150000,
            'deskripsi' => 'Kost khusus mahasiswa putra dekat kampus Unimal Reuleut. Lingkungan tenang, aman dan asri.',
            'no_hp' => '6281234567890',
            'foto_ktp' => 'kyc/samples/ktp_pak_mansur.png',
            'foto_selfie_ktp' => 'kyc/samples/selfie_ktp_pak_mansur.png',
            'bukti_kepemilikan' => 'kyc/samples/surat_keuchik_reuleut.png',
            'catatan_verifikasi' => 'KTP dan Surat Keuchik Reuleut telah diverifikasi langsung oleh Admin Unimal.',
            'is_verified' => true,
        ]);
        $k1->facilities()->attach([$fWifi->id, $fKmDalam->id, $fKasur->id, $fParkir->id]);

        $r1 = Room::create([
            'kost_id' => $k1->id,
            'user_id' => $pencariPutra->id,
            'nomor_kamar' => 'Kamar A1',
            'harga_bulanan' => 500000,
            'status' => 'terisi',
            'deskripsi' => 'Kamar lantai 1 dekat musholla',
        ]);
        $pencariPutra->update(['current_room_id' => $r1->id]);

        $r2 = Room::create([
            'kost_id' => $k1->id,
            'nomor_kamar' => 'Kamar A2',
            'harga_bulanan' => 500000,
            'status' => 'tersedia',
            'deskripsi' => 'Kamar lantai 1 dengan ventilasi bagus',
        ]);

        $k2 = Kost::create([
            'user_id' => $pemilik->id,
            'nama_kost' => 'Kost Putri Mawar Asri',
            'tipe_kost' => 'putri',
            'alamat' => 'Gg. Bunga No. 12, Dekat Gerbang Utama Unimal, Reuleut',
            'latitude' => 5.22780000,
            'longitude' => 97.06420000,
            'deskripsi' => 'Kost putri syar\'i aman berpagar keliling. Bebas jam malam tertentu dan dekat tempat makan.',
            'no_hp' => '6281298765432',
            'foto_ktp' => 'kyc/samples/ktp_pak_mansur.png',
            'foto_selfie_ktp' => 'kyc/samples/selfie_ktp_pak_mansur.png',
            'bukti_kepemilikan' => 'kyc/samples/surat_keuchik_reuleut.png',
            'catatan_verifikasi' => 'KTP & bukti kepemilikan terverifikasi oleh Admin Unimal.',
            'is_verified' => true,
        ]);
        $k2->facilities()->attach([$fWifi->id, $fKmDalam->id, $fAc->id, $fKasur->id]);

        $r3 = Room::create([
            'kost_id' => $k2->id,
            'nomor_kamar' => 'Kamar Melati 01',
            'harga_bulanan' => 650000,
            'status' => 'tersedia',
            'deskripsi' => 'Dilengkapi AC dan springbed',
        ]);
        $r4 = Room::create([
            'kost_id' => $k2->id,
            'nomor_kamar' => 'Kamar Melati 02',
            'harga_bulanan' => 600000,
            'status' => 'terisi',
            'deskripsi' => 'Kamar mandi dalam dan lemari pakaian',
        ]);

        $k3 = Kost::create([
            'user_id' => $pemilik->id,
            'nama_kost' => 'Kost Putra Malikussaleh Smart',
            'tipe_kost' => 'putra',
            'alamat' => 'Jl. Medan - Banda Aceh, Blang Pulo, Muara Satu, Lhokseumawe',
            'latitude' => 5.22950000,
            'longitude' => 97.05890000,
            'deskripsi' => 'Kost strategis pinggir jalan utama, akses mudah ke warung kopi dan minimarket.',
            'no_hp' => '6281355558888',
            'foto_ktp' => 'kyc/samples/ktp_pak_mansur.png',
            'foto_selfie_ktp' => 'kyc/samples/selfie_ktp_pak_mansur.png',
            'bukti_kepemilikan' => 'kyc/samples/surat_keuchik_reuleut.png',
            'catatan_verifikasi' => 'KTP & bukti kepemilikan terverifikasi oleh Admin Unimal.',
            'is_verified' => true,
        ]);
        $k3->facilities()->attach([$fWifi->id, $fKasur->id, $fParkir->id]);

        Room::create([
            'kost_id' => $k3->id,
            'nomor_kamar' => 'Kamar B1',
            'harga_bulanan' => 450000,
            'status' => 'tersedia',
        ]);

        $k4 = Kost::create([
            'user_id' => $pemilik->id,
            'nama_kost' => 'Kost Putri Annisa Barakah',
            'tipe_kost' => 'putri',
            'alamat' => 'Komplek Masjid Jamik Reuleut, Aceh Utara',
            'latitude' => 5.22630000,
            'longitude' => 97.06710000,
            'deskripsi' => 'Sangat dekat dengan masjid dan area kampus. Suasana damai dan santun.',
            'no_hp' => '6282244447777',
            'foto_ktp' => 'kyc/samples/ktp_pak_mansur.png',
            'foto_selfie_ktp' => 'kyc/samples/selfie_ktp_pak_mansur.png',
            'bukti_kepemilikan' => 'kyc/samples/surat_keuchik_reuleut.png',
            'catatan_verifikasi' => 'KTP & bukti kepemilikan terverifikasi oleh Admin Unimal.',
            'is_verified' => true,
        ]);
        $k4->facilities()->attach([$fKmDalam->id, $fKasur->id, $fParkir->id]);

        Room::create([
            'kost_id' => $k4->id,
            'nomor_kamar' => 'Kamar Annisa 1',
            'harga_bulanan' => 550000,
            'status' => 'tersedia',
        ]);

        // 5b. Data Sample Kost Pending Verifikasi (Menjawab Catatan Dosen #3: Mekanisme Verifikasi KTP)
        $k5 = Kost::create([
            'user_id' => $pemilik->id,
            'nama_kost' => 'Kost Barakah Bukit Indah (Menunggu Verifikasi)',
            'tipe_kost' => 'putri',
            'alamat' => 'Jl. Bukit Indah Utama No. 8, Dekat Kampus Unimal Lhokseumawe',
            'latitude' => 5.22850000,
            'longitude' => 97.06200000,
            'deskripsi' => 'Pengajuan kost baru, sedang menunggu audit berkas KTP dan PBB oleh Admin Unimal.',
            'no_hp' => '6285211112222',
            'foto_ktp' => 'kyc/samples/ktp_pemilik_barakah.png',
            'foto_selfie_ktp' => 'kyc/samples/selfie_ktp_barakah.png',
            'bukti_kepemilikan' => 'kyc/samples/pbb_bukit_indah.png',
            'catatan_verifikasi' => 'Berkas KTP & PBB masuk. Menunggu konfirmasi telepon dari Admin Unimal.',
            'is_verified' => false,
        ]);
        $k5->facilities()->attach([$fWifi->id, $fKmDalam->id]);
        Room::create([
            'kost_id' => $k5->id,
            'nomor_kamar' => 'Kamar Barakah 1',
            'harga_bulanan' => 600000,
            'status' => 'tersedia',
        ]);

        // 6. Data Sample Tagihan (Billings) - Slide 9
        Billing::create([
            'room_id' => $r1->id,
            'user_id' => $pencariPutra->id,
            'jenis_tagihan' => 'sewa',
            'nominal' => 500000,
            'status' => 'lunas',
            'jatuh_tempo' => now()->startOfMonth(),
            'keterangan' => 'Sewa Bulan Berjalan',
        ]);

        Billing::create([
            'room_id' => $r1->id,
            'user_id' => $pencariPutra->id,
            'jenis_tagihan' => 'listrik',
            'nominal' => 75000,
            'status' => 'belum_lunas',
            'jatuh_tempo' => now()->addDays(5),
            'keterangan' => 'Tagihan Listrik Bulanan',
        ]);

        // 7. Data Sample Tiket Komplain (Maintenance Ticket) - Slide 9: "Bu, lampu putus!"
        MaintenanceTicket::create([
            'room_id' => $r1->id,
            'user_id' => $pencariPutra->id,
            'judul' => 'Lampu Kamar Mandi Putus',
            'deskripsi' => 'Bu, lampu kamar mandi putus sejak kemarin, tolong dibantu ganti ya.',
            'status' => 'menunggu',
        ]);

        MaintenanceTicket::create([
            'room_id' => $r4->id,
            'user_id' => $pencariPutri->id,
            'judul' => 'Kran Air Wastafel Bocor',
            'deskripsi' => 'Air menetes terus dari sambungan kran wastafel.',
            'status' => 'diproses',
        ]);

        // 8. Data Sample Roommate Finder (Slide 10 & 14)
        RoommatePost::create([
            'user_id' => $pencariPutra->id,
            'tipe_gender' => 'putra',
            'judul' => 'Cari Teman Sekamar Kost Reuleut (Dekat FT Unimal)',
            'kampus_jurusan' => 'Teknik Informatika Unimal - Semester 4',
            'budget_patungan' => 250000,
            'lokasi_diinginkan' => 'Jl. Kampus Unimal Reuleut',
            'kriteria' => 'Bisa diajak ngoding bareng, rapi, tidak merokok di dalam kamar, dan saling jaga kebersihan.',
            'no_wa' => '6281234567891',
            'status' => 'mencari',
        ]);

        RoommatePost::create([
            'user_id' => $pencariPutri->id,
            'tipe_gender' => 'putri',
            'judul' => 'Patungan Kamar Kost Putri Mawar (AC & KM Dalam)',
            'kampus_jurusan' => 'Kedokteran Unimal - Semester 2',
            'budget_patungan' => 325000,
            'lokasi_diinginkan' => 'Komplek Utama Unimal Reuleut',
            'kriteria' => 'Mahasiswi putri sopan, fokus belajar, tertib jam malam, dan ramah.',
            'no_wa' => '6281298765433',
            'status' => 'mencari',
        ]);
    }
}
