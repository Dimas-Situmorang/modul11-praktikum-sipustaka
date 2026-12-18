<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['judul' => 'required|string|max:180', 'penulis' => 'required|string|max:120', 'penerbit' => 'required|string|max:120', 'tahun_terbit' => 'required|integer|min:1000|max:'.(date('Y') + 1), 'stok' => 'required|integer|min:0', 'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'];
    }
}
