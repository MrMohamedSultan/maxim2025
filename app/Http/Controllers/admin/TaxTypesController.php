<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaxTypes;
use Illuminate\Support\Facades\Validator;

class TaxTypesController extends Controller
{
    public function index()
    {
        $taxTypes = TaxTypes::orderBy('id', 'asc')->paginate(25);
        return view('AdminPanel.tax_types.index', [
            'title' => 'أنواع الضرائب',
            'active' => 'TaxTypes',
            'taxTypes' => $taxTypes,
            'breadcrumbs' => [
                [
                    'url' => url('/tax-types'),
                    'text' => 'أنواع الضرائب'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'value' => 'required|numeric',
        ];
        $error_messages = [
            'name.required' => 'يجب إدخال اسم نوع الضريبة.',
            'value.required' => 'يجب إدخال قيمة الضريبة.',
            'value.numeric' => 'قيمة الضريبة يجب أن تكون رقمية.',
        ];
        $validator = Validator::make($request->all(), $rules, $error_messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $taxType = TaxTypes::create([
            'name' => $request->name,
            'value' => $request->value,
        ]);

        if ($taxType) {
            return redirect()->route('admin.tax_types.index')->with([
                'success' => 'نوع الضريبة created successfully.',
                'title' => '',
                'active' => 'TaxTypes',
            ]);
        }

        return redirect()->back()->with(['failed' => 'Operation failed, please contact technical support.']);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required',
            'value' => 'required|numeric',
        ];
        $error_messages = [
            'name.required' => 'يجب إدخال اسم نوع الضريبة.',
            'value.required' => 'يجب إدخال قيمة الضريبة.',
            'value.numeric' => 'قيمة الضريبة يجب أن تكون رقمية.',
        ];
        $validator = Validator::make($request->all(), $rules, $error_messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $taxType = TaxTypes::findOrFail($id);
        $taxType->update([
            'name' => $request->name,
            'value' => $request->value,
        ]);

        if ($taxType) {
            return redirect()->route('admin.tax_types.index')->with([
                'success' => 'نوع الضريبة updated successfully.'
            ]);
        }

        return redirect()->back()->with(['failed' => 'Operation failed, please contact technical support.']);
    }

    public function delete($id)
    {
        $taxType = TaxTypes::find($id);
        if ($taxType->delete()) {
            return response()->json($id);
        }
        return response()->json("false");
    }
}
