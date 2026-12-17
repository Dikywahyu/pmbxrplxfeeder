<?php

namespace Tests\Feature;

use App\Models\Pmb\Payment;
use App\Models\Pmb\PaymentInstallment;
use App\Models\Pmb\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PmbPaymentInstallmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('pmb-marketing', 'web');
        Permission::findOrCreate('pmb-payment-review', 'web');
        Permission::findOrCreate('pmb-registration-manage', 'web');
    }

    public function test_marketing_can_create_registration_with_initial_installment_and_auto_receipt(): void
    {
        Storage::fake('local');

        $marketing = User::factory()->create(['email_verified_at' => now()]);
        $marketing->givePermissionTo('pmb-marketing');

        Referral::create([
            'owner_id' => $marketing->id,
            'marketing_name' => 'Marketing Uji',
            'whatsapp' => '081234567890',
            'kode_referral' => 'REF9999999',
            'is_active' => true,
        ]);

        $feeId = $this->seedOpenFee(250000, 3000000);

        $response = $this->actingAs($marketing)->postJson(route('admin.pmb.marketing.registrations.store'), [
            'nama_mahasiswa' => 'Budi Santoso',
            'nik' => '3201010101010099',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2005-01-15',
            'handphone' => '081234567899',
            'jalan' => 'Jl. Merdeka No. 1',
            'kelurahan' => 'Babakan',
            'jenis_kelamin' => 'L',
            'nama_ibu_kandung' => 'Siti Aminah',
            'fee_id' => $feeId,
            'nominal_transfer_awal' => 100000,
            'bukti_transfer_awal' => UploadedFile::fake()->image('tf-awal.jpg'),
            'catatan_transfer_awal' => 'Cicilan tahap 1',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['receipt_number', 'receipt_url', 'claim_url']);

        $payment = Payment::firstOrFail();
        $this->assertSame('menunggu_verifikasi', $payment->status);
        $this->assertEquals(250000.0, (float) $payment->nominal_tagihan);

        $installment = PaymentInstallment::firstOrFail();
        $this->assertSame($payment->id, $installment->payment_id);
        $this->assertEquals(100000.0, (float) $installment->nominal_bayar);
        $this->assertSame('menunggu_verifikasi', $installment->status);
        $this->assertNotEmpty($installment->nomor_kwitansi);

        $receiptResponse = $this->actingAs($marketing)->get(route('admin.pmb.installments.receipt', $installment->id));
        $receiptResponse->assertOk()->assertSee($installment->nomor_kwitansi);
    }

    public function test_verifying_installments_updates_payment_status_when_fully_paid(): void
    {
        $reviewer = User::factory()->create(['email_verified_at' => now()]);
        $reviewer->givePermissionTo('pmb-payment-review');

        $feeId = $this->seedOpenFee(250000, 3000000);
        $fee = DB::table('pmb_fees')->where('id', $feeId)->first();

        $candidateId = DB::table('pmb_candidates')->insertGetId([
            'nama_mahasiswa' => 'Ani Wijaya',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $registrationId = DB::table('pmb_registrations')->insertGetId([
            'candidate_id' => $candidateId,
            'period_id' => $fee->period_id,
            'path_id' => $fee->path_id,
            'prodi_id_1' => $fee->program_id,
            'nomor_pendaftaran' => 'PMB-2026-TEST0001',
            'status' => 'berkas_masuk',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payment = Payment::create([
            'registration_id' => $registrationId,
            'jenis_tagihan' => 'pendaftaran',
            'nominal_tagihan' => 250000,
            'status' => 'menunggu_verifikasi',
        ]);

        $inst1 = $payment->installments()->create([
            'nomor_kwitansi' => PaymentInstallment::generateReceiptNumber(),
            'nominal_bayar' => 100000,
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($reviewer)
            ->patchJson(route('admin.pmb.installments.verify', $inst1->id), ['status' => 'lunas'])
            ->assertOk();

        $payment->refresh();
        $this->assertSame('pending', $payment->status);
        $this->assertEquals(100000.0, $payment->paidAmount());
        $this->assertEquals(150000.0, $payment->remainingAmount());

        $inst2 = $payment->installments()->create([
            'nomor_kwitansi' => PaymentInstallment::generateReceiptNumber(),
            'nominal_bayar' => 150000,
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($reviewer)
            ->patchJson(route('admin.pmb.installments.verify', $inst2->id), ['status' => 'lunas'])
            ->assertOk();

        $payment->refresh();
        $this->assertSame('lunas', $payment->status);
        $this->assertEquals(250000.0, $payment->paidAmount());
        $this->assertEquals(0.0, $payment->remainingAmount());
    }

    public function test_bauk_and_super_admin_receive_notification_and_can_filter_payments_section(): void
    {
        Notification::fake();
        Storage::fake('local');

        $superAdminRole = Role::findOrCreate('Super Admin', 'web');
        $baukRole = Role::findOrCreate('BAUK', 'web');
        $baukRole->givePermissionTo('pmb-payment-review');

        $superAdmin = User::factory()->create(['email_verified_at' => now()]);
        $superAdmin->assignRole($superAdminRole);

        $bauk = User::factory()->create(['email_verified_at' => now()]);
        $bauk->assignRole($baukRole);

        $marketing = User::factory()->create(['email_verified_at' => now()]);
        $marketing->givePermissionTo('pmb-marketing');

        Referral::create([
            'owner_id' => $marketing->id,
            'marketing_name' => 'Marketing Notif',
            'whatsapp' => '081234567800',
            'kode_referral' => 'REF8888888',
            'is_active' => true,
        ]);

        $feeId = $this->seedOpenFee(250000, 3000000);
        $fee = DB::table('pmb_fees')->where('id', $feeId)->first();

        $this->actingAs($marketing)->postJson(route('admin.pmb.marketing.registrations.store'), [
            'nama_mahasiswa' => 'Citra Dewi',
            'nik' => '3201010101010088',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2005-05-10',
            'handphone' => '081234567888',
            'jalan' => 'Jl. Sudirman No. 2',
            'kelurahan' => 'Setiabudi',
            'jenis_kelamin' => 'P',
            'nama_ibu_kandung' => 'Ratna Sari',
            'fee_id' => $feeId,
            'nominal_transfer_awal' => 125000,
            'bukti_transfer_awal' => UploadedFile::fake()->image('tf.jpg'),
        ])->assertCreated();

        Notification::assertSentTo([$superAdmin, $bauk], \App\Notifications\SystemNotification::class);

        $this->actingAs($bauk)
            ->get(route('admin.pmb.section', ['section' => 'payments']))
            ->assertOk();

        $this->actingAs($bauk)
            ->getJson(route('admin.pmb.data', ['section' => 'payments', 'period_id' => $fee->period_id, 'path_id' => $fee->path_id]))
            ->assertOk()
            ->assertJsonFragment(['Total Perolehan (Terverifikasi)'])
            ->assertSee('125.000', false);
    }

    public function test_initial_payment_requires_50_percent_and_diterima_requires_full_settlement(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->givePermissionTo('pmb-registration-manage');

        $marketing = User::factory()->create(['email_verified_at' => now()]);
        $marketing->givePermissionTo('pmb-marketing');

        Referral::create([
            'owner_id' => $marketing->id,
            'marketing_name' => 'Marketing Policy',
            'whatsapp' => '081234567811',
            'kode_referral' => 'REF7777777',
            'is_active' => true,
        ]);

        $feeId = $this->seedOpenFee(200000, 3000000);

        $this->actingAs($marketing)->postJson(route('admin.pmb.marketing.registrations.store'), [
            'nama_mahasiswa' => 'Dewi Lestari',
            'nik' => '3201010101010077',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2005-03-20',
            'handphone' => '081234567877',
            'jalan' => 'Jl. Pemuda No. 5',
            'kelurahan' => 'Embong',
            'jenis_kelamin' => 'P',
            'nama_ibu_kandung' => 'Rina Kartika',
            'fee_id' => $feeId,
            'nominal_transfer_awal' => 50000,
        ])->assertUnprocessable()->assertJsonValidationErrors(['nominal_transfer_awal']);

        $this->actingAs($marketing)->postJson(route('admin.pmb.marketing.registrations.store'), [
            'nama_mahasiswa' => 'Dewi Lestari',
            'nik' => '3201010101010077',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2005-03-20',
            'handphone' => '081234567877',
            'jalan' => 'Jl. Pemuda No. 5',
            'kelurahan' => 'Embong',
            'jenis_kelamin' => 'P',
            'nama_ibu_kandung' => 'Rina Kartika',
            'fee_id' => $feeId,
            'nominal_transfer_awal' => 100000,
        ])->assertCreated();

        $registrationId = DB::table('pmb_registrations')->latest('id')->value('id');

        $this->actingAs($admin)
            ->patchJson(route('admin.pmb.registrations.status', $registrationId), ['status' => 'diterima'])
            ->assertUnprocessable();
    }

    private function seedOpenFee(float $pendaftaran, float $spp): int
    {
        $periodId = DB::table('pmb_periods')->insertGetId([
            'nama_periode' => 'PMB 2026',
            'tanggal_mulai' => today()->subDay()->toDateString(),
            'tanggal_selesai' => today()->addMonth()->toDateString(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pathId = DB::table('pmb_paths')->insertGetId([
            'nama_jalur' => 'Reguler',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pmb_period_path_schedules')->insert([
            'period_id' => $periodId,
            'path_id' => $pathId,
            'tanggal_mulai' => today()->subDay()->toDateString(),
            'tanggal_selesai' => today()->addMonth()->toDateString(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $programId = DB::table('pmb_study_programs')->insertGetId([
            'kode_prodi' => 'TI01',
            'nama_prodi' => 'Teknik Informatika',
            'jenjang' => 'S1',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('pmb_fees')->insertGetId([
            'period_id' => $periodId,
            'path_id' => $pathId,
            'program_id' => $programId,
            'nominal_pendaftaran' => $pendaftaran,
            'nominal_spp' => $spp,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
