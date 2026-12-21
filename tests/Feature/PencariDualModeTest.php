<?php

use App\Models\Billing;
use App\Models\Kost;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Models\RoommatePost;
use App\Models\User;
use Livewire\Livewire;

test('pencari starts in search mode, rents room, cannot checkout or delete account until billings are paid', function () {
    $pencari = User::factory()->create([
        'role' => 'pencari',
        'gender' => 'putra',
        'current_room_id' => null,
    ]);

    $pemilik = User::factory()->create(['role' => 'pemilik']);

    $kost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Barokah Syariah',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Unimal No. 1',
        'latitude' => 5.2312,
        'longitude' => 97.0654,
        'is_verified' => true,
    ]);

    $room = Room::create([
        'kost_id' => $kost->id,
        'nomor_kamar' => 'Kamar A-101',
        'harga_bulanan' => 600000,
        'status' => 'tersedia',
    ]);

    // 1. In search mode, dashboard displays search features
    $response = $this->actingAs($pencari)->get(route('pencari.dashboard'));
    $response->assertOk();
    $response->assertSee('Status: Pencari Kost Aktif');
    $response->assertSee('Robot Matching');
    $response->assertSee('Roommate Finder');

    // 2. Submit application to rent room (requires approval from pemilik)
    $rentResponse = $this->actingAs($pencari)->post(route('pencari.rooms.rent', $room));
    $rentResponse->assertRedirect(route('pencari.dashboard'));
    $rentResponse->assertSessionHas('status');

    $pencari->refresh();
    $room->refresh();

    // Not yet a penghuni until approved
    expect($pencari->isPenghuni())->toBeFalse();
    expect($pencari->current_room_id)->toBeNull();
    expect($room->status)->toBe('tersedia');

    $application = RoomApplication::where('user_id', $pencari->id)->where('room_id', $room->id)->first();
    expect($application)->not->toBeNull();
    expect($application->status)->toBe('menunggu');

    // Pencari dashboard shows pending notice
    $pendingDash = $this->actingAs($pencari)->get(route('pencari.dashboard'));
    $pendingDash->assertOk();
    $pendingDash->assertSee('Menunggu Verifikasi Pemilik');
    $pendingDash->assertSee('Batalkan');

    // Pemilik dashboard shows application
    $pemilikDash = $this->actingAs($pemilik)->get(route('pemilik.dashboard'));
    $pemilikDash->assertOk();
    $pemilikDash->assertSee('Permohonan Menempati Kamar');
    $pemilikDash->assertSee($pencari->name);
    $pemilikDash->assertSee('Kamar A-101');

    // Pemilik approves application
    $approveResponse = $this->actingAs($pemilik)->post(route('pemilik.applications.approve', $application));
    $approveResponse->assertSessionHas('status');

    $pencari->refresh();
    $room->refresh();
    $application->refresh();

    expect($application->status)->toBe('disetujui');
    expect($pencari->isPenghuni())->toBeTrue();
    expect($pencari->current_room_id)->toBe($room->id);
    expect($room->status)->toBe('terisi');
    expect($room->user_id)->toBe($pencari->id);

    // Initial billing was created with status belum_lunas
    $billing = Billing::where('room_id', $room->id)->where('user_id', $pencari->id)->first();
    expect($billing)->not->toBeNull();
    expect($billing->status)->toBe('belum_lunas');
    expect($pencari->hasUnpaidBillings())->toBeTrue();
    expect($pencari->unpaidBillingsCount())->toBe(1);

    // 3. In penghuni mode, dashboard switches to portal penghuni
    $residentResponse = $this->actingAs($pencari)->get(route('pencari.dashboard'));
    $residentResponse->assertOk();
    $residentResponse->assertSee('Status: Penghuni Aktif');
    $residentResponse->assertSee('Kamar A-101');
    $residentResponse->assertSee('Tiket Komplain Fasilitas');
    $residentResponse->assertSee('Tagihan Kamar Kamu');
    $residentResponse->assertSee('Keluar dari Kost (Check-Out)');
    $residentResponse->assertSee('1 tagihan belum lunas');

    // 4. Try checkout while billing is UNPAID -> MUST BE BLOCKED
    $blockedCheckout = $this->actingAs($pencari)->post(route('pencari.checkout'));
    $blockedCheckout->assertSessionHas('error');

    $pencari->refresh();
    expect($pencari->isPenghuni())->toBeTrue();
    expect($pencari->current_room_id)->toBe($room->id);

    // 5. Try delete account while billing is UNPAID -> MUST BE BLOCKED
    $this->actingAs($pencari);
    Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'password')
        ->call('deleteUser')
        ->assertHasErrors(['password']);

    expect($pencari->fresh())->not->toBeNull();

    // 6. Pay the billing
    $payResponse = $this->actingAs($pencari)->post(route('pencari.billings.pay', $billing));
    $payResponse->assertSessionHas('status');

    $billing->refresh();
    $pencari->refresh();
    expect($billing->status)->toBe('lunas');
    expect($pencari->hasUnpaidBillings())->toBeFalse();

    // 7. Try delete account while all bills paid but still occupying room -> MUST BE BLOCKED (must checkout first)
    Livewire::test('pages::settings.delete-user-modal')
        ->set('password', 'password')
        ->call('deleteUser')
        ->assertHasErrors(['password']);

    expect($pencari->fresh())->not->toBeNull();

    // 8. Checkout successfully now that all billings are paid
    $checkoutResponse = $this->actingAs($pencari)->post(route('pencari.checkout'));
    $checkoutResponse->assertRedirect(route('pencari.dashboard'));

    $pencari->refresh();
    $room->refresh();

    expect($pencari->isPenghuni())->toBeFalse();
    expect($pencari->current_room_id)->toBeNull();
    expect($room->status)->toBe('tersedia');
    expect($room->user_id)->toBeNull();

    // 9. Back to search mode
    $backResponse = $this->actingAs($pencari)->get(route('pencari.dashboard'));
    $backResponse->assertOk();
    $backResponse->assertSee('Status: Pencari Kost Aktif');

    // 10. A new tenant applies for the same room and gets approved -> old billings are automatically RESET
    $newPencari = User::factory()->create([
        'role' => 'pencari',
        'gender' => 'putra',
        'current_room_id' => null,
    ]);

    $this->actingAs($newPencari)->post(route('pencari.rooms.rent', $room));
    $app2 = RoomApplication::where('user_id', $newPencari->id)->first();
    $this->actingAs($pemilik)->post(route('pemilik.applications.approve', $app2));

    // Previous tenant's billings for this room were cleaned, only 1 new billing for new tenant exists
    $roomBillings = Billing::where('room_id', $room->id)->get();
    expect($roomBillings->count())->toBe(1);
    expect($roomBillings->first()->user_id)->toBe($newPencari->id);
    expect($roomBillings->first()->status)->toBe('belum_lunas');
});

