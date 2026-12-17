<?php

namespace Tests\Feature;

use App\Models\Kontak;
use App\Models\Tentang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSinglePageEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_tentang_editor_updates_three_existing_sections_without_creating_records(): void
    {
        $admin = User::factory()->create();
        $this->createTentangSections();

        $this->actingAs($admin)
            ->get(route('admin.tentang.index'))
            ->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee('Visi Kami')
            ->assertSee('Misi Kami')
            ->assertSee('Simpan Perubahan')
            ->assertDontSee('Tambah Data');

        $response = $this->actingAs($admin)->put(route('admin.tentang.update'), [
            'profil' => ['deskripsi' => 'Profil yang sudah diperbarui.'],
            'visi' => ['deskripsi' => 'Visi yang sudah diperbarui.'],
            'misi' => ['deskripsi' => 'Misi yang sudah diperbarui.'],
        ]);

        $response->assertRedirect(route('admin.tentang.index'))
            ->assertSessionHas('success', 'Data Tentang berhasil diperbarui.');

        $this->assertSame(3, Tentang::count());
        $this->assertDatabaseHas('tentangs', [
            'section' => 'profil',
            'judul' => 'PERUSAHAAN KAMI',
            'deskripsi' => 'Profil yang sudah diperbarui.',
            'gambar1' => 'tentang/profil-1.jpg',
        ]);
        $this->assertDatabaseHas('tentangs', [
            'section' => 'visi',
            'judul' => 'VISI KAMI',
            'deskripsi' => 'Visi yang sudah diperbarui.',
        ]);
        $this->assertDatabaseHas('tentangs', [
            'section' => 'misi',
            'judul' => 'MISI KAMI',
            'deskripsi' => 'Misi yang sudah diperbarui.',
        ]);
    }

    public function test_kontak_editor_updates_the_existing_record_without_creating_another_one(): void
    {
        $admin = User::factory()->create();
        $kontak = Kontak::create([
            'alamat' => 'Alamat lama',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'maps' => 'https://www.google.com/maps/embed?pb=lama',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.kontak.index'))
            ->assertOk()
            ->assertSee('Informasi Kontak')
            ->assertSee('Lokasi / Maps')
            ->assertSee('Simpan Perubahan')
            ->assertDontSee('Tambah Data');

        $response = $this->actingAs($admin)->put(route('admin.kontak.update'), [
            'alamat' => 'Alamat baru',
            'email' => 'baru@example.com',
            'phone' => '082222222222',
            'maps' => 'https://www.google.com/maps/embed?pb=baru',
        ]);

        $response->assertRedirect(route('admin.kontak.index'))
            ->assertSessionHas('success', 'Data Kontak berhasil diperbarui.');

        $this->assertSame(1, Kontak::count());
        $this->assertDatabaseHas('kontaks', [
            'id' => $kontak->id,
            'alamat' => 'Alamat baru',
            'email' => 'baru@example.com',
            'phone' => '082222222222',
            'maps' => 'https://www.google.com/maps/embed?pb=baru',
        ]);
    }

    public function test_tentang_image_can_be_replaced_without_reuploading_other_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $this->createTentangSections();
        Storage::disk('public')->put('tentang/profil-1.jpg', 'gambar lama');

        $newImage = UploadedFile::fake()->createWithContent(
            'profil-baru.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );

        $this->actingAs($admin)->put(route('admin.tentang.update'), [
            'profil' => [
                'deskripsi' => 'Deskripsi profil',
                'gambar1' => $newImage,
            ],
            'visi' => ['deskripsi' => 'Deskripsi visi'],
            'misi' => ['deskripsi' => 'Deskripsi misi'],
        ])->assertRedirect(route('admin.tentang.index'));

        $profil = Tentang::where('section', 'profil')->firstOrFail();

        $this->assertNotSame('tentang/profil-1.jpg', $profil->gambar1);
        $this->assertSame('tentang/profil-2.jpg', $profil->gambar2);
        Storage::disk('public')->assertExists($profil->gambar1);
        Storage::disk('public')->assertMissing('tentang/profil-1.jpg');
    }

    public function test_public_tentang_and_kontak_pages_still_use_the_same_records(): void
    {
        $this->createTentangSections();
        Kontak::create([
            'alamat' => 'Jl. Tasty Food No. 1',
            'email' => 'halo@tastyfood.test',
            'phone' => '081234567890',
            'maps' => 'https://www.google.com/maps/embed?pb=tastyfood',
        ]);

        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee('Deskripsi profil')
            ->assertSee('Deskripsi visi')
            ->assertSee('Deskripsi misi');

        $this->get(route('kontak'))
            ->assertOk()
            ->assertSee('halo@tastyfood.test')
            ->assertSee('081234567890')
            ->assertSee('Jl. Tasty Food No. 1');
    }

    private function createTentangSections(): void
    {
        Tentang::create([
            'section' => 'profil',
            'judul' => 'PERUSAHAAN KAMI',
            'deskripsi' => 'Deskripsi profil',
            'gambar1' => 'tentang/profil-1.jpg',
            'gambar2' => 'tentang/profil-2.jpg',
        ]);

        Tentang::create([
            'section' => 'visi',
            'judul' => 'VISI KAMI',
            'deskripsi' => 'Deskripsi visi',
            'gambar1' => 'tentang/visi-1.jpg',
            'gambar2' => 'tentang/visi-2.jpg',
        ]);

        Tentang::create([
            'section' => 'misi',
            'judul' => 'MISI KAMI',
            'deskripsi' => 'Deskripsi misi',
            'gambar1' => 'tentang/misi.jpg',
            'gambar2' => null,
        ]);
    }
}
