<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::latest('id')->firstOrFail();

        return view('admin.kontak.index', compact('kontak'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'alamat' => 'required|string|max:2000',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'maps' => ['required', 'string', 'max:2000', 'regex:/\Ahttps:\/\/(?:www\.)?google\.com\/maps\/embed\?/i'],
        ], ['maps.regex' => 'Gunakan tautan embed Google Maps yang valid.']);

        $kontak = Kontak::latest('id')->firstOrFail();
        $kontak->update($data);

        return redirect()->route('admin.kontak.index')
            ->with('success', 'Data Kontak berhasil diperbarui.');
    }

    public function kontak()
    {
        $kontak = Kontak::latest('id')->first();

        return view('User.kontak', compact('kontak'));
    }
}
