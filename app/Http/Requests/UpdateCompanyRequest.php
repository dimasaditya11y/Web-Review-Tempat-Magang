<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies', 'name')->ignore($this->route('company')),
            ],
            'city'        => ['required', 'string', 'max:255'],
            'website'     => ['nullable', 'url', 'max:255'],
            'description' => ['required', 'string', 'min:15'],
            'is_verified' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori bidang perusahaan wajib dipilih.',
            'category_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'name.required'        => 'Nama perusahaan wajib diisi.',
            'name.unique'          => 'Nama perusahaan tersebut sudah digunakan perusahaan lain.',
            'city.required'        => 'Kota lokasi perusahaan wajib diisi.',
            'website.url'          => 'Format website harus berupa URL valid (contoh: https://perusahaan.com).',
            'description.required' => 'Deskripsi perusahaan wajib diisi.',
            'description.min'      => 'Deskripsi perusahaan minimal 15 karakter.',
        ];
    }
}