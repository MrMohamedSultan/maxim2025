<?php

namespace App\Http\Controllers\admin\hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jobs;
use App\Models\EmployeesEvaluationsItemsSections;
use App\Models\EmployeesEvaluationsItems;
use App\Models\EmployeesEvaluations;
use App\Models\EmployeesEvaluationsResults;
use App\Models\User;
use Response;

class EmployeesEvaluationsController extends Controller
{

    public function index($user_id)
    {
        if (!userCan('employees_evaluations_view')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }

        $user = User::find($user_id);
        if ($user->employmentProfile == '') {
            return redirect()->back()
                                ->with('faild','يرجى انشاء الملف الوظيفي أولاً');
        }
        if ($user->employmentProfile->job == '') {
            return redirect()->back()
                                ->with('faild','يرجى تحديد وظيفة الموظف لتتمكن من تقييمه');
        }
        $evaluations = $user->employeeEvaluations;
        return view('AdminPanel.hr.employees_evaluations.index',[
            'active' => 'evaluations',
            'title' => 'تقييمات الموظف',
            'user' => $user,
            'evaluations' => $evaluations,
            'breadcrumbs' => [
                [
                    'url' => route('admin.adminUsers'),
                    'text' => 'الموظفين'
                ],
                [
                    'url' => '',
                    'text' => 'تقييمات: '.$user->name
                ]
            ]
        ]);
    }



    public function store(Request $request, $user_id)
    {
        if (!userCan('employees_evaluations_create') && !userCan('employees_team_evaluations_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $user = User::find($user_id);

        $date = explode("-", $request['for_month']);
        //check if has evaluation in the same month and year
        if ($user->employeeEvaluations()->where('for_month',$date[1])->where('for_year',$date[0])->first() != '') {
            return redirect()->back()->with('faild','لقد قمت بتقديم تقييم لنفس الموظف لنفس الفترة المختارة من قبل');
        }

        $data = $request->except(['_token','items']);
        $data['job_id'] = $user->employmentProfile->job->id;
        $data['employee_id'] = $user_id;
        $data['for_month'] = $date[1];
        $data['for_year'] = $date[0];
        $data['user_id'] = auth()->user()->id;

        $evaluation = EmployeesEvaluations::create($data);
        if ($evaluation) {
            foreach ($request['items'] as $key => $value) {
                $item_details = EmployeesEvaluationsItems::find($key);
                $item = [
                    'job_id' => $user->employmentProfile->job->id,
                    'evaluation_id' => $evaluation->id,
                    'section_id' => $item_details->section_id,
                    'item_id' => $key,
                    'evaluation' => $value,
                    'employee_id' => $user_id,
                    'user_id' => auth()->user()->id
                ];
                $evaluation_item = EmployeesEvaluationsResults::create($item);
            }
        }
        if ($evaluation_item) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function update(Request $request, $job_id, $section_id, $item_id)
    {
        if (!userCan('employees_evaluations_edit')) {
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

    public function delete($user_id, $evaluation_id)
    {
        if (!userCan('employees_evaluations_delete')) {
            return Response::json("false");
        }
        $evaluation = EmployeesEvaluations::find($evaluation_id);
        if ($evaluation->results()->count() > 0) {
            $evaluation->results()->delete();
        }
        if ($evaluation->delete()) {
            return Response::json($evaluation_id);
        }
        return Response::json("false");
    }
}
