<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $this->merge(collect($this->only(['subject', 'nama', 'email', 'isi']))
            ->map(fn ($value) => is_string($value) ? trim($value) : $value)->all());
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'min:3', 'max:150', 'regex:/\S/u'],
            'nama' => ['required', 'string', 'min:2', 'max:100', 'regex:/\A[\pL\pM]+(?:[\pL\pM\s\x{2019}\x{02BC}\x{0027}\.\-]*[\pL\pM\.])?\z/u'],
            'email' => ['required', 'email:rfc', 'max:254'],
            'isi' => ['required', 'string', 'min:10', 'max:5000', 'regex:/\S/u'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.', 'string' => ':attribute tidak valid.', 'min' => ':attribute terlalu singkat.',
            'max' => ':attribute terlalu panjang.', 'nama.regex' => 'Nama hanya boleh berisi huruf dan tanda baca nama.',
            'email.email' => 'Alamat email tidak valid.', 'subject.regex' => 'Subjek wajib diisi.',
            'isi.regex' => 'Pesan wajib diisi.',
        ];
    }

    public function attributes(): array
    {
        return ['subject' => 'Subjek', 'nama' => 'Nama', 'email' => 'Email', 'isi' => 'Pesan'];
    }
}
