<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Nasabah;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /**
     * Membuat atau memperbarui profil berdasarkan role pengguna.
     */
    private function createRoleProfile(
        User $user,
        string $role,
        string $name,
        string $phone
    ): void {
        if ($role === 'admin') {
            Admin::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $name,
                    'no_telepon' => $phone,
                ]
            );

            return;
        }

        if ($role === 'petugas') {
            Petugas::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => $name,
                    'no_telepon' => $phone,
                ]
            );

            return;
        }

        if ($role === 'nasabah') {
            // Jangan reset saldo ketika profil nasabah diedit.
            $nasabah = Nasabah::firstOrNew([
                'user_id' => $user->id,
            ]);

            $nasabah->nama_lengkap = $name;
            $nasabah->no_telepon = $phone;

            // Saldo awal hanya diberikan saat profil pertama kali dibuat.
            if (!$nasabah->exists) {
                $nasabah->saldo = 0;
            }

            $nasabah->save();
        }
    }

    /**
     * Menghapus seluruh profil role pengguna.
     */
    private function removeRoleProfiles(User $user): void
    {
        $user->admin()->delete();
        $user->petugas()->delete();
        $user->nasabah()->delete();
    }

    /**
     * Menampilkan daftar pengguna.
     */
    public function index()
    {
        $users = User::with([
            'admin',
            'petugas',
            'nasabah',
        ])
            ->where('is_deleted', false)
            ->get();

        return view('admin.kelola-pengguna', compact('users'));
    }

    /**
     * Menyimpan pengguna baru atau mengaktifkan kembali akun nonaktif.
     */
    public function store(Request $request)
    {
        // Normalisasi input.
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'no_telepon' => trim((string) $request->input('no_telepon')),
        ]);

        // Cari akun lama berdasarkan email.
        $existingUser = User::where('email', $request->email)->first();

        // Akun dapat diaktifkan kembali jika sudah disembunyikan
        // atau statusnya inactive.
        $canReactivate = $existingUser && (
            (bool) $existingUser->is_deleted ||
            strtolower((string) $existingUser->status) === 'inactive'
        );

        // Validasi nama dan email.
        $uniqueName = Rule::unique('users', 'name');
        $uniqueEmail = Rule::unique('users', 'email');

        // Abaikan akun lama saat memeriksa keunikan.
        if ($canReactivate) {
            $uniqueName->ignore($existingUser->id);
            $uniqueEmail->ignore($existingUser->id);
        }

        $validated = $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:100',
                $uniqueName,
                'regex:/\A[\p{L}\p{M}0-9\s.\'-]+\z/u',
            ],

            'no_telepon' => [
                'bail',
                'required',
                'string',
                'max:20',
                'regex:/\A[0-9]{8,20}\z/',
            ],

            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:254',
                'regex:/\A[A-Za-z0-9._+-]+@gmail\.com\z/i',
                $uniqueEmail,
            ],

            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:50',
            ],

            'role' => [
                'required',
                'in:admin,petugas,nasabah',
            ],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, angka, spasi, titik, apostrof, dan tanda hubung.',
            'name.unique' => 'Nama pengguna sudah digunakan.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka dengan panjang 8 sampai 20 digit.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan alamat @gmail.com dengan karakter yang valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 50 karakter.',
            'role.in' => 'Role pengguna tidak valid.',
        ]);

        // Pastikan role akun lama tidak berubah.
        if (
            $canReactivate &&
            strtolower((string) $existingUser->role) !==
            strtolower((string) $validated['role'])
        ) {
            throw ValidationException::withMessages([
                'role' => 'Email ini sudah memiliki akun dengan role sebelumnya. Pilih role yang sama untuk mengaktifkan kembali akun.',
            ]);
        }

        DB::transaction(function () use ($validated, $canReactivate, $existingUser) {

            if ($canReactivate) {
                // Ambil dan kunci akun lama.
                $user = User::whereKey($existingUser->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan akun masih nonaktif.
                if (
                    !(bool) $user->is_deleted &&
                    strtolower((string) $user->status) !== 'inactive'
                ) {
                    throw ValidationException::withMessages([
                        'email' => 'Email sudah terdaftar pada akun aktif.',
                    ]);
                }

                // Aktifkan kembali akun lama.
                $user->update([
                    'name' => $validated['name'],
                    'password' => Hash::make($validated['password']),
                    'status' => 'active',
                    'is_deleted' => false,
                ]);

            } else {
                // Buat akun baru jika email belum pernah digunakan.
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => $validated['role'],
                    'status' => 'active',
                    'is_deleted' => false,
                ]);
            }

            // Perbarui profil tanpa menghapus saldo lama.
            $this->createRoleProfile(
                $user,
                $user->role,
                $validated['name'],
                $validated['no_telepon']
            );
        });

        return redirect()
            ->back()
            ->with(
                'success',
                $canReactivate
                    ? 'Akun pengguna berhasil diaktifkan kembali!'
                    : 'Pengguna berhasil ditambahkan!'
            );
    }


    /**
     * Memperbarui data pengguna.
     */

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Admin biasa tidak boleh mengedit akun Superadmin.
        $actorRole = strtolower((string) $request->user()->role);
        $targetRole = strtolower((string) $user->role);

        if (
            $targetRole === 'superadmin' &&
            $actorRole !== 'superadmin'
        ) {
            abort(403, 'Admin biasa tidak dapat mengedit akun Superadmin.');
        }

        // Normalisasi input sebelum validasi.
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'no_telepon' => trim((string) $request->input('no_telepon')),
        ]);

        $rules = [
            'name' => [
                'bail',
                'required',
                'string',
                'max:100',
                'unique:users,name,' . $user->id,
                'regex:/\A[\p{L}\p{M}0-9\s.\'-]+\z/u',
            ],

            'no_telepon' => [
                'bail',
                'required',
                'string',
                'max:20',
                'regex:/\A[0-9]{8,20}\z/',
            ],
        ];

        // Role dan status tidak boleh diubah untuk Super Admin.
        if (!$user->isProtected()) {
            $rules['role'] = [
                'required',
                'in:admin,petugas,nasabah',
            ];

            $rules['status'] = [
                'required',
                'in:active,inactive',
            ];
        }

        $validated = $request->validate($rules, [
            'name.regex' => 'Nama hanya boleh berisi huruf, angka, spasi, titik, apostrof, dan tanda hubung.',
            'name.unique' => 'Nama pengguna sudah digunakan.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka dengan panjang 8 sampai 20 digit.',
            'role.in' => 'Role pengguna tidak valid.',
            'status.in' => 'Status pengguna tidak valid.',
        ]);

        $akanDinonaktifkan =
            !$user->isProtected() &&
            strtolower((string) $user->status) === 'active' &&
            $validated['status'] === 'inactive';

        DB::transaction(function () use ($validated, $user) {
            $currentRole = $user->role;

            if ($user->isProtected()) {
                // Super Admin hanya boleh mengubah nama.
                $user->update([
                    'name' => $validated['name'],
                ]);

                $targetRole = $currentRole;
            } else {
                $targetRole = $validated['role'];

                $user->update([
                    'name' => $validated['name'],
                    'role' => $targetRole,
                    'status' => $validated['status'],
                ]);

                // Hapus profil lama hanya jika role berubah.
                if ($currentRole !== $targetRole) {
                    $this->removeRoleProfiles($user);
                }
            }

            $this->createRoleProfile(
                $user,
                $targetRole,
                $validated['name'],
                $validated['no_telepon']
            );
        });

        // Cabut seluruh token Sanctum jika akun dinonaktifkan.
        if ($akanDinonaktifkan) {
            $user->tokens()->delete();
        }

        return redirect()
            ->back()
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * Menyembunyikan pengguna dari daftar tanpa menghapus data database.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Lindungi akun Super Admin.
        if ($user->isProtected()) {
            return redirect()
                ->back()
                ->withErrors([
                    'email' => 'Akun Super Admin tidak dapat dihapus.',
                ]);
        }

        // Cegah penghapusan berulang.
        if ($user->is_deleted) {
            return redirect()
                ->back()
                ->withErrors([
                    'email' => 'Pengguna sudah dihapus.',
                ]);
        }

        DB::transaction(function () use ($user) {
            $user->update([
                'is_deleted' => true,
                'status' => 'inactive',
            ]);

            // Cabut token Sanctum.
            $user->tokens()->delete();
        });

        return redirect()
            ->back()
            ->with('success', 'Pengguna berhasil dihapus dari daftar!');
    }
}