test('penghuni only sees billings from their current room and not from other kosts', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik']);

    // Kost 1 (Kost Lama)
    $kost1 = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Lama Reuleut',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Lama No. 1',
        'latitude' => 5.23,
        'longitude' => 97.06,
        'is_verified' => true,
    ]);
    $room1 = Room::create([
        'kost_id' => $kost1->id,
        'nomor_kamar' => 'Kamar Lama A1',
        'harga_bulanan' => 500000,
        'status' => 'tersedia',
    ]);

    // Kost 2 (Kost Baru yang sedang dihuni)
    $kost2 = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Baru Malikussaleh',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Baru No. 2',
        'latitude' => 5.24,
        'longitude' => 97.07,
        'is_verified' => true,
    ]);
    $room2 = Room::create([
        'kost_id' => $kost2->id,
        'nomor_kamar' => 'Kamar Baru B1',
        'harga_bulanan' => 450000,
        'status' => 'terisi',
    ]);

    $pencari = User::factory()->create([
        'role' => 'pencari',
        'gender' => 'putra',
        'current_room_id' => $room2->id,
    ]);
    $room2->update(['user_id' => $pencari->id]);

    // Old billing from Kost 1
    Billing::create([
        'room_id' => $room1->id,
        'user_id' => $pencari->id,
        'jenis_tagihan' => 'sewa',
        'nominal' => 500000,
        'status' => 'lunas',
        'jatuh_tempo' => now()->subMonth(),
        'keterangan' => 'Tagihan Kost Lama',
    ]);

    // Current billing from Kost 2
    Billing::create([
        'room_id' => $room2->id,
        'user_id' => $pencari->id,
        'jenis_tagihan' => 'sewa',
        'nominal' => 450000,
        'status' => 'belum_lunas',
        'jatuh_tempo' => now()->addDays(5),
        'keterangan' => 'Tagihan Kost Baru',
    ]);

    // Dashboard response must ONLY show Kost 2's billing
    $response = $this->actingAs($pencari)->get(route('pencari.dashboard'));
    $response->assertOk();
    $response->assertSee('450.000');
    $response->assertDontSee('500.000');
    $response->assertDontSee('Tagihan Kost Lama');
});

