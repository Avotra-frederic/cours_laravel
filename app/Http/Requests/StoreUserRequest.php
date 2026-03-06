<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "username" => "required|min:3",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8"
        ];
    }


    public function messages()
    {
        return [
            "required"=>"le champ :attribute est  requis",
            "unique:users,email"=>"l'adresse email existe déjà!",
            "min:4" =>"tss lty tss!"
        ];
    }

    public function attributes()
    {
        return [
            "username"=>"Nom d'utilisateur",
            "password" =>"Mot de passe"
        ];
    }
}
