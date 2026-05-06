<?php

namespace App\Http\Requests;

use App\Models\Hospedaje;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHospedajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'direccion' => ['required', 'string', 'max:255'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:65535'],
            'tipo' => ['required', 'string', Rule::in([Hospedaje::TIPO_HOTEL, Hospedaje::TIPO_HOSTAL, Hospedaje::TIPO_CASA])],
        ];
    }
}
