<?php

namespace App\Http\Controllers;

use App\Models\Tentang;
use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class TentangController extends Controller
{
    public function tentang()
    {
        $profil = Tentang::where('section', 'profil')->latest()->first();
        $visi = Tentang::where('section', 'visi')->latest()->first();
        $misi = Tentang::where('section', 'misi')->latest()->first();

        return view('User.tentang', compact('profil', 'visi', 'misi'));
    }

    public function index()
    {
        $tentang = $this->getTentangSections();

        return view('admin.tentang.index', compact('tentang'));
    }

    public function update(Request $request)
    {
        $tentang = $this->getTentangSections();
        $data = $request->validate([
            'profil.deskripsi' => 'required|string|max:10000',
            'profil.gambar1' => [!$tentang['profil']->gambar1 ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'profil.gambar2' => [!$tentang['profil']->gambar2 ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'visi.deskripsi' => 'required|string|max:10000',
            'visi.gambar1' => [!$tentang['visi']->gambar1 ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'visi.gambar2' => [!$tentang['visi']->gambar2 ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
            'misi.deskripsi' => 'required|string|max:10000',
            'misi.gambar1' => [!$tentang['misi']->gambar1 ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        ], [], [
            'profil.deskripsi' => 'deskripsi Profil Perusahaan',
            'profil.gambar1' => 'gambar pertama Profil Perusahaan',
            'profil.gambar2' => 'gambar kedua Profil Perusahaan',
            'visi.deskripsi' => 'deskripsi Visi Kami',
            'visi.gambar1' => 'gambar pertama Visi Kami',
            'visi.gambar2' => 'gambar kedua Visi Kami',
            'misi.deskripsi' => 'deskripsi Misi Kami',
            'misi.gambar1' => 'gambar Misi Kami',
        ]);

        $updates = [];
        $newImages = [];
        $oldImages = [];

        try {
            foreach (['profil', 'visi', 'misi'] as $section) {
                $updates[$section] = ['deskripsi' => $data[$section]['deskripsi']];
                $imageFields = $section === 'misi' ? ['gambar1'] : ['gambar1', 'gambar2'];

                foreach ($imageFields as $field) {
                    if (! $request->hasFile($section.'.'.$field)) {
                        continue;
                    }

                    $newPath = $request->file($section.'.'.$field)->store('tentang', 'public');
                    if (! $newPath) throw new \RuntimeException('Gagal mengunggah gambar Tentang.');
                    $newImages[] = $newPath;
                    $oldImages[] = $tentang[$section]->{$field};
                    $updates[$section][$field] = $newPath;
                }
            }

            DB::transaction(function () use ($tentang, $updates) {
                foreach ($updates as $section => $sectionData) {
                    $tentang[$section]->update($sectionData);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newImages);
            report($exception);
            return back()->withInput()->with('error', 'Data Tentang gagal disimpan. Data sebelumnya tetap tersimpan.');
        }

        foreach (array_filter(array_unique($oldImages)) as $oldImage) {
            $stillUsed = Tentang::where('gambar1', $oldImage)
                ->orWhere('gambar2', $oldImage)
                ->exists();

            if (! $stillUsed && str_starts_with($oldImage, 'tentang/')
                && ! Berita::where('thumbnail', $oldImage)->exists()
                && ! Galeri::where('foto', $oldImage)->exists()) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        return redirect()->route('admin.tentang.index')
            ->with('success', 'Data Tentang berhasil diperbarui.');
    }

    private function getTentangSections(): Collection
    {
        $tentang = Tentang::whereIn('section', ['profil', 'visi', 'misi'])
            ->latest('id')
            ->get()
            ->unique('section')
            ->keyBy('section');

        abort_unless(
            $tentang->has(['profil', 'visi', 'misi']),
            404,
            'Data Tentang belum lengkap.'
        );

        return $tentang;
    }
}
