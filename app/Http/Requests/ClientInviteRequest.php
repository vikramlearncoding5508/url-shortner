<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientInviteRequest extends FormRequest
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
            'name'          => ['required', 'regex:/^[\p{Devanagari}a-zA-Z\s]+$/u', 'string', 'max:255'],
            'email'         => ['required','email','regex:/^(?!.*[\/]).+@(?!.*[\/]).+\.(?!.*[\/]).+$/i','unique:users,email,NULL,id,deleted_at,NULL'],
        ];
    }


    public function attributes()
    {
        return [
            'name'      => strtolower(trans('cruds.client.fields.name')),
            'email'     => strtolower(trans('cruds.client.fields.email')),
        ];
    }
}
