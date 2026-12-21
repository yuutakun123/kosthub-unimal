<?php

use App\Models\Billing;
use App\Models\Kost;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('unverified kost is hidden from public and pencari until admin verifies with kyc audit', function () {
    Storage::fake('local');

    $admin = User::factory()->create(['role' => 'admin', 'gender' => null]);
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);
    $pencariPutri = User::factory()->create(['role' => 'pencari', 'gender' => 'putri']);

    $ktpPath = UploadedFile::fake()->image('ktp_audit.png', 600, 400)->store('kyc/ktp', 'local');
    $selfiePath = UploadedFile::fake()->image('selfie_audit.png', 600, 600)->store('kyc/selfie', 'local');
    $pbbPath = UploadedFile::fake()->image('pbb_audit.png', 600, 400)->store('kyc/kepemilikan', 'local');

    $kost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Pending Audit',
        'tipe_kost' => 'putri',
        'alamat' => 'Jl. Bukit Indah Unimal',
        'latitude' => 5.2300,
        'longitude' => 97.0600,
        'foto_ktp' => $ktpPath,
        'foto_selfie_ktp' => $selfiePath,
        'bukti_kepemilikan' => $pbbPath,
        'is_verified' => false,
    ]);

    $room = Room::create([
        'kost_id' => $kost->id,
        'nomor_kamar' => 'Kamar Audit 1',
        'harga_bulanan' => 550000,
        'status' => 'tersedia',
    ]);

    // Hidden from home, katalog, and direct show for guest/pencari
    $this->get(route('home'))->assertDontSee('Kost Pending Audit');
    $this->get(route('kost.katalog'))->assertDontSee('Kost Pending Audit');
    $this->get(route('kost.show', $kost))->assertNotFound();
    $this->actingAs($pencariPutri)->get(route('kost.show', $kost))->assertNotFound();

    // Pencari cannot rent a room of an unverified kost
    $this->actingAs($pencariPutri)
        ->post(route('pencari.rooms.rent', $room))
        ->assertSessionHas('error');

    // Visible to owner and admin
    $this->actingAs($pemilik)->get(route('kost.show', $kost))->assertOk();
    $this->actingAs($admin)->get(route('kost.show', $kost))->assertOk();

    // Non-admin cannot access KYC document endpoint
    $this->actingAs($pencariPutri)
        ->get(route('admin.kost.kyc', [$kost, 'ktp']))
        ->assertForbidden();
    $this->actingAs($pemilik)
        ->get(route('admin.kost.kyc', [$kost, 'selfie']))
        ->assertForbidden();

    // Admin can preview KYC documents and approve the kost with an audit note
    $this->actingAs($admin)
        ->get(route('admin.kost.kyc', [$kost, 'ktp']))
        ->assertOk();
    $this->actingAs($admin)
        ->get(route('admin.kost.kyc', [$kost, 'selfie']))
        ->assertOk();
    $this->actingAs($admin)
        ->get(route('admin.kost.kyc', [$kost, 'kepemilikan']))
        ->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.kost.toggle', $kost), [
            'catatan_verifikasi' => 'KTP & PBB valid setelah telepon pemilik.',
        ])
        ->assertSessionHas('status');

    $kost->refresh();
    expect($kost->is_verified)->toBeTrue();
    expect($kost->catatan_verifikasi)->toBe('KTP & PBB valid setelah telepon pemilik.');

    // Now visible on katalog & detail page for matching gender
    $this->actingAs($pencariPutri)->get(route('kost.katalog'))->assertSee('Kost Pending Audit');
    $this->actingAs($pencariPutri)->get(route('kost.show', $kost))->assertOk();
});

test('syariah isolation blocks cross-gender kost detail and restricts reviews to matching pencari', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);
    $pencariPutra = User::factory()->create(['role' => 'pencari', 'gender' => 'putra']);
    $pencariPutri = User::factory()->create(['role' => 'pencari', 'gender' => 'putri']);

    $kostPutri = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Khusus Putri Syariah',
        'tipe_kost' => 'putri',
        'alamat' => 'Jl. Masjid Reuleut',
        'latitude' => 5.2300,
        'longitude' => 97.0600,
        'is_verified' => true,
    ]);

    // Cross-gender pencari is blocked from viewing & reviewing
    $this->actingAs($pencariPutra)->get(route('kost.show', $kostPutri))->assertForbidden();
    $this->actingAs($pencariPutra)->post(route('kost.review.store', $kostPutri), [
        'rating' => 5,
        'komentar' => 'Tidak boleh masuk',
    ])->assertForbidden();

    // Pemilik cannot submit a review
    $this->actingAs($pemilik)->post(route('kost.review.store', $kostPutri), [
        'rating' => 5,
        'komentar' => 'Review sendiri',
    ])->assertForbidden();

    // Matching pencari can view and submit a review
    $this->actingAs($pencariPutri)->get(route('kost.show', $kostPutri))->assertOk();
    $this->actingAs($pencariPutri)->post(route('kost.review.store', $kostPutri), [
        'rating' => 5,
        'komentar' => 'Kost sangat bersih dan aman.',
    ])->assertSessionHas('status');
});

test('penghuni can pay unassigned room billing and pemilik resetting room to tersedia clears occupancy', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik', 'gender' => 'putra']);
    $pencari = User::factory()->create(['role' => 'pencari', 'gender' => 'putra']);

    $kost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Reuleut Jaya',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Unimal',
        'latitude' => 5.23,
        'longitude' => 97.06,
        'is_verified' => true,
    ]);

    $room = Room::create([
        'kost_id' => $kost->id,
        'user_id' => $pencari->id,
        'nomor_kamar' => 'Kamar 01',
        'harga_bulanan' => 500000,
        'status' => 'terisi',
    ]);
    $pencari->update(['current_room_id' => $room->id]);

    $unassignedBilling = Billing::create([
        'room_id' => $room->id,
        'user_id' => null,
        'jenis_tagihan' => 'air',
        'nominal' => 30000,
        'status' => 'belum_lunas',
        'jatuh_tempo' => now()->addDays(5),
    ]);

    // Current room occupant can pay unassigned billing
    $this->actingAs($pencari)
        ->post(route('pencari.billings.pay', $unassignedBilling))
        ->assertSessionHas('status');

    $unassignedBilling->refresh();
    expect($unassignedBilling->status)->toBe('lunas');
    expect($unassignedBilling->user_id)->toBe($pencari->id);

    // Pemilik setting room status back to tersedia resets room & user occupancy
    $this->actingAs($pemilik)
        ->post(route('pemilik.rooms.status', $room), ['status' => 'tersedia'])
        ->assertSessionHas('status');

    expect($room->fresh()->status)->toBe('tersedia');
    expect($room->fresh()->user_id)->toBeNull();
    expect($pencari->fresh()->current_room_id)->toBeNull();
});
