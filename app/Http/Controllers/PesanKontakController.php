<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use Illuminate\Http\Request;

class PesanKontakController extends Controller
{
    public function index()
    {
        $pesan = PesanKontak::latest()->get();

        return view('admin.pesan.index', compact('pesan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|max:100',
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100',
            'isi' => 'required',
        ]);

        PesanKontak::create($data);

        return redirect()->route('kontak')->with('success', 'Pesan berhasil dikirim. Terima kasih sudah menghubungi kami.');
    }

    public function show(PesanKontak $pesan)
    {
        return view('admin.pesan.show', compact('pesan'));
    }

    public function destroy(PesanKontak $pesan)
    {
        try { $pesan->delete(); }
        catch (\Throwable $e) { report($e); return back()->with('error', 'Pesan gagal dihapus.'); }

        return redirect()->route('admin.pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
