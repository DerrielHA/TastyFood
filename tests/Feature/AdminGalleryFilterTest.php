<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGalleryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_admin_has_separate_slider_and_regular_filters(): void
    {
        $admin = User::factory()->create();

        Galeri::create([
            'status' => 'galeri_besar',
            'foto' => 'galeri/slider.jpg',
        ]);

        Galeri::create([
            'status' => 'galeri_kecil',
            'foto' => 'galeri/biasa.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.galeri.index'))
            ->assertOk()
            ->assertSee('Filter jenis galeri')
            ->assertSee('Slider (1)')
            ->assertSee('Biasa (1)')
            ->assertSee('data-filter="galeri_besar"', false)
            ->assertSee('data-filter="galeri_kecil"', false);
    }
}
