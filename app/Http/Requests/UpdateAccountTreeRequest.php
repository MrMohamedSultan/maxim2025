<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountTreeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function rules()
    {
        return [
            'account_name'    => 'required',
            // 'account_code' => 'required',
            'accountType'    => 'required',
            // 'account_code' => 'required|unique:account_trees,account_code,',

        ];
    }
    public function messages()
    {
        return [
            'account_name.required' => 'برجاء إدخال إسم شجرة الحسابات',
            'account_code.required' => 'برجاء إدخال كود شجرة الحسابات ',
            'accountType.required' => 'برجاء اختر طبيعة الحساب ',
            'account_code.unique' => 'هذا الكود مستخدم من قبل',
        ];
    }
}
