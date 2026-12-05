<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorefilmeRequest extends FormRequest
{
    public function authorize(): bool
    {
        if( Auth::user() == null)
            return false;
        if( ! Auth::user()->isAdmin )
            return false;

        return true;
    }

/**
 *  @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
 */

public function rules(): array
{
    return [
    'nome' => 'required|max:210',
    'for_id' => 'required',
    ];
}

public function messages(): array
{
     return [
     'nome.required' => 'Coloque o nome do formato, por favor.',
     'nome.max' => 'Que formato estranho... Limite de 210 carateres ultrapassado.',
     'for_id.required' => 'Coloque o id do formato, por favor.',
     ];
}
}
