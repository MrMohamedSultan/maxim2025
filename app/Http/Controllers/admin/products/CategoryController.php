<?php

namespace App\Http\Controllers\admin\products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Response;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::orderBy('id','asc')->paginate(25);
        return view('AdminPanel.categories.index', [
            'title' => 'إدارة أقسام المنتجات',
            'active' => 'Categories',
            'categories' => $categories,
            'breadcrumbs' => [
                [
                    'url' => url('/categories'),
                    'text' => 'إدارة أقسام المنتجات'
                ]
            ],
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
        ];
        $error_messages =[
            'name.required' => 'برجاء ادخال إسم القسم',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $category = Category::create([
            'name' => $request->name,
            'isRent' => isset($request->isRent) ? 'yes' : 'no',
            'isSale' => isset($request->isSale) ? 'yes' : 'no',
            'isSize' => isset($request->isSize) ? 'yes' : 'no',
        ]);
        if ($category) {
            return redirect()->route('admin.categories.index')->with([
                'success'=>'تم إنشاء القسم بنجاح',
                'title' => '',
                'active' => 'Categories',
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required',
        ];
        $error_messages =[
            'name.required' => 'برجاء ادخال إسم القسم',
        ];
        $validator = Validator::make($request->all(), $rules , $error_messages);
        if ($validator ->fails()){
            return redirect()->back()->withErrors($validator)->withInput($request->all());
        }

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'isRent' => isset($request->isRent) ? 'yes' : 'no',
            'isSale' => isset($request->isSale) ? 'yes' : 'no',
            'isSize' => isset($request->isSize) ? 'yes' : 'no',
        ]);
        if($category){
            return redirect()->route('admin.categories.index')->with([
                'success'=>'تم تعديل القسم بنجاح'
            ]);
        }
        return redirect()->back()->with(['failed'=>'لم تتم العملية بنجاح يرجى التواصل مع الدعم الفنى بخصوص ذلك!']);
    }

    public function delete($id)
    {
        if (!userCan('Categories_delete')) {
            return Response::json("false");
        }
        $Category = Category::find($id);
        $Category->products()->delete();
        if ($Category->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
