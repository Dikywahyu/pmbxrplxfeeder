<?php

namespace Tests\Feature;

use App\Models\Pmb\Referral;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PmbMarketingReferralLinkTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('pmb-manage', 'web');
        Permission::findOrCreate('pmb-marketing', 'web');
    }

    public function test_admin_can_link_unclaimed_referral_to_existing_user_email(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->givePermissionTo('pmb-manage');

        $existingUser = User::factory()->create([
            'email' => 'existing.user@example.com',
            'email_verified_at' => now(),
        ]);

        $referral = Referral::create([
            'marketing_name' => 'Marketing A',
            'whatsapp' => '081234567890',
            'kode_referral' => 'REF1234567',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.pmb.referrals.link-email', $referral->id), [
                'email' => 'EXISTING.USER@example.com',
            ]);

        $response->assertOk()
            ->assertJsonFragment([
                'message' => 'Marketing berhasil ditautkan ke existing.user@example.com dan akses marketing telah diberikan.',
            ]);

        $referral->refresh();
        $existingUser->refresh();

        $this->assertSame($existingUser->id, $referral->owner_id);
        $this->assertSame('existing.user@example.com', $referral->contact_email);
        $this->assertNotNull($referral->claimed_at);
        $this->assertTrue($existingUser->hasPermissionTo('pmb-marketing'));
    }

    public function test_admin_gets_validation_error_when_linking_unknown_email(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->givePermissionTo('pmb-manage');

        $referral = Referral::create([
            'marketing_name' => 'Marketing B',
            'whatsapp' => '081234567891',
            'kode_referral' => 'REF2234567',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)
            ->putJson(route('admin.pmb.referrals.link-email', $referral->id), [
                'email' => 'notfound@example.com',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_existing_user_can_claim_marketing_referral_with_valid_password(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'registered@example.com',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        $token = bin2hex(random_bytes(32));
        $referral = Referral::create([
            'marketing_name' => 'Marketing C',
            'whatsapp' => '081234567892',
            'kode_referral' => 'REF3234567',
            'claim_token_hash' => hash('sha256', $token),
            'claim_expires_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        $response = $this->post(route('pmb.marketing-claim.store', ['token' => $token]), [
            'email' => 'registered@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect(route('admin.pmb.section', ['section' => 'marketing']));
        $this->assertAuthenticatedAs($existingUser);

        $referral->refresh();
        $existingUser->refresh();

        $this->assertSame($existingUser->id, $referral->owner_id);
        $this->assertSame('registered@example.com', $referral->contact_email);
        $this->assertNotNull($referral->claimed_at);
        $this->assertTrue($existingUser->hasPermissionTo('pmb-marketing'));
    }

    public function test_existing_user_cannot_claim_marketing_referral_with_wrong_password(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'registered2@example.com',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        $token = bin2hex(random_bytes(32));
        $referral = Referral::create([
            'marketing_name' => 'Marketing D',
            'whatsapp' => '081234567893',
            'kode_referral' => 'REF4234567',
            'claim_token_hash' => hash('sha256', $token),
            'claim_expires_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        $response = $this->post(route('pmb.marketing-claim.store', ['token' => $token]), [
            'email' => 'registered2@example.com',
            'password' => 'wrongpass123',
            'password_confirmation' => 'wrongpass123',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertGuest();

        $referral->refresh();
        $this->assertNull($referral->owner_id);
        $this->assertFalse($existingUser->fresh()->hasPermissionTo('pmb-marketing'));
    }

    public function test_logged_in_user_can_claim_marketing_referral_without_reentering_password(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'loggedin@example.com',
            'email_verified_at' => now(),
        ]);

        $token = bin2hex(random_bytes(32));
        $referral = Referral::create([
            'marketing_name' => 'Marketing E',
            'whatsapp' => '081234567894',
            'kode_referral' => 'REF5234567',
            'claim_token_hash' => hash('sha256', $token),
            'claim_expires_at' => now()->addDays(7),
            'is_active' => true,
        ]);

        $response = $this->actingAs($existingUser)
            ->post(route('pmb.marketing-claim.store', ['token' => $token]), [
                'email' => 'loggedin@example.com',
            ]);

        $response->assertRedirect(route('admin.pmb.section', ['section' => 'marketing']));

        $referral->refresh();
        $this->assertSame($existingUser->id, $referral->owner_id);
        $this->assertTrue($existingUser->fresh()->hasPermissionTo('pmb-marketing'));
    }
}
