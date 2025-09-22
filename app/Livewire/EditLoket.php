<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LoketPelayanan as Loket;
use App\Models\Layanan;
use App\Models\User;
use App\Models\UserLoketPelayanan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EditLoket extends Component
{
    public $loket;
    public $kode_loket;
    public $id_loket;
    public $nama_loket;
    public $id_pelayanan;
    public $status;

    // Variabel khusus untuk form tambah
    public $newKodeLoket;
    public $newNamaLoket;
    public $newIdPelayanan;
    public $newStatus;

    public $modalOpen = false;

    public $isDeleteModalOpen = false;
    public $deletingId = null;

    public function openDeleteModal($id)
    {
        $this->deletingId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->deletingId = null;
    }

    public function createLoket()
    {
        // Generate email and password
        $email = strtolower(str_replace(' ', '', $this->newNamaLoket)) . '@gmail.com';
        $password = 'user123';

        // Create a new user using Jetstream
        $user = User::create([
            'name' => $this->newNamaLoket,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $user->assignRole('user');

        // Create a new Loket
        $layanan = new Loket();
        $layanan->kode_loket_pelayanan = $this->newKodeLoket;
        $layanan->nama_loket = $this->newNamaLoket;
        $layanan->id_pelayanan = $this->newIdPelayanan;
        $layanan->status = $this->newStatus;
        $layanan->save();

        // Assign the user to the new Loket
        $userLoket = new UserLoketPelayanan();
        $userLoket->id_user = $user->id;
        $userLoket->id_loket = $layanan->id_loket;
        $userLoket->save();

        // Reset form values
        $this->reset();

        session()->flash('message', 'Layanan dan pengguna berhasil ditambahkan. Silakan login menggunakan email: ' . $email . ' dan password: ' . $password);
    }

    public function editLoket($id_loket)
    {
        $this->loket = Loket::find($id_loket);
        $this->id_loket = $this->loket->id_loket;
        $this->kode_loket = $this->loket->kode_loket_pelayanan;
        $this->nama_loket = $this->loket->nama_loket;
        $this->id_pelayanan = $this->loket->id_pelayanan;
        $this->status = $this->loket->status;
        $this->modalOpen = true;   
    }

    public function updateLoket()
    {
        $this->validate([
            'kode_loket' => 'required',
            'nama_loket' => 'required',
            'id_pelayanan' => 'required',
            'status' => 'required',
        ]);

        if ($this->id_loket) {
            $layanan = Loket::find($this->id_loket);
            $layanan->update([
                'kode_loket' => $this->kode_loket,
                'nama_loket' => $this->nama_loket,
                'id_pelayanan' => $this->id_pelayanan,
                'status' => $this->status,
            ]);

            $this->modalOpen = false;
            session()->flash('message', 'Layanan berhasil diupdate.');
        }
    }

    // Tambahkan method untuk reset form tambah
    public function resetForm()
    {
        $this->newKodeLoket = '';
        $this->newNamaLoket = '';
        $this->newIdPelayanan = '';
        $this->newStatus = '';
    }

    public function deleteLoket()
    {
        $loket = Loket::find($this->deletingId);
        $userLoket = UserLoketPelayanan::where('id_loket', $this->deletingId)->first();
        $user = User::find($userLoket->id_user);

        $user->delete();
        $userLoket->delete();
        $loket->delete();
        session()->flash('message', 'Loket berhasil dihapus.');
    }

    public function render()
    {
        $loket = Loket::with('layanan')->get();
        $layanan = Layanan::all();
        return view('livewire.edit-loket', ['lokets' => $loket, 'layanans' => $layanan]);
    }
}
