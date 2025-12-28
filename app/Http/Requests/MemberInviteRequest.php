<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberInviteRequest extends FormRequest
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
            'role'         => ['required','in:'.implode(',', array_keys(config('app.roles')))],
        ];
    }


    public function attributes()
    {
        return [
            'name'      => strtolower(trans('cruds.member.fields.name')),
            'email'     => strtolower(trans('cruds.member.fields.email')),
            'role'     => strtolower(trans('cruds.member.fields.role')),
        ];
    }
}
