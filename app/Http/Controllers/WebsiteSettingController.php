<?php

namespace App\Http\Controllers;

use App\Models\WebsiteSetting;
use App\Models\NavbarItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        $setting = WebsiteSetting::firstOrCreate([], $this->defaultData());
        $navbarItems = NavbarItem::orderBy('urutan')->get();

        return view('admin.setting-website.edit', compact('setting', 'navbarItems'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'judul_website' => 'required|max:100',
            'judul_footer' => 'required|max:100',
            'deskripsi_footer' => 'nullable',
            'copyright' => 'required|max:255',
            'navbar' => 'required|array|min:1',
            'navbar.*.nama' => 'required|max:50',
            'navbar.*.url' => ['required', 'string', 'max:255', 'regex:/\A(?:\/(?!\/)[^\s]*|https:\/\/[^\s]+)\z/i'],
        ], ['navbar.*.url.regex' => 'Tautan menu harus berupa path lokal atau URL HTTPS.']);

        $setting = WebsiteSetting::firstOrCreate([], $this->defaultData());

        DB::transaction(function () use ($setting, $data) {
            $setting->update([
                'judul_website' => $data['judul_website'],
                'judul_footer' => $data['judul_footer'],
                'deskripsi_footer' => $data['deskripsi_footer'] ?? null,
                'copyright' => $data['copyright'],
            ]);

            NavbarItem::query()->delete();

            foreach ($data['navbar'] as $urutan => $item) {
                NavbarItem::create([
                    'nama' => $item['nama'],
                    'url' => $item['url'],
                    'urutan' => $urutan + 1,
                ]);
            }
        });

        return redirect()->route('admin.setting-website.edit')
            ->with('success', 'Setting website berhasil diperbarui.');
    }

    private function defaultData(): array
    {
        return [
            'judul_website' => 'Tasty Food',
            'judul_footer' => 'Tasty Food',
            'deskripsi_footer' => 'Tasty Food menghadirkan beragam informasi kuliner dan hidangan pilihan.',
            'copyright' => 'Copyright © 2026 Tasty Food. All rights reserved.',
        ];
    }
}
