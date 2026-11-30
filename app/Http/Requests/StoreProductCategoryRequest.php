<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:product_categories,title'],
            'icon' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'type' => ['required', 'in:atasan,bawahan'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama kategori wajib diisi.',
            'title.unique' => 'Nama kategori sudah digunakan.',
            'icon.required' => 'Gambar kategori wajib diisi.',
            'icon.image' => 'File harus berupa gambar.',
            'type.required' => 'Tipe kategori wajib dipilih.',
        ];
    }
}
