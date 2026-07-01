<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use AuthorizesRequests;
    /**
     * Halaman edit profil — hanya untuk user yang sedang login.
     * Authorization: user hanya boleh edit profil sendiri.
     */
    public function edit(): View
    {
        $user = Auth::user()->load('profile');

        return view('profile.edit', compact('user'));
    }

    /**
     * Simpan perubahan profil.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Authorization: pastikan user hanya bisa update profil miliknya sendiri
        $profile = $user->profile()->firstOrCreate(['user_id' => $user->id]);
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone'      => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'address'    => ['nullable', 'string', 'max:255'],
            'bio'        => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'email.required'   => 'Alamat email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email sudah digunakan akun lain.',
            'birth_date.date'  => 'Format tanggal lahir tidak valid.',
            'birth_date.before'=> 'Tanggal lahir harus sebelum hari ini.',
            'bio.max'          => 'Bio maksimal 500 karakter.',
        ]);

        // Update data user
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        // Update atau buat profil jika belum ada
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone'      => $validated['phone'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'address'    => $validated['address'] ?? null,
                'bio'        => $validated['bio'] ?? null,
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update password saja.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'      => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required'              => 'Password baru wajib diisi.',
            'password.min'                   => 'Password baru minimal 8 karakter.',
            'password.confirmed'             => 'Konfirmasi password tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success_password', 'Password berhasil diubah.');
    }
}
