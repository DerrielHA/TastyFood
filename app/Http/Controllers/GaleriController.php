<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Berita;
use App\Models\Tentang;
use App\Http\Requests\GalleryRequest;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function galeri()
    {
        $galeriBesar = Galeri::where('status', 'galeri_besar')->latest()->get();
        $galeriKecil = Galeri::where('status', 'galeri_kecil')->latest()->get();

        return view('User.galeri', compact('galeriBesar', 'galeriKecil'));
    }

    public function index()
    {
        $galeri = Galeri::latest()->get();

        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(GalleryRequest $request)
    {
        $data = $request->validated();
        try { $path = $request->file('foto')->store('galeri', 'public'); }
        catch (\Throwable $e) { report($e); return back()->withInput()->with('error', 'Gagal mengunggah foto. Silakan coba lagi.'); }
        if (! $path) return back()->withInput()->with('error', 'Gagal mengunggah foto.');
        try { Galeri::create(['status' => $data['status'], 'foto' => $path]); }
        catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            report($e);
            return back()->withInput()->with('error', 'Gagal menyimpan foto. Silakan coba lagi.');
        }

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function show(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(GalleryRequest $request, Galeri $galeri)
    {
        $data = $request->validated();
        $oldPath = $galeri->foto;
        $newPath = null;
        if ($request->hasFile('foto')) {
            try { $newPath = $request->file('foto')->store('galeri', 'public'); }
            catch (\Throwable $e) { report($e); return back()->withInput()->with('error', 'Gagal mengunggah foto. Data lama tetap tersimpan.'); }
            if (! $newPath) return back()->withInput()->with('error', 'Gagal mengunggah foto. Data lama tetap tersimpan.');
        }
        try { $galeri->update(['status' => $data['status'], 'foto' => $newPath ?? $oldPath]); }
        catch (\Throwable $e) {
            if ($newPath) Storage::disk('public')->delete($newPath);
            report($e);
            return back()->withInput()->with('error', 'Gagal menyimpan foto. Data lama tetap tersimpan.');
        }
        if ($newPath) $this->deleteUnused($oldPath);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        $path = $galeri->foto;
        try { $galeri->delete(); }
        catch (\Throwable $e) { report($e); return back()->with('error', 'Foto galeri gagal dihapus.'); }
        $this->deleteUnused($path);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function deleteUnused(?string $path): void
    {
        if ($path && str_starts_with($path, 'galeri/')
            && ! Galeri::where('foto', $path)->exists()
            && ! Berita::where('thumbnail', $path)->exists()
            && ! Tentang::where('gambar1', $path)->orWhere('gambar2', $path)->exists())
            Storage::disk('public')->delete($path);
    }
}
