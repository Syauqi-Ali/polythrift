<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // dd($this->all());
        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('product_categories', 'title')->ignore($this->route('product_category'))],
            'icon' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'type' => ['required', 'in:atasan,bawahan'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama kategori wajib diisi.',
            'title.unique' => 'Nama kategori sudah digunakan.',
            'icon.image' => 'File harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat JPEG, PNG, JPG, atau WEBP.',
            'icon.max' => 'Ukuran icon maksimal 2 MB.',
            'type.required' => 'Tipe kategori wajib dipilih.',
        ];
    }
}
