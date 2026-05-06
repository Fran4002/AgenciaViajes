<?php

namespace App\Http\Requests;

use App\Models\Transporte;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTransporteRequest extends FormRequest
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
            'tipo' => ['required', 'string', Rule::in([Transporte::TIPO_CAMION_URBANO, Transporte::TIPO_AVION])],
            'placa' => ['required', 'string', 'max:255'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:65535'],
        ];
    }
}
