<?php

namespace App\Http\Controllers\admin\hr;

use App\Http\Controllers\Controller;
use App\Models\ManagementCategories as ModelsManagementCategories;
use App\Models\Managements;
use Illuminate\Http\Request;
use Response;

class ManagementCategories extends Controller
{
    public function index($managements_id)
    {
        $management = Managements::find($managements_id);
        $cats = ModelsManagementCategories::where('main_management_id',$managements_id)->orderBy('id', 'asc')->paginate(25);
        return view('AdminPanel.hr.managements.cats.index', [
            'active' => 'الأقسام',
            'title' => trans('common.sections'),
            'cats' => $cats,
            'management' => $management,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.sections')
                ]
            ]
        ]);
    }

    public function store(Request $request, $managements_id)
    {
        if (!userCan('managements_create')) {
            return redirect()->back()
                ->with('faild', trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);
        $data['main_management_id'] = $managements_id;

        $management = ModelsManagementCategories::create($data);
        if ($management) {
            return redirect()->back()
                ->with('success', trans('common.successMessageText'));
        } else {
            return redirect()->back()
                ->with('faild', trans('common.faildMessageText'));
        }
    }


    public function update(Request $request, $managements_id , $id)
    {
       // dd($id);
        if (!userCan('managements_edit')) {
            return redirect()->back()
                ->with('faild', trans('common.youAreNotAuthorized'));
        }
        $management = ModelsManagementCategories::find($id);
        $data = $request->except(['_token']);

        $update = ModelsManagementCategories::find($id)->update($data);
        if ($update) {
            return redirect()->back()
                ->with('success', trans('common.successMessageText'));
        } else {
            return redirect()->back()
                ->with('faild', trans('common.faildMessageText'));
        }
    }

    public function delete($managements_id, $id)
    {
        if (!userCan('managements_delete')) {
            return Response::json("false");
        }
        $management = ModelsManagementCategories::find($id);
       // dd($management);
        if ($management->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
