<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Petugas;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserApiController extends Controller
{

    /**
     * Menampilkan pengguna yang aktif saja.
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

        $data = $users->map(function ($user) {
            $profile = match ($user->role) {
                'admin' => $user->admin,
                'petugas' => $user->petugas,
                'nasabah' => $user->nasabah,
                default => null,
            };

            return [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'telepon' => $profile?->no_telepon ?? '-',
                'role' => $user->role,
                'status' => $user->status === 'active',
                'protected' => method_exists($user, 'isProtected')
                    ? $user->isProtected()
                    : false,
            ];
        });

        return response()->json($data);
    }

    /**
     * Menyimpan pengguna baru atau mengaktifkan kembali akun nonaktif.
     */
    public function store(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'no_telepon' => trim((string) $request->input('no_telepon')),
        ]);

        // Cari akun lama berdasarkan email.
        $existingUser = User::where('email', $request->email)->first();

        $canReactivate = $existingUser && (
            (bool) $existingUser->is_deleted ||
            strtolower((string) $existingUser->status) === 'inactive'
        );

        $uniqueName = Rule::unique('users', 'name');
        $uniqueEmail = Rule::unique('users', 'email');

        if ($canReactivate) {
            $uniqueName->ignore(
                $existingUser->getKey(),
                $existingUser->getKeyName()
            );

            $uniqueEmail->ignore(
                $existingUser->getKey(),
                $existingUser->getKeyName()
            );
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

        // Role akun lama tidak boleh berubah ketika reaktivasi.
        if (
            $canReactivate &&
            strtolower((string) $existingUser->role) !==
            strtolower((string) $validated['role'])
        ) {
            return response()->json([
                'message' => 'Email ini sudah memiliki akun dengan role sebelumnya. Pilih role yang sama untuk mengaktifkan kembali akun.',
            ], 422);
        }

        $user = DB::transaction(function () use (
            $validated,
            $canReactivate,
            $existingUser
        ) {
            if ($canReactivate) {
                $user = User::whereKey($existingUser->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    !(bool) $user->is_deleted &&
                    strtolower((string) $user->status) !== 'inactive'
                ) {
                    throw ValidationException::withMessages([
                        'email' => 'Email sudah terdaftar pada akun aktif.',
                    ]);
                }

                if (
                    strtolower((string) $user->role) !==
                    strtolower((string) $validated['role'])
                ) {
                    throw ValidationException::withMessages([
                        'role' => 'Role akun tidak sesuai dengan role sebelumnya.',
                    ]);
                }

                $user->update([
                    'name' => $validated['name'],
                    'password' => Hash::make($validated['password']),
                    'status' => 'active',
                    'is_deleted' => false,
                ]);
            } else {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => $validated['role'],
                    'status' => 'active',
                    'is_deleted' => false,
                ]);
            }

            $this->createRoleProfile(
                $user,
                $user->role,
                $validated['name'],
                $validated['no_telepon']
            );

            return $user;
        });

        return response()->json([
            'message' => $canReactivate
                ? 'Akun pengguna berhasil diaktifkan kembali!'
                : 'Pengguna berhasil ditambahkan!',
            'data' => [
                'id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status === 'active',
            ],
        ], $canReactivate ? 200 : 201);
    }

    /**
     * Update pengguna.
     */

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:admin,petugas,nasabah'],
            'status' => ['required', 'boolean'],
        ]);

        if (
            method_exists($user, 'isProtected') &&
            $user->isProtected() &&
            $validated['role'] !== 'admin'
        ) {
            return response()->json([
                'message' => 'Admin utama tidak dapat diubah rolenya.',
            ], 422);
        }

        $oldPhone = match ($user->role) {
            'admin' => $user->admin?->no_telepon ?? '-',
            'petugas' => $user->petugas?->no_telepon ?? '-',
            'nasabah' => $user->nasabah?->no_telepon ?? '-',
            default => '-',
        };

        $sebelumnyaAktif = strtolower($user->status) === 'active';
        $akanDinonaktifkan = !$validated['status'];

        DB::transaction(function () use ($validated, $user, $oldPhone) {
            $currentRole = $user->role;

            $user->update([
                'name' => $validated['name'],
                'role' => $validated['role'],
                'status' => $validated['status'] ? 'active' : 'inactive',
            ]);

            if ($currentRole !== $validated['role']) {
                $this->removeRoleProfiles($user);
            }

            $this->createRoleProfile(
                $user,
                $validated['role'],
                $validated['name'],
                $oldPhone
            );
        });

        // Cabut seluruh token jika akun berubah dari aktif menjadi nonaktif.
        if ($sebelumnyaAktif && $akanDinonaktifkan) {
            $user->tokens()->delete();
        }

        return response()->json([
            'message' => 'Data pengguna berhasil diperbarui.',
        ]);
    }

    /**
     * Menonaktifkan pengguna (hapus sementara).
     */

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Lindungi akun superadmin
        if ($user->isProtected()) {
            return response()->json([
                'message' => 'Akun superadmin tidak dapat dihapus.',
            ], 422);
        }

        // Cegah penghapusan berulang
        if ($user->is_deleted) {
            return response()->json([
                'message' => 'Pengguna sudah dihapus.',
            ], 422);
        }

        DB::transaction(function () use ($user) {
            $user->update([
                'status' => 'inactive',
                'is_deleted' => true,
            ]);

            // Cabut token API agar akun tidak bisa menggunakan token lama
            $user->tokens()->delete();
        });

        return response()->json([
            'message' => 'Pengguna berhasil dihapus.',
        ]);
    }

    /**
     * Membuat atau memperbarui profil sesuai role.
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
            $nasabah = Nasabah::firstOrNew([
                'user_id' => $user->id,
            ]);

            $nasabah->nama_lengkap = $name;
            $nasabah->no_telepon = $phone;

            // Saldo hanya diinisialisasi untuk profil yang benar-benar baru.
            if (!$nasabah->exists) {
                $nasabah->saldo = 0;
            }

            $nasabah->save();
        }
    }


    /**
     * Hapus profile role lama.
     */
    private function removeRoleProfiles(User $user): void
    {
        $user->admin()->delete();
        $user->petugas()->delete();
        $user->nasabah()->delete();
    }

    /**
     * Ambil nomor telepon profile lama.
     */
    private function getPhoneNumber(User $user): string
    {
        return match ($user->role) {
            'admin' => $user->admin?->no_telepon ?? '-',
            'petugas' => $user->petugas?->no_telepon ?? '-',
            'nasabah' => $user->nasabah?->no_telepon ?? '-',
            default => '-',
        };
    }

    // ============================================================
    // DATA NASABAH UNTUK PETUGAS
    // ============================================================

    public function nasabah(Request $request)
    {
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $paginator = Nasabah::query()
            ->when($validated['keyword'] ?? null, function ($query, $keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('no_telepon', 'like', "%{$keyword}%")
                        ->orWhereHas('user', function ($query) use ($keyword) {
                            $query->where('email', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id_pengguna_nasabah')
            ->paginate(
                $validated['per_page'] ?? 20,
                ['*'],
                'page',
                $validated['page'] ?? 1
            );

        return response()->json([
            'data' => $paginator->getCollection()->map(function ($item) {
                return [
                    'id_nasabah' => $item->id_pengguna_nasabah,
                    'nama' => $item->nama_lengkap,
                    'no_telepon' => $item->no_telepon,
                    'saldo' => (float) $item->saldo,
                ];
            }),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'has_more_pages' => $paginator->hasMorePages(),
            ],
        ]);
    }

    /**
     * Menampilkan detail nasabah beserta riwayat transaksinya untuk petugas.
     */
    public function detailNasabah(Request $request, string $id)
    {
        $validated = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $nasabah = Nasabah::with('user')->find($id);

        if (! $nasabah) {
            return response()->json([
                'message' => 'Data nasabah tidak ditemukan.',
            ], 404);
        }

        $perPage = $validated['per_page'] ?? 20;
        $page = $validated['page'] ?? 1;

        $setoran = Setoran::with('detailSetoran.jenisSampah')
            ->where('id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->orderByDesc('tgl_setoran')
            ->orderByDesc('id_setoran')
            ->paginate($perPage, ['*'], 'page', $page);

        $penarikan = Penarikan::where(
            'id_pengguna_nasabah',
            $nasabah->id_pengguna_nasabah
        )
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_penarikan')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => [
                'id_nasabah' => $nasabah->id_pengguna_nasabah,
                'nama' => $nasabah->nama_lengkap,
                'email' => $nasabah->user?->email,
                'no_telepon' => $nasabah->no_telepon,
                'saldo' => (float) $nasabah->saldo,
                'setoran' => $setoran->getCollection()->map(function ($item) {
                    return [
                        'id_setoran' => $item->id_setoran,
                        'id_pengguna_nasabah' => $item->id_pengguna_nasabah,
                        'id_pengguna_petugas' => $item->id_pengguna_petugas,
                        'tgl_setoran' => $item->tgl_setoran,
                        'status' => $item->status,
                        'detail' => $item->detailSetoran->map(fn ($detail) => [
                            'id_jenis_sampah' => $detail->id_jenis_sampah,
                            'nama_sampah' => $detail->jenisSampah?->nama_sampah ?? '-',
                            'total_berat' => (float) $detail->total_berat,
                            'harga_per_gram' => (float) $detail->harga_per_gram,
                            'total_nilai' => (float) $detail->total_berat
                                * 1000
                                * (float) $detail->harga_per_gram,
                        ])->values(),
                    ];
                })->values(),
                'penarikan' => $penarikan->getCollection()->map(fn ($item) => [
                    'id_penarikan' => $item->id_penarikan,
                    'nominal' => (float) $item->nominal,
                    'tgl_pengajuan' => $item->tgl_pengajuan?->format('Y-m-d'),
                    'status' => $item->status,
                    'tanggal_verifikasi' => $item->tanggal_verifikasi?->toDateTimeString(),
                ])->values(),
            ],
            'meta' => [
                'setoran' => $this->paginationMeta($setoran),
                'penarikan' => $this->paginationMeta($penarikan),
            ],
        ]);
    }

    // ============================================================
    // PROFIL NASABAH
    // ============================================================
    public function profilNasabah($id)
    {
        $nasabah = Nasabah::with('user')
            ->where('id_pengguna_nasabah', $id)
            ->first();

        if (! $nasabah) {
            return response()->json([
                'message' => 'Data profil nasabah tidak ditemukan.',
            ], 404);
        }

        // Menghitung statistik setoran nasabah.
        $statistik = DB::table('setoran as s')
            ->leftJoin(
                'detail_setoran as d',
                's.id_setoran',
                '=',
                'd.id_setoran'
            )
            ->where('s.id_pengguna_nasabah', $id)
            ->whereIn('s.status', ['selesai', 'approved'])
            ->selectRaw('COUNT(DISTINCT s.id_setoran) as total_setoran')
            ->selectRaw('COALESCE(SUM(d.total_berat), 0) * 1000 as total_sampah')
            ->selectRaw(
                'COALESCE(SUM(d.total_berat * 1000 * d.harga_per_gram), 0) as pendapatan'
            )
            ->first();

        return response()->json([
            'data' => [
                'id_nasabah' => $nasabah->id_pengguna_nasabah,
                'id_user' => $nasabah->user_id,
                'nama_lengkap' => $nasabah->nama_lengkap,
                'email' => $nasabah->user?->email ?? '-',
                'has_password' => !empty($nasabah->user?->password),
                'no_telepon' => $nasabah->no_telepon ?? '-',
                'saldo' => (float) $nasabah->saldo,
                'status' => $nasabah->user?->status ?? 'active',
                'foto_profil' => $nasabah->foto_profil,
                'foto_profil_url' => $nasabah->foto_profil
                    ? asset('storage/'.$nasabah->foto_profil)
                    : null,

                // Data ringkasan aktivitas
                'total_setoran' => (int) $statistik->total_setoran,
                'total_sampah' => (float) $statistik->total_sampah,
                'pendapatan' => (float) $statistik->pendapatan,
            ],
        ]);
    }

    // ============================================================
    // UPDATE PROFIL NASABAH
    // ============================================================
    public function updateProfilNasabah(Request $request, $id)
    {
        $nasabah = Nasabah::with('user')
            ->where('id_pengguna_nasabah', $id)
            ->first();

        if (! $nasabah || ! $nasabah->user) {
            return response()->json([
                'message' => 'Data nasabah tidak ditemukan.',
            ], 404);
        }

        $namaLengkap = $request->input('nama_lengkap');
        $request->merge([
            'nama_lengkap' => is_string($namaLengkap) ? trim($namaLengkap) : $namaLengkap,
        ]);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($nasabah->user_id),
            ],
            'no_telepon' => ['required', 'string', 'max:20'],
        ]);

        $updated = DB::transaction(function () use ($nasabah, $validated): bool {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($nasabah->user_id);
            $lockedNasabah = $user->nasabah()
                ->lockForUpdate()
                ->firstOrFail();
            $nameChanged = $validated['nama_lengkap'] !== $lockedNasabah->nama_lengkap;

            if ($nameChanged && ! $user->canChangeName()) {
                return false;
            }

            $lockedNasabah->update([
                'nama_lengkap' => $validated['nama_lengkap'],
                'no_telepon' => $validated['no_telepon'],
            ]);

            $user->name = $validated['nama_lengkap'];
            $user->email = $validated['email'];

            if ($nameChanged) {
                $user->name_changed_at = now();
            }

            $user->save();

            return true;
        });

        if (! $updated) {
            $cooldownMessage = 'Nama hanya dapat diubah kembali setelah jeda '
                .User::NAME_CHANGE_COOLDOWN_DAYS.' hari.';

            return response()->json([
                'message' => $cooldownMessage,
                'errors' => [
                    'nama_lengkap' => [
                        $cooldownMessage,
                    ],
                ],
            ], 422);
        }

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
        ]);
    }

    // ============================================================
    // HAPUS FOTO PROFIL NASABAH
    // ============================================================

    public function hapusFotoProfilNasabah($id)
    {
        $nasabah = Nasabah::where('id_pengguna_nasabah', $id)->first();

        if (! $nasabah) {
            return response()->json([
                'message' => 'Data nasabah tidak ditemukan.',
            ], 404);
        }

        if (! $nasabah->foto_profil) {
            return response()->json([
                'message' => 'Foto profil belum tersedia.',
            ], 404);
        }

        $fotoLama = $nasabah->foto_profil;

        // Hapus file foto dari storage.
        Storage::disk('public')->delete($fotoLama);

        // Kosongkan kolom foto_profil di database.
        $nasabah->update([
            'foto_profil' => null,
        ]);

        return response()->json([
            'message' => 'Foto profil berhasil dihapus.',
        ]);
    }

    // ============================================================
    // UBAH PASSWORD NASABAH
    // ============================================================

    public function ubahPasswordNasabah(Request $request, $id)
    {
        // Ambil pengguna yang sedang login.
        $authUser = $request->user();

        // Pastikan pengguna adalah nasabah dan hanya mengubah akunnya sendiri.
        $nasabah = Nasabah::with('user')
            ->where('id_pengguna_nasabah', $id)
            ->where('id_pengguna_nasabah', $authUser->nasabah?->id_pengguna_nasabah)
            ->first();

        if (!$nasabah || !$nasabah->user) {
            return response()->json([
                'message' => 'Data nasabah tidak ditemukan atau akses ditolak.',
            ], 404);
        }

        $user = $nasabah->user;

        // Periksa apakah akun sudah memiliki password.
        $sudahPunyaPassword = !empty($user->password);

        // Validasi password baru.
        $validated = $request->validate([
            'password_lama' => [
                $sudahPunyaPassword ? 'required' : 'nullable',
                'string',
            ],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'max:50',
            ],
            'konfirmasi_password' => [
                'required',
                'same:password_baru',
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password minimal 8 karakter.',
            'password_baru.max' => 'Password maksimal 50 karakter.',
            'konfirmasi_password.same' => 'Konfirmasi password tidak cocok.',
        ]);

        // Jika sudah punya password, verifikasi password lama.
        if ($sudahPunyaPassword) {
            if (!Hash::check(
                $validated['password_lama'],
                $user->password
            )) {
                return response()->json([
                    'message' => 'Password lama tidak sesuai.',
                ], 422);
            }
        }

        // Simpan password baru.
        $user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        return response()->json([
            'success' => true,
            'message' => $sudahPunyaPassword
                ? 'Password berhasil diubah.'
                : 'Password berhasil dibuat.',
        ]);
    }

    // ============================================================
    // UPLOAD FOTO PROFIL NASABAH
    // ============================================================
    public function uploadFotoProfilNasabah(Request $request, $id)
    {
        $nasabah = Nasabah::where('id_pengguna_nasabah', $id)->first();

        if (! $nasabah) {
            return response()->json([
                'message' => 'Data nasabah tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'foto_profil' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $fotoLama = $nasabah->foto_profil;

        $path = $validated['foto_profil']
            ->store('foto-profil-nasabah', 'public');

        $nasabah->update([
            'foto_profil' => $path,
        ]);

        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui.',
            'data' => [
                'foto_profil' => $path,
                'foto_profil_url' => asset('storage/'.$path),
            ],
        ]);
    }

    /**
     * @return array<string, int|bool>
     */

    // ============================================================
    // UPDATE EMAIL SUPER ADMIN
    // ============================================================

    public function updateSuperadminEmail(Request $request)
    {
        $user = $request->user();

        // Pastikan akun yang sedang login adalah Super Admin.
        if (!$user || !$user->isProtected()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya diperbolehkan untuk Super Admin.',
            ], 403);
        }

        // Normalisasi email.
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:254',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => [
                'required',
                'string',
            ],
        ], [
            'email.required' => 'Email baru wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 254 karakter.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'current_password.required' => 'Password saat ini wajib diisi.',
        ]);

        // Verifikasi password saat ini.
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        // Simpan email baru.
        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Email Super Admin berhasil diperbarui.',
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
            ],
        ]);
    }

    // ============================================================
    // UPDATE PASSWORD SUPER ADMIN
    // ============================================================

    public function updateSuperadminPassword(Request $request)
    {
        $user = $request->user();

        // Pastikan akun yang login adalah Super Admin.
        if (!$user || !$user->isProtected()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya diperbolehkan untuk Super Admin.',
            ], 403);
        }

        // Validasi input.
        $validated = $request->validate([
            'current_password' => [
                'required',
                'string',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Verifikasi password saat ini.
        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai.',
            ], 422);
        }

        // Pastikan password baru berbeda dari password lama.
        if (Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password baru harus berbeda dari password saat ini.',
            ], 422);
        }

        // Simpan password baru.
        $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password Super Admin berhasil diperbarui.',
        ]);
    }
    private function paginationMeta(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'has_more_pages' => $paginator->hasMorePages(),
        ];
    }
}
