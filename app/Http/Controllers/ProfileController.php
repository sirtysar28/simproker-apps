<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'position'=> ['nullable', 'string', 'max:100'],
            'email'   => ['nullable', 'email', 'max:150'],
            'avatar'  => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'name.required'   => 'Nama wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'avatar.image'    => 'Foto profil harus berupa gambar (PNG/JPG/WEBP).',
            'avatar.mimes'    => 'Format foto harus PNG, JPG, atau WEBP.',
            'avatar.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        // Email opsional, tapi jika diisi harus unik (kecuali milik sendiri)
        if (!empty($data['email']) && $data['email'] !== $user->email) {
            $request->validate([
                'email' => ['unique:users,email'],
            ], [
                'email.unique' => 'Email sudah digunakan user lain.',
            ]);
        }

        // Upload foto profil
        if ($request->hasFile('avatar')) {
            $this->deleteAvatar($user);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;
        $user->position = $data['position'] ?? null;
        if (array_key_exists('email', $data)) {
            $user->email = $data['email'] ?: $user->email;
        }
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function removeAvatar(Request $request)
    {
        $user = $request->user();

        $this->deleteAvatar($user);
        $user->forceFill(['avatar' => null])->save();

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    private function deleteAvatar($user): void
    {
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
    }
}
