<?php

namespace App\Livewire\Settings;

use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Profile extends Component
{
    public string $nama_admin = '';
    public string $jabatan = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $admin = Auth::guard('admin')->user();
        
        if ($admin) {
            $this->nama_admin = $admin->NAMA_ADMIN ?? '';
            $this->jabatan = $admin->JABATAN ?? '';
            $this->email = $admin->EMAIL ?? '';
        }
    }

    /**
     * Update the profile information for the currently authenticated admin.
     */
    public function updateProfileInformation(): void
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            Session::flash('error', 'User tidak ditemukan');
            return;
        }

        $validated = $this->validate([
            'nama_admin' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('admin', 'EMAIL')->ignore($admin->ID_ADMIN, 'ID_ADMIN'),
            ],
        ]);

        $admin->NAMA_ADMIN = $validated['nama_admin'];
        $admin->JABATAN = $validated['jabatan'];
        if (!empty($validated['email'])) {
            $admin->EMAIL = $validated['email'];
        }
        $admin->save();

        // Update session
        Session::put([
            'admin_nama' => $admin->NAMA_ADMIN,
            'admin_jabatan' => $admin->JABATAN,
        ]);

        Session::flash('status', 'Profil berhasil diperbarui');
        $this->dispatch('profile-updated', name: $admin->NAMA_ADMIN);
    }

    public function render()
    {
        return view('livewire.settings.profile');
    }
}
