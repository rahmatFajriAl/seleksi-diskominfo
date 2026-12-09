<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dilakukan di controller lewat Policy
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', Rule::in(['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug'])],
            'deskripsi' => ['required', 'string', 'min:20'],
            'target_tanggal' => ['required', 'date', 'after_or_equal:today'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'], // 2048 KB = 2 MB
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute harus berupa tanggal.',
            'after_or_equal' => ':attribute tidak boleh sebelum hari ini.',
            'mimes' => 'Lampiran harus berupa file PDF, JPG, atau PNG.',
            'max.file' => 'Ukuran lampiran maksimal 2 MB.',
            'file' => 'Lampiran harus berupa file.',
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'Judul',
            'jenis' => 'Jenis permintaan',
            'deskripsi' => 'Deskripsi kebutuhan',
            'target_tanggal' => 'Target tanggal',
            'lampiran' => 'Lampiran',
        ];
    }
}
