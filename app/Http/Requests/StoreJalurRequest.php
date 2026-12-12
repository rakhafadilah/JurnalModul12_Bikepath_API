<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJalurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'titik_awal' => 'required|string|max:255',
            'titik_akhir' => 'required|string|max:255',
            'jarak_km' => 'required|numeric|min:0.1|max:9999',
            'tingkat_kesulitan' => 'required|in:Mudah,Sedang,Sulit',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jalur wajib diisi.',
            'kota.required' => 'Kota wajib diisi.',
            'titik_awal.required' => 'Titik awal wajib diisi.',
            'titik_akhir.required' => 'Titik akhir wajib diisi.',
            'jarak_km.required' => 'Jarak wajib diisi.',
            'jarak_km.numeric' => 'Jarak harus berupa angka.',
            'jarak_km.min' => 'Jarak minimal 0,1 km.',
            'tingkat_kesulitan.required' => 'Tingkat kesulitan wajib dipilih.',
            'tingkat_kesulitan.in' => 'Tingkat kesulitan harus Mudah, Sedang, atau Sulit.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
