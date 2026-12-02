<?php

namespace Tests\Feature;

use App\Models\JenisSampah;
use App\Models\Nasabah;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminKeuanganApiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_receive_401(): void
    {
        $this->getJson('/api/admin/keuangan')->assertUnauthorized();
    }

    public function test_non_admin_users_receive_403(): void
    {
        $user = User::factory()->create([
            'role' => 'petugas',
            'status' => 'active',
        ]);

        $this->withToken($user->createToken('test')->plainTextToken)
            ->getJson('/api/admin/keuangan')
            ->assertForbidden();
    }

    public function test_admin_receives_finance_summary_and_filtered_transactions(): void
    {
        $admin = $this->createAdmin();
        $nasabahUser = User::factory()->create([
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        Nasabah::query()->create([
            'user_id' => $nasabahUser->id,
            'nama_lengkap' => $nasabahUser->name,
            'no_telepon' => '081234567890',
            'saldo' => 750,
        ]);

        DB::table('saldo_kas')->where('id', 1)->update([
            'saldo_terkini' => 1000,
        ]);

        $this->createTransaction($admin, [
            'kode_transaksi' => 'KAS-1',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'tambahan_modal',
            'nominal' => 1500,
            'tanggal_transaksi' => today()->toDateString(),
            'keterangan' => 'Tambahan modal bulan ini',
        ]);
        $this->createTransaction($admin, [
            'kode_transaksi' => 'KAS-2',
            'jenis_transaksi' => 'pengeluaran',
            'kategori' => 'operasional',
            'nominal' => 250,
            'tanggal_transaksi' => today()->toDateString(),
            'keterangan' => 'Biaya operasional',
        ]);
        $this->createTransaction($admin, [
            'kode_transaksi' => 'KAS-3',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'lainnya',
            'nominal' => 500,
            'tanggal_transaksi' => today()->subMonth()->toDateString(),
            'keterangan' => 'Pemasukan bulan lalu',
        ]);
        $this->createTransaction($admin, [
            'kode_transaksi' => 'KAS-4',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'tambahan_modal',
            'nominal' => 300,
            'tanggal_transaksi' => today()->toDateString(),
            'keterangan' => 'Modal tambahan kedua',
        ]);

        $this->withToken($admin->createToken('test')->plainTextToken)
            ->getJson('/api/admin/keuangan?jenis_transaksi=pemasukan&kategori=tambahan_modal'
                .'&q=modal&tanggal_dari='.today()->startOfMonth()->toDateString()
                .'&page=2&per_page=1')
            ->assertOk()
            ->assertJsonPath('summary.kas_bank_sampah', 1000)
            ->assertJsonPath('summary.total_saldo_nasabah', 750)
            ->assertJsonPath('summary.pemasukan_bulan_ini', 1800)
            ->assertJsonPath('summary.pengeluaran_bulan_ini', 250)
            ->assertJsonPath('data.0.kode_transaksi', 'KAS-1')
            ->assertJsonPath('data.0.pencatat', $admin->name)
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.has_more_pages', false);
    }

    public function test_admin_can_record_parent_sale_with_proof_and_calculated_total(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();
        $jenisSampah = JenisSampah::query()->create([
            'nama_sampah' => 'Plastik',
            'status' => true,
        ]);

        $response = $this->withHeader('Accept', 'application/json')
            ->withToken($admin->createToken('test')->plainTextToken)
            ->post('/api/admin/keuangan', [
                'jenis_transaksi' => 'pemasukan',
                'kategori' => 'penjualan_induk',
                'tanggal_transaksi' => today()->toDateString(),
                'keterangan' => 'Penjualan plastik',
                'bukti_transaksi' => UploadedFile::fake()->create(
                    'bukti.pdf',
                    100,
                    'application/pdf'
                ),
                'detail_penjualan' => [
                    [
                        'id_jenis_sampah' => $jenisSampah->id_jenis_sampah,
                        'berat_kg' => 2,
                        'harga_per_kg' => 1500,
                    ],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.nominal', 3000)
            ->assertJsonPath('data.detail_penjualan.0.nama_sampah', 'Plastik');

        $transaction = TransaksiKeuangan::query()->firstOrFail();
        $this->assertSame('3000.00', $transaction->nominal);
        $this->assertDatabaseHas('detail_penjualan_induk', [
            'id_transaksi_keuangan' => $transaction->id_transaksi_keuangan,
            'id_jenis_sampah' => $jenisSampah->id_jenis_sampah,
            'berat_kg' => 2,
            'harga_per_kg' => 1500,
            'subtotal' => 3000,
        ]);
        $this->assertSame(3000.0, (float) DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini'));
        Storage::disk('public')->assertExists($transaction->bukti_transaksi);
    }

    public function test_parent_sale_without_proof_is_rejected_without_writing_transaction(): void
    {
        $admin = $this->createAdmin();
        $jenisSampah = JenisSampah::query()->create([
            'nama_sampah' => 'Kertas',
            'status' => true,
        ]);

        $this->withHeader('Accept', 'application/json')
            ->withToken($admin->createToken('test')->plainTextToken)
            ->post('/api/admin/keuangan', [
                'jenis_transaksi' => 'pemasukan',
                'kategori' => 'penjualan_induk',
                'tanggal_transaksi' => today()->toDateString(),
                'detail_penjualan' => [
                    [
                        'id_jenis_sampah' => $jenisSampah->id_jenis_sampah,
                        'berat_kg' => 1,
                        'harga_per_kg' => 2,
                    ],
                ],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('bukti_transaksi');

        $this->assertDatabaseCount('transaksi_keuangan', 0);
    }

    public function test_second_initial_balance_is_rejected(): void
    {
        $admin = $this->createAdmin();
        $this->createTransaction($admin, [
            'kode_transaksi' => 'KAS-INITIAL',
            'jenis_transaksi' => 'pemasukan',
            'kategori' => 'saldo_awal',
            'nominal' => 1000,
            'tanggal_transaksi' => today()->toDateString(),
        ]);

        $this->withHeader('Accept', 'application/json')
            ->withToken($admin->createToken('test')->plainTextToken)
            ->post('/api/admin/keuangan', [
                'jenis_transaksi' => 'pemasukan',
                'kategori' => 'saldo_awal',
                'tanggal_transaksi' => today()->toDateString(),
                'nominal' => 500,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('kategori');

        $this->assertDatabaseCount('transaksi_keuangan', 1);
    }

    public function test_expense_above_available_cash_does_not_save_transaction_or_proof(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin();
        DB::table('saldo_kas')->where('id', 1)->update([
            'saldo_terkini' => 100,
        ]);

        $this->withHeader('Accept', 'application/json')
            ->withToken($admin->createToken('test')->plainTextToken)
            ->post('/api/admin/keuangan', [
                'jenis_transaksi' => 'pengeluaran',
                'kategori' => 'operasional',
                'tanggal_transaksi' => today()->toDateString(),
                'nominal' => 200,
                'bukti_transaksi' => UploadedFile::fake()->create(
                    'nota.pdf',
                    100,
                    'application/pdf'
                ),
            ])
            ->assertUnprocessable()
            ->assertJsonPath(
                'errors.nominal.0',
                'Kas tunai bank sampah tidak mencukupi untuk transaksi ini.'
            );

        $this->assertDatabaseCount('transaksi_keuangan', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti-keuangan'));
        $this->assertSame(100.0, (float) DB::table('saldo_kas')->where('id', 1)->value('saldo_terkini'));
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createTransaction(User $user, array $attributes): TransaksiKeuangan
    {
        return TransaksiKeuangan::query()->create([
            'id_user' => $user->id,
            ...$attributes,
        ]);
    }
}
