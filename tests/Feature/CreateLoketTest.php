<?php
// tests/Feature/CreateLoketTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Loket;
use App\Models\UserLoketPelayanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use App\Http\Livewire\EditLoket;

class CreateLoketTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_a_new_loket_and_user()
    {
        // Arrange: Set up the necessary data
        $newNamaLoket = 'Test Loket';
        $newKodeLoket = 'TL001';
        $newIdPelayanan = 1;
        $newStatus = 1;

        // Act: Call the createLoket method
        Livewire::test(EditLoket::class)
            ->set('newNamaLoket', $newNamaLoket)
            ->set('newKodeLoket', $newKodeLoket)
            ->set('newIdPelayanan', $newIdPelayanan)
            ->set('newStatus', $newStatus)
            ->call('createLoket');

        // Assert: Check if the user and loket were created
        $this->assertDatabaseHas('users', [
            'name' => $newNamaLoket,
            'email' => strtolower(str_replace(' ', '', $newNamaLoket)) . '@gmail.com',
        ]);

        $this->assertDatabaseHas('lokets', [
            'kode_loket_pelayanan' => $newKodeLoket,
            'nama_loket' => $newNamaLoket,
            'id_pelayanan' => $newIdPelayanan,
            'status' => $newStatus,
        ]);

        $user = User::where('email', strtolower(str_replace(' ', '', $newNamaLoket)) . '@gmail.com')->first();
        $loket = Loket::where('nama_loket', $newNamaLoket)->first();

        $this->assertDatabaseHas('user_loket_pelayanans', [
            'id_user' => $user->id,
            'id_loket' => $loket->id_loket,
        ]);

        // Assert: Check if the session has the correct message
        $this->assertSessionHas('message', 'Layanan dan pengguna berhasil ditambahkan. Silakan login menggunakan email: ' . $user->email . ' dan password: user123');
    }
}