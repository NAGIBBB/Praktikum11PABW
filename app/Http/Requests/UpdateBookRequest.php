<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['sometimes', 'required', 'string', 'max:200'],
            'penulis' => ['sometimes', 'required', 'string', 'max:150'],
            'penerbit' => ['sometimes', 'required', 'string', 'max:150'],
            'tahun_terbit' => ['sometimes', 'required', 'integer'],
            'stok' => ['sometimes', 'required', 'integer'],
            'cover' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
        ];
    }

    public function messages(): array
    {
        return [
            'cover.max' => 'Ukuran cover maksimal 2 MB.',
            'cover.mimes' => 'Cover harus berformat jpg, jpeg, atau png.',
            'cover.uploaded' => 'Cover gagal diunggah, periksa ukuran file.',
        ];
    }
}
