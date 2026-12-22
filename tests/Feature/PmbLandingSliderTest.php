<?php

namespace Tests\Feature;

use App\Models\Pmb\LandingSlider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class PmbLandingSliderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('pmb-manage', 'web');
    }

    public function test_admin_can_create_update_toggle_and_delete_landing_slider(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->givePermissionTo('pmb-manage');

        $this->actingAs($admin)->postJson(route('admin.pmb.sliders.store'), [
            'title' => 'Banner PMB 2026',
            'subtitle' => 'Pendaftaran gelombang 1 dibuka',
            'link_url' => 'https://spmb.cwcu.ac.id/pmb',
            'sort_order' => 1,
            'image' => UploadedFile::fake()->image('banner1.jpg', 1600, 600),
        ])->assertOk();

        $slider = LandingSlider::firstOrFail();
        Storage::disk('public')->assertExists($slider->image_path);
        $this->assertTrue($slider->is_active);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Banner PMB 2026')
            ->assertSee($slider->imageUrl())
            ->assertDontSee('Siapkan masa depan');

        $this->get($slider->imageUrl())->assertOk();

        $this->actingAs($admin)
            ->patchJson(route('admin.pmb.sliders.status', $slider->id), ['is_active' => false])
            ->assertOk();

        $this->assertFalse($slider->fresh()->is_active);
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Banner PMB 2026')
            ->assertSee('Siapkan masa depan');

        $oldPath = $slider->image_path;
        $this->actingAs($admin)->putJson(route('admin.pmb.sliders.update', $slider->id), [
            'title' => 'Banner PMB Updated',
            'sort_order' => 2,
            'image' => UploadedFile::fake()->image('banner2.png', 1600, 600),
        ])->assertOk();

        $slider->refresh();
        $this->assertSame('Banner PMB Updated', $slider->title);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($slider->image_path);

        $newPath = $slider->image_path;
        $this->actingAs($admin)
            ->deleteJson(route('admin.pmb.sliders.destroy', $slider->id))
            ->assertOk();

        $this->assertDatabaseCount('pmb_landing_sliders', 0);
        Storage::disk('public')->assertMissing($newPath);
    }
}
