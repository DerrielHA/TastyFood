<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\PesanKontak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('foto.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        ));
    }

    private function article(string $title): Berita
    {
        return Berita::create(['judul' => $title, 'slug' => strtolower($title), 'status' => 'berita_kecil',
            'isi' => 'Isi berita yang cukup panjang.', 'thumbnail' => 'berita/existing.png']);
    }

    public function test_contact_validation_rejects_digits_and_blank_content_without_saving(): void
    {
        foreach (['1234', 'Budi2', '   '] as $name) {
            $this->post(route('kontak.kirim'), ['subject' => 'Pertanyaan', 'nama' => $name,
                'email' => 'budi@example.com', 'isi' => 'Pesan yang cukup panjang.'])->assertSessionHasErrors('nama');
        }
        $this->post(route('kontak.kirim'), ['subject' => '  ', 'nama' => 'Budi Santoso',
            'email' => 'bukan-email', 'isi' => '  '])->assertSessionHasErrors(['subject', 'email', 'isi']);
        $this->assertSame(0, PesanKontak::count());
        $this->post(route('kontak.kirim'), ['subject' => ' Pertanyaan ', 'nama' => 'Siti Nur Aisyah',
            'email' => 'siti@example.com', 'isi' => 'Pesan yang cukup panjang.'])->assertSessionHas('success');
        $this->assertDatabaseHas('pesan_kontaks', ['nama' => 'Siti Nur Aisyah', 'subject' => 'Pertanyaan']);
    }

    public function test_news_and_gallery_require_real_images_and_preserve_existing_images(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.berita.store'), ['judul' => 'Berita baru', 'isi' => 'Isi berita yang cukup panjang.'])
            ->assertSessionHasErrors('thumbnail');
        $this->post(route('admin.galeri.store'), ['status' => 'galeri_besar'])->assertSessionHasErrors('foto');
        $this->post(route('admin.berita.store'), ['judul' => 'Berita baru', 'isi' => 'Isi berita yang cukup panjang.',
            'thumbnail' => UploadedFile::fake()->create('shell.php', 1, 'text/plain')])->assertSessionHasErrors('thumbnail');
        $this->assertSame(0, Berita::count());
        $this->assertSame(0, Galeri::count());

        $this->post(route('admin.berita.store'), ['judul' => 'Berita baru', 'isi' => 'Isi berita yang cukup panjang.',
            'thumbnail' => $this->image()])->assertRedirect(route('admin.berita.index'));
        $news = Berita::firstOrFail();
        Storage::disk('public')->assertExists($news->thumbnail);
        $old = $news->thumbnail;
        $this->put(route('admin.berita.update', $news), ['judul' => 'Berita diperbarui',
            'isi' => 'Isi berita yang cukup panjang.'])->assertRedirect(route('admin.berita.index'));
        $this->assertSame($old, $news->fresh()->thumbnail);
        $this->put(route('admin.berita.update', $news), ['judul' => 'Berita diperbarui',
            'isi' => 'Isi berita yang cukup panjang.', 'thumbnail' => $this->image()])->assertRedirect(route('admin.berita.index'));
        $this->assertNotSame($old, $news->fresh()->thumbnail);
        Storage::disk('public')->assertMissing($old);

        $this->post(route('admin.galeri.store'), ['status' => 'galeri_besar', 'foto' => $this->image()])
            ->assertRedirect(route('admin.galeri.index'));
        $gallery = Galeri::firstOrFail();
        $path = $gallery->foto;
        $this->put(route('admin.galeri.update', $gallery), ['status' => 'galeri_kecil'])
            ->assertRedirect(route('admin.galeri.index'));
        $this->assertSame($path, $gallery->fresh()->foto);
        $this->delete(route('admin.galeri.destroy', $gallery))->assertRedirect(route('admin.galeri.index'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_newest_news_is_featured_without_duplication_even_after_edit_or_delete(): void
    {
        $this->get(route('berita'))->assertOk()->assertViewHas('beritaBesar', null);
        $older = $this->article('Older');
        $newer = $this->article('Newer');
        $this->get(route('berita'))->assertViewHas('beritaBesar', fn ($item) => $item->is($newer))
            ->assertViewHas('beritaKecil', fn ($items) => $items->count() === 1 && $items->first()->is($older));
        $older->update(['judul' => 'Edited older']);
        $this->get(route('berita'))->assertViewHas('beritaBesar', fn ($item) => $item->is($newer));
        $this->actingAs(User::factory()->create())->delete(route('admin.berita.destroy', $newer));
        $this->get(route('berita'))->assertViewHas('beritaBesar', fn ($item) => $item->is($older));
    }

    public function test_admin_routes_require_login_and_logout_ends_session(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.berita.store'), [])->assertRedirect(route('admin.login'));
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => 'password123']);
        $this->post(route('admin.login.proses'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->post(route('admin.login.proses'), ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_and_contact_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.proses'), ['email' => 'none@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }
        $this->post(route('admin.login.proses'), ['email' => 'none@example.com', 'password' => 'wrong'])
            ->assertStatus(429);
    }
}