test('pemilik can delete paid billings and clear all paid billings', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik']);

    $kost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Barokah',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Unimal',
        'latitude' => 5.23,
        'longitude' => 97.06,
        'is_verified' => true,
    ]);
    $room = Room::create([
        'kost_id' => $kost->id,
        'nomor_kamar' => 'Kamar 01',
        'harga_bulanan' => 400000,
        'status' => 'terisi',
    ]);

    $paidBill = Billing::create([
        'room_id' => $room->id,
        'jenis_tagihan' => 'sewa',
        'nominal' => 400000,
        'status' => 'lunas',
        'jatuh_tempo' => now()->subDays(10),
    ]);

    $unpaidBill = Billing::create([
        'room_id' => $room->id,
        'jenis_tagihan' => 'listrik',
        'nominal' => 50000,
        'status' => 'belum_lunas',
        'jatuh_tempo' => now()->addDays(5),
    ]);

    // 1. Pemilik cannot delete unpaid bill
    $failResponse = $this->actingAs($pemilik)->delete(route('pemilik.billings.destroy', $unpaidBill));
    $failResponse->assertSessionHas('error');
    expect($unpaidBill->fresh())->not->toBeNull();

    // 2. Pemilik can delete paid bill
    $deleteResponse = $this->actingAs($pemilik)->delete(route('pemilik.billings.destroy', $paidBill));
    $deleteResponse->assertSessionHas('status');
    expect($paidBill->fresh())->toBeNull();

    // 3. Create another paid bill and test bulk clear
    $paidBill2 = Billing::create([
        'room_id' => $room->id,
        'jenis_tagihan' => 'air',
        'nominal' => 30000,
        'status' => 'lunas',
        'jatuh_tempo' => now()->subDays(5),
    ]);

    $clearResponse = $this->actingAs($pemilik)->post(route('pemilik.billings.clear-paid'));
    $clearResponse->assertSessionHas('status');
    expect($paidBill2->fresh())->toBeNull();
    expect($unpaidBill->fresh())->not->toBeNull();
});

