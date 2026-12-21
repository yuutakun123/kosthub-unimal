<?php

use App\Models\Kost;
use App\Models\Room;
use App\Models\User;

test('presentation mode renders 10 slides with real verified database metrics and login links without instant demo login', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);

    $verifiedKost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Presentasi Terverifikasi',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Kampus Reuleut No. 9',
        'latitude' => 5.2400,
        'longitude' => 97.0615,
        'is_verified' => true,
    ]);

    Room::create([
        'kost_id' => $verifiedKost->id,
        'nomor_kamar' => 'Kamar P-01',
        'harga_bulanan' => 550000,
        'status' => 'tersedia',
    ]);

    $unverifiedKost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Belum Audit Rahasia',
        'tipe_kost' => 'putri',
        'alamat' => 'Jl. Rahasia',
        'latitude' => 5.2312,
        'longitude' => 97.0615,
        'is_verified' => false,
    ]);

    Room::create([
        'kost_id' => $unverifiedKost->id,
        'nomor_kamar' => 'Kamar R-01',
        'harga_bulanan' => 600000,
        'status' => 'tersedia',
    ]);

    $response = $this->get(route('presentation'));

    $response->assertOk();
    $response->assertSee('data-slide="1"', false);
    $response->assertSee('data-slide="10"', false);
    $response->assertSee('Kost Presentasi Terverifikasi');
    $response->assertDontSee('Kost Belum Audit Rahasia');
    $response->assertSee('1.0 km ke Unimal');
    $response->assertSee(route('login'));
    $response->assertDontSee('demo-login');
    $response->assertSee(route('kost.katalog'));
});

test('instant demo login routes are disabled', function () {
    $this->get('/demo-login/admin')->assertNotFound();
    $this->assertGuest();

    $this->get('/demo-login/putra')->assertNotFound();
    $this->assertGuest();
});
