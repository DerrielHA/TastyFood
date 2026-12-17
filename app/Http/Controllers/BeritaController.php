<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Tentang;
use App\Http\Requests\NewsRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function berita()
    {
        $items = Berita::orderByDesc('created_at')->orderByDesc('id')->get();
        $beritaBesar = $items->first();
        $beritaKecil = $items->skip(1);

        return view('User.berita', compact('beritaBesar', 'beritaKecil'));
    }

    public function detail($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();

        return view('User.detail-berita', compact('berita'));
    }

    public function index()
    {
        $berita = Berita::orderByDesc('created_at')->orderByDesc('id')->get();

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();
        try { $path = $request->file('thumbnail')->store('berita', 'public'); }
        catch (\Throwable $e) { report($e); return back()->withInput()->with('error', 'Gagal mengunggah gambar. Silakan coba lagi.'); }
        if (! $path) return back()->withInput()->with('error', 'Gagal mengunggah gambar.');
        try {
            Berita::create(['judul' => $data['judul'], 'slug' => $this->uniqueSlug($data['judul']),
                'status' => 'berita_kecil', 'isi' => $data['isi'], 'thumbnail' => $path]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            report($e);
            return back()->withInput()->with('error', 'Gagal menyimpan berita. Silakan coba lagi.');
        }

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(NewsRequest $request, Berita $berita)
    {
        $data = $request->validated();
        $oldPath = $berita->thumbnail;
        $newPath = null;
        if ($request->hasFile('thumbnail')) {
            try { $newPath = $request->file('thumbnail')->store('berita', 'public'); }
            catch (\Throwable $e) { report($e); return back()->withInput()->with('error', 'Gagal mengunggah gambar. Data lama tetap tersimpan.'); }
            if (! $newPath) return back()->withInput()->with('error', 'Gagal mengunggah gambar. Data lama tetap tersimpan.');
        }
        try {
            $berita->update(['judul' => $data['judul'], 'slug' => $this->uniqueSlug($data['judul'], $berita->id),
                'isi' => $data['isi'], 'thumbnail' => $newPath ?? $oldPath]);
        } catch (\Throwable $e) {
            if ($newPath) Storage::disk('public')->delete($newPath);
            report($e);
            return back()->withInput()->with('error', 'Gagal menyimpan berita. Data lama tetap tersimpan.');
        }
        if ($newPath) $this->deleteUnused($oldPath);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diubah.');
    }

    public function destroy(Berita $berita)
    {
        $path = $berita->thumbnail;
        try { $berita->delete(); }
        catch (\Throwable $e) { report($e); return back()->with('error', 'Berita gagal dihapus.'); }
        $this->deleteUnused($path);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $except = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $number = 2;
        while (Berita::where('slug', $slug)->when($except, fn ($q) => $q->where('id', '!=', $except))->exists()) {
            $slug = $base.'-'.$number++;
        }
        return $slug;
    }

    private function deleteUnused(?string $path): void
    {
        if ($path && str_starts_with($path, 'berita/')
            && ! Berita::where('thumbnail', $path)->exists()
            && ! Galeri::where('foto', $path)->exists()
            && ! Tentang::where('gambar1', $path)->orWhere('gambar2', $path)->exists())
            Storage::disk('public')->delete($path);
    }
}