test('pencari can cancel application and pemilik can reject application', function () {
    $pemilik = User::factory()->create(['role' => 'pemilik']);
    $kost = Kost::create([
        'user_id' => $pemilik->id,
        'nama_kost' => 'Kost Syariah Reuleut',
        'tipe_kost' => 'putra',
        'alamat' => 'Jl. Merdeka',
        'latitude' => 5.23,
        'longitude' => 97.06,
        'is_verified' => true,
    ]);
    $room = Room::create([
        'kost_id' => $kost->id,
        'nomor_kamar' => 'Kamar B-02',
        'harga_bulanan' => 500000,
        'status' => 'tersedia',
    ]);

    $pencari1 = User::factory()->create(['role' => 'pencari', 'gender' => 'putra', 'current_room_id' => null]);
    $pencari2 = User::factory()->create(['role' => 'pencari', 'gender' => 'putra', 'current_room_id' => null]);

    // Pencari 1 applies and then cancels
    $this->actingAs($pencari1)->post(route('pencari.rooms.rent', $room));
    $app1 = RoomApplication::where('user_id', $pencari1->id)->first();
    expect($app1->status)->toBe('menunggu');

    $cancelResponse = $this->actingAs($pencari1)->post(route('pencari.applications.cancel', $app1));
    $cancelResponse->assertSessionHas('status');
    expect($app1->fresh()->status)->toBe('dibatalkan');

    // Pencari 2 applies and pemilik rejects
    $this->actingAs($pencari2)->post(route('pencari.rooms.rent', $room));
    $app2 = RoomApplication::where('user_id', $pencari2->id)->first();
    expect($app2->status)->toBe('menunggu');

    $rejectResponse = $this->actingAs($pemilik)->post(route('pemilik.applications.reject', $app2), [
        'catatan' => 'Kamar sudah di-booking offline',
    ]);
    $rejectResponse->assertSessionHas('status');
    expect($app2->fresh()->status)->toBe('ditolak');
    expect($app2->fresh()->catatan)->toBe('Kamar sudah di-booking offline');

    // Pencari 2 is still pencari, room is still tersedia
    expect($pencari2->fresh()->isPenghuni())->toBeFalse();
    expect($room->fresh()->status)->toBe('tersedia');
});

test('pencari can update and delete their own roommate post but not others', function () {
    $owner = User::factory()->create(['role' => 'pencari', 'gender' => 'putra']);
    $other = User::factory()->create(['role' => 'pencari', 'gender' => 'putra']);

    $post = RoommatePost::create([
        'user_id' => $owner->id,
        'tipe_gender' => 'putra',
        'judul' => 'Cari teman sekamar santai',
        'kampus_jurusan' => 'Teknik Informatika',
        'budget_patungan' => 300000,
        'lokasi_diinginkan' => 'Dekat Kampus Utama',
        'kriteria' => 'Bisa diajak piket bareng',
        'no_wa' => '628111111111',
    ]);

    // 1. Other user cannot update post (403)
    $failUpdate = $this->actingAs($other)->put(route('pencari.roommates.update', $post), [
        'judul' => 'Judul Dibajak',
        'kampus_jurusan' => 'Teknik',
        'budget_patungan' => 200000,
        'lokasi_diinginkan' => 'Jauh',
        'kriteria' => 'Bebas',
    ]);
    $failUpdate->assertForbidden();
    expect($post->fresh()->judul)->toBe('Cari teman sekamar santai');

    // 2. Owner can update post
    $successUpdate = $this->actingAs($owner)->put(route('pencari.roommates.update', $post), [
        'judul' => 'Cari teman sekamar santai & rajin',
        'kampus_jurusan' => 'Teknik Informatika Smstr 4',
        'budget_patungan' => 350000,
        'lokasi_diinginkan' => 'Sekitar Gerbang Utama',
        'kriteria' => 'Bisa diajak piket bareng dan tidur teratur',
        'no_wa' => '628222222222',
    ]);
    $successUpdate->assertSessionHas('status');
    $post->refresh();
    expect($post->judul)->toBe('Cari teman sekamar santai & rajin');
    expect((int) $post->budget_patungan)->toBe(350000);
    expect($post->no_wa)->toBe('628222222222');

    // 3. Other user cannot delete post (403)
    $failDelete = $this->actingAs($other)->delete(route('pencari.roommates.destroy', $post));
    $failDelete->assertForbidden();
    expect($post->fresh())->not->toBeNull();

    // 4. Owner can delete post
    $successDelete = $this->actingAs($owner)->delete(route('pencari.roommates.destroy', $post));
    $successDelete->assertSessionHas('status');
    expect($post->fresh())->toBeNull();
});
