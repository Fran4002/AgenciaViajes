<?php

namespace App\Http\Requests;

use App\Models\Viaje;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreViajeRequest extends FormRequest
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
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', User::ROLE_USER)],
            'transporte_id' => ['required', 'integer', 'exists:transportes,id'],
            'destino_id' => ['required', 'integer', 'exists:destinos,id'],
            'hospedaje_id' => ['required', 'integer', 'exists:hospedajes,id'],
            'inicio' => ['required', 'date'],
            'fin' => ['required', 'date', 'after_or_equal:inicio'],
            'tipo' => ['required', 'string', Rule::in([Viaje::TIPO_NORMAL, Viaje::TIPO_REDONDO])],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ];
    }
}
