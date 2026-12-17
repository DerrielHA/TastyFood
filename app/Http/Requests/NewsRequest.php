<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    protected function prepareForValidation(): void
    {
        foreach (['judul', 'isi'] as $field) {
            if (is_string($this->input($field))) $this->merge([$field => trim($this->input($field))]);
        }
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'min:3', 'max:255', 'regex:/\S/u'],
            'isi' => ['required', 'string', 'min:10', 'max:50000', 'regex:/\S/u'],
            'thumbnail' => [$this->route('berita')?->thumbnail ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return ['required' => ':attribute wajib diisi.', 'string' => ':attribute tidak valid.', 'min' => ':attribute terlalu singkat.',
            'max' => ':attribute terlalu panjang.', 'image' => 'File harus berupa gambar.',
            'mimes' => 'Gunakan JPG, PNG, WebP, atau GIF.', 'judul.regex' => 'Judul wajib diisi.', 'isi.regex' => 'Isi berita wajib diisi.'];
    }

    public function attributes(): array { return ['judul' => 'Judul', 'isi' => 'Isi berita', 'thumbnail' => 'Thumbnail']; }
}
