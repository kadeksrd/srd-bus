<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $passengerCount = count($this->input('passengers', []));

        return [
            // Kontak pemesan
            'contact.name'      => ['required', 'string', 'max:100'],
            'contact.phone'     => ['required', 'string', 'max:20'],
            'contact.email'     => ['required', 'email', 'max:100'],
            'contact.whatsapp'  => ['nullable', 'string', 'max:20'],

            // Titik naik & turun
            'boarding_point_id' => ['required', 'exists:boarding_points,id'],
            'drop_point_id'     => ['required', 'exists:drop_points,id'],

            // Data penumpang
            'passengers'                    => ['required', 'array', 'min:1', 'max:6'],
            'passengers.*.name'             => ['required', 'string', 'max:100'],
            'passengers.*.gender'           => ['required', 'in:male,female'],
            'passengers.*.id_type'          => ['required', 'in:ktp,sim,passport,kk'],
            'passengers.*.id_number'        => ['nullable', 'string', 'max:30'],
            'passengers.*.seat_number'      => ['required', 'string', 'max:10'],
            'passengers.*.passenger_type'   => ['required', 'in:adult,child'],
            'passengers.*.birth_date'       => ['nullable', 'date', 'before:today'],
            'passengers.*.phone'            => ['nullable', 'string', 'max:20'],

            // Promo
            'promo_code'        => ['nullable', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'contact.name.required'     => 'Nama pemesan wajib diisi.',
            'contact.phone.required'    => 'Nomor telepon pemesan wajib diisi.',
            'contact.email.required'    => 'Email pemesan wajib diisi.',
            'contact.email.email'       => 'Format email tidak valid.',
            'boarding_point_id.required'=> 'Titik naik wajib dipilih.',
            'boarding_point_id.exists'  => 'Titik naik tidak valid.',
            'drop_point_id.required'    => 'Titik turun wajib dipilih.',
            'passengers.required'       => 'Data penumpang wajib diisi.',
            'passengers.*.name.required'=> 'Nama penumpang wajib diisi.',
            'passengers.*.gender.required' => 'Jenis kelamin penumpang wajib dipilih.',
        ];
    }
}
