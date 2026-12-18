<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['judul' => 'sometimes|required|string|max:180', 'penulis' => 'sometimes|required|string|max:120', 'penerbit' => 'sometimes|required|string|max:120', 'tahun_terbit' => 'sometimes|required|integer|min:1000|max:'.(date('Y') + 1), 'stok' => 'sometimes|required|integer|min:0', 'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', 'remove_cover' => 'sometimes|boolean'];
    }
}
