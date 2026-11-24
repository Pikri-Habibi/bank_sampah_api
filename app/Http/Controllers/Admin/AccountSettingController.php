<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountSettingController extends Controller
{
    /**
     * Memastikan hanya Super Admin yang dapat mengakses.
     */
    private function authorizeSuperAdmin(Request $request): void
    {
        abort_unless(
            $request->user()?->isProtected(),
            403,
            'Akses ditolak. Halaman ini khusus Super Admin.'
        );
    }

    /**
     * Menampilkan halaman pengaturan akun.
     */
    public function show(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        return view('admin.pengaturan-akun', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Memperbarui email Super Admin.
     */
    public function updateEmail(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $user = $request->user();

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'current_password' => [
                'required',
                'string',
            ],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'email' => $validated['email'],
        ]);

        return back()->with('success', 'Email akun berhasil diperbarui!');
    }

    /**
     * Memperbarui password Super Admin.
     */
    public function updatePassword(Request $request)
    {
        $this->authorizeSuperAdmin($request);

        $user = $request->user();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Password akun berhasil diperbarui!');
    }
}
