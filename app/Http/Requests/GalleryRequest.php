<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:galeri_besar,galeri_kecil'],
            'foto' => [$this->route('galeri')?->foto ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return ['required' => ':attribute wajib diisi.', 'status.in' => 'Jenis galeri tidak valid.',
            'image' => 'File harus berupa gambar.', 'mimes' => 'Gunakan JPG, PNG, WebP, atau GIF.',
            'max' => 'Ukuran gambar maksimal 5 MB.'];
    }

    public function attributes(): array { return ['status' => 'Jenis galeri', 'foto' => 'Foto']; }
}
