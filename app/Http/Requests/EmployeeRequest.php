<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nip'  => 'required|string|max:7',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'join_date' => 'required|date'
        ];
    }

    public function messages()
    {
        return [
            'name' => 'Nama lengkap wajib diisi',
            'nip'  => 'Nip wajib diisi',
            'position' => 'Jabatan wajib diisi',
            'salary' => 'Gaji pokok wajib diisi',
            'join_date' => 'Tanggal bergabung wajib diisi'
        ];
    }
}
