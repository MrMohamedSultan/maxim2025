<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAccountTreeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'account_name'    => 'required',
            'accountType'    => 'required',
            'account_code'    => 'nullable|unique:account_trees',
        ];
    }
    public function messages()
    {
        return [
            'account_name.required' => 'برجاء إدخال إسم الحساب',
            'account_code.required' => 'برجاء إدخال كود الحساب ',
            'accountType.required' => 'برجاء اختر طبيعة الحساب ',
            'account_code.unique' => 'هذا الكود مستخدم من قبل',
        ];
    }
}
