<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Memaparkan borang profil pengguna.
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Mengemas kini maklumat profil pengguna.
     */
    public function update(Request $request)
    {
        // Sahkan input daripada pengguna
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
        ]);

        // Masukkan data yang disahkan ke dalam data pengguna semasa
        $request->user()->fill($validated);

        // Jika emel diubah, reset status pengesahan emel (jika sistem anda menggunakannya)
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Simpan perubahan ke dalam pangkalan data
        $request->user()->save();

        // Kembali ke halaman profil dengan mesej berjaya
        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    }
}
