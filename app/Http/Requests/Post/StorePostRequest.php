<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            "title"=>"required|min:4",
            "description"=>"required",
            "details"=>"required",
            "file" =>"required|file|mimes:png,jpg,jepg"

        ];
    }

    public function messages()
    {
        return [
            'required'=>"le champ :attribut est requis",
            "mimes:png,jpg,jepg"=>"Format de fichier invalid!"
        ];
    }

    public function attributes()
    {
        return [
            "title"=>"titre",
        ];
    }
}
