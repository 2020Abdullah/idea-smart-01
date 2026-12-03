<?php

namespace App\Http\Requests\Units;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitsRequest extends FormRequest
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
            'name' => [
                'required',
                Rule::unique('units')->ignore($this->id)
            ],
            'symbol' => [
                'required',
                Rule::unique('units')->ignore($this->id)
            ],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'يجب إدخال اسم الوحدة',
            'name.unique' => 'هذه الوحدة مستخدمة بالفعل',
            'symbol.required' => 'يجب إدخال رمز الوحدة',
            'symbol.unique' => 'رمز الوحدة مستخدم بالفعل',
        ];
    }
}
