<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorefilmeRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (Auth::user() == null) {
            return false;
        }

        if (! Auth::user()->isAdmin) {
            return false;
        }

        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome' => 'required|max:210',
            'desc' => 'required|max:255',
            'form' => 'required',
            'preco' => 'required|max:5',
            'img' => 'required|mimes:jpeg,jpg,png|max:500',
            'edi' => 'required|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Coloque o nome do filme, por favor.',
            'nome.max' => '...eu não acho que exista algum filme com um nome tão longo... Limite de 210 carateres ultrapassado.',
            'desc.required' => 'Coloque a descrição do filme, por favor.',
            'desc.max' => 'Calma lá, por favor! Limite de 255 carateres ultrapassado.',
            'form.required' => 'Coloque o formato do filme, por favor, que isto não é streaming.',
            'preco.required' => 'Coloque o preço do filme, por favor.',
            'preco.max' => 'Limite de 5 carateres ultrapassado.',
            'img.required' => 'Coloque a imagem do filme, por favor.',
            'img.mimes' => 'Somente jpeg, jpg ou png, por favor.',
            'img.max' => 'Limite de 500 KB ultrapassado',
            'edi.required' => 'Coloque a editora do filme, por favor.',
            'edi.max' => 'Limite de 100 carateres ultrapassado.',
        ];
    }
}
