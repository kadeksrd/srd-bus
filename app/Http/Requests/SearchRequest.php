<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'asal'        => ['required', 'exists:cities,slug'],
            'tujuan'      => ['required', 'exists:cities,slug', 'different:asal'],
            'tanggal'     => ['required', 'date', 'after_or_equal:today'],
            'penumpang'   => ['required', 'integer', 'min:1', 'max:' . config('sipetik.booking.max_passengers')],
        ];
    }

    public function messages(): array
    {
        return [
            'asal.required'        => 'Kota asal wajib dipilih.',
            'asal.exists'          => 'Kota asal tidak ditemukan.',
            'tujuan.required'      => 'Kota tujuan wajib dipilih.',
            'tujuan.exists'        => 'Kota tujuan tidak ditemukan.',
            'tujuan.different'     => 'Kota tujuan tidak boleh sama dengan kota asal.',
            'tanggal.required'     => 'Tanggal keberangkatan wajib dipilih.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'penumpang.required'   => 'Jumlah penumpang wajib diisi.',
            'penumpang.min'        => 'Minimal 1 penumpang.',
            'penumpang.max'        => 'Maksimal ' . config('sipetik.booking.max_passengers') . ' penumpang.',
        ];
    }
}
