<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAktivitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'jalur_sepeda_id' => 'required|integer|exists:jalur_sepeda,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'durasi_menit' => 'required|integer|min:1|max:1440',
            'jarak_km' => 'required|numeric|min:0.01|max:9999',
            'catatan' => 'nullable|string|max:1000',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul aktivitas wajib diisi.',
            'jalur_sepeda_id.required' => 'Jalur sepeda wajib dipilih.',
            'jalur_sepeda_id.exists' => 'Jalur sepeda tidak ditemukan.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'durasi_menit.required' => 'Durasi wajib diisi.',
            'durasi_menit.integer' => 'Durasi harus berupa bilangan bulat (menit).',
            'durasi_menit.min' => 'Durasi minimal 1 menit.',
            'durasi_menit.max' => 'Durasi maksimal 1440 menit.',
            'jarak_km.required' => 'Jarak wajib diisi.',
            'jarak_km.numeric' => 'Jarak harus berupa angka.',
            'jarak_km.min' => 'Jarak minimal 0,01 km.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
            'bukti.mimes' => 'Bukti harus berformat JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
