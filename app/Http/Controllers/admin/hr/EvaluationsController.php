<?php

namespace App\Http\Controllers\admin\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jobs;
use App\Models\EmployeesEvaluationsItemsSections;
use App\Models\EmployeesEvaluationsItems;
use Response;

class EvaluationsController extends Controller
{

    public function sections_index($id)
    {
        if (!userCan('evaluations_sections_view')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        $evaluationSections = EmployeesEvaluationsItemsSections::where('job_id',$id)->orderBy('id','asc')->paginate(25);
        $job = Jobs::find($id);
        return view('AdminPanel.hr.jobs.evaluations.index',[
            'active' => 'evaluations',
            'title' => 'نموذج التقييم',
            'job' => $job,
            'sections' => $evaluationSections,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'نموذج التقييم'
                ]
            ]
        ]);
    }



    public function sections_store(Request $request, $job_id)
    {
        if (!userCan('evaluations_sections_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);
        $data['job_id'] = $job_id;

        $section = EmployeesEvaluationsItemsSections::create($data);
        if ($section) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function sections_update(Request $request, $job_id, $section_id)
    {
        if (!userCan('evaluations_sections_edit')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $section = EmployeesEvaluationsItemsSections::find($section_id);
        $data = $request->except(['_token']);

        $update = EmployeesEvaluationsItemsSections::find($section_id)->update($data);
        if ($update) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function sections_delete($job_id, $section_id)
    {
        if (!userCan('evaluations_sections_delete')) {
            return Response::json("false");
        }
        $section = EmployeesEvaluationsItemsSections::find($section_id);
        if ($section->delete()) {
            return Response::json($section_id);
        }
        return Response::json("false");
    }



    public function index($job_id, $section_id)
    {
        if (!userCan('evaluations_items_view')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        $section = EmployeesEvaluationsItemsSections::find($section_id);
        $job = Jobs::find($job_id);
        $items = EmployeesEvaluationsItems::where('section_id',$section_id)->orderBy('id','asc')->paginate(25);
        return view('AdminPanel.hr.jobs.evaluations.items.index',[
            'active' => 'evaluations',
            'title' => 'نموذج التقييم',
            'items' => $items,
            'section' => $section,
            'job' => $job,
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => 'نموذج التقييم لوظيفة: '.$job->name
                ],
                [
                    'url' => '',
                    'text' => 'اسئلة القسم: '.$section->title
                ]
            ]
        ]);
    }



    public function store(Request $request, $job_id, $section_id)
    {
        if (!userCan('evaluations_items_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);
        $data['job_id'] = $job_id;
        $data['section_id'] = $section_id;

        $section = EmployeesEvaluationsItems::create($data);
        if ($section) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function update(Request $request, $job_id, $section_id, $item_id)
    {
        if (!userCan('evaluations_items_edit')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $section = EmployeesEvaluationsItems::find($item_id);
        $data = $request->except(['_token']);

        $update = EmployeesEvaluationsItems::find($item_id)->update($data);
        if ($update) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function delete($job_id, $section_id, $item_id)
    {
        if (!userCan('evaluations_items_delete')) {
            return Response::json("false");
        }
        $section = EmployeesEvaluationsItems::find($item_id);
        if ($section->delete()) {
            return Response::json($item_id);
        }
        return Response::json("false");
    }
}
