<?php

use App\Models\Facility;
use App\Models\Kost;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('pemilik can register a new kost with kyc documents, facilities and normalized coordinates', function () {
    Storage::fake('public');
    Storage::fake('local');

    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);

    $fac1 = Facility::create(['nama' => 'WiFi Cepat', 'icon' => '📶']);
    $fac2 = Facility::create(['nama' => 'AC', 'icon' => '❄️']);

    $foto = UploadedFile::fake()->image('kost_depan.jpg', 800, 600)->size(1500);
    $fotoKtp = UploadedFile::fake()->image('ktp_pemilik.jpg', 800, 500)->size(500);
    $fotoSelfieKtp = UploadedFile::fake()->image('selfie_ktp.jpg', 800, 800)->size(500);
    $buktiKepemilikan = UploadedFile::fake()->create('surat_keuchik.pdf', 500, 'application/pdf');

    $response = $this->actingAs($pemilik)->post(route('pemilik.kosts.store'), [
        'nama_kost' => 'Kost Syariah Al-Falah',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Unimal No. 10 Reuleut',
        'latitude' => '5,2345', // Input dengan koma khas Indonesia
        'longitude' => '97,0678',
        'no_hp' => '081299998888',
        'deskripsi' => 'Kost aman, nyaman, dan bersih dekat masjid.',
        'foto' => $foto,
        'foto_ktp' => $fotoKtp,
        'foto_selfie_ktp' => $fotoSelfieKtp,
        'bukti_kepemilikan' => $buktiKepemilikan,
        'facilities' => [$fac1->id, $fac2->id],
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status');

    $kost = Kost::where('nama_kost', 'Kost Syariah Al-Falah')->first();
    expect($kost)->not->toBeNull();
    expect($kost->user_id)->toBe($pemilik->id);
    expect($kost->tipe_kost)->toBe('putra');
    expect($kost->latitude)->toBe(5.2345);
    expect($kost->longitude)->toBe(97.0678);
    expect($kost->is_verified)->toBeFalse();
    expect($kost->facilities->pluck('id')->toArray())->toEqualCanonicalizing([$fac1->id, $fac2->id]);
    expect($kost->foto)->not->toBeNull();
    expect($kost->foto_ktp)->not->toBeNull();
    expect($kost->foto_selfie_ktp)->not->toBeNull();
    expect($kost->bukti_kepemilikan)->not->toBeNull();
    Storage::disk('public')->assertExists($kost->foto);
    Storage::disk('local')->assertExists($kost->foto_ktp);
    Storage::disk('local')->assertExists($kost->foto_selfie_ktp);
    Storage::disk('local')->assertExists($kost->bukti_kepemilikan);
});

test('pemilik can register kost with empty coordinates and gets defaults', function () {
    Storage::fake('local');
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);

    $response = $this->actingAs($pemilik)->post(route('pemilik.kosts.store'), [
        'nama_kost' => 'Kost Barakah Default Coords',
        'tipe_kost' => 'putri',
        'alamat' => 'Jl. Medan-Banda Aceh',
        'latitude' => '',
        'longitude' => '',
        'foto_ktp' => UploadedFile::fake()->image('ktp.jpg', 600, 400),
        'foto_selfie_ktp' => UploadedFile::fake()->image('selfie.jpg', 600, 600),
        'bukti_kepemilikan' => UploadedFile::fake()->image('pbb.jpg', 600, 400),
    ]);

    $response->assertRedirect();
    $response->assertSessionHas('status');

    $kost = Kost::where('nama_kost', 'Kost Barakah Default Coords')->first();
    expect($kost)->not->toBeNull();
    expect($kost->latitude)->toBe(5.2312);
    expect($kost->longitude)->toBe(97.0615);
    expect($kost->is_verified)->toBeFalse();
});

test('pemilik cannot register a kost without kyc documents', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);

    $response = $this->actingAs($pemilik)->post(route('pemilik.kosts.store'), [
        'nama_kost' => 'Kost Tanpa KTP',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Kampus Unimal',
    ]);

    $response->assertSessionHasErrors(['foto_ktp', 'foto_selfie_ktp', 'bukti_kepemilikan']);
    expect(Kost::where('nama_kost', 'Kost Tanpa KTP')->exists())->toBeFalse();
});

test('pencari cannot register a kost', function () {
    $pencari = User::factory()->create(['role' => 'pencari', 'gender' => 'putra']);

    $response = $this->actingAs($pencari)->post(route('pemilik.kosts.store'), [
        'nama_kost' => 'Kost Ilegal',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Asal',
    ]);

    $response->assertForbidden();
});
