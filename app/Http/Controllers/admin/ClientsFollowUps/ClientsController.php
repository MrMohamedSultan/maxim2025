<?php

namespace App\Http\Controllers\admin\ClientsFollowUps;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Clients\CreateClient;
use App\Http\Requests\Clients\EditClient;
use App\Models\Clients;
use App\Models\User;
use App\Models\AccountTree;
use Response;
use Carbon\Carbon;

class ClientsController extends Controller
{
    public function index()
    {
        if (!userCan('clients_view') && !userCan('clients_view_branch') && !userCan('clients_view_team') && !userCan('clients_view_mine_only')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $clients = Clients::orderBy('id','desc')->where('status','current');
        if (!userCan('clients_view')) {
            if (!userCan('clients_view_branch')) {
                if (!userCan('clients_view_team')) {
                    $teamMembers = [];
                    $teamMembers[] = auth()->user()->id;
                    $myTeam = User::where('status','Active')->where('leader',auth()->user()->id)->get();
                    foreach ($myTeam as $myTeamKey => $myTeamV) {
                        $teamMembers[] = $myTeamV['id'];
                    }
                    $clients = $clients->whereIn('UID',$teamMembers);
                } else {
                    $clients = $clients->where('UID',auth()->user()->id);
                }
            } else {
                $clients = $clients->where('branch_id',auth()->user()->branch_id);
            }
        } else {
            //filter by client
            if (isset($_GET['client_id'])) {
                if ($_GET['client_id'] != 'all') {
                    $clients = $clients->where('client_id',$_GET['client_id']);
                }
            }
            //filter by agent
            if (isset($_GET['AgentID'])) {
                if ($_GET['AgentID'] != 'all') {
                    $clients = $clients->where('UID',$_GET['AgentID']);
                }
            }
        }
        //filter by cellphone
        if (isset($_GET['cellphone'])) {
            if ($_GET['cellphone'] != '') {
                $clients = $clients->where('cellphone',$_GET['cellphone']);
            }
        }
        //filter by status
        if (isset($_GET['status'])) {
            if ($_GET['status'] != 'all') {
                $clients = $clients->where('status',$_GET['status']);
            }
        }
        //filter by time
        if (isset($_GET['time'])) {
            if ($_GET['time'] == 'today') {
                $clients = $clients->whereDate('created_at', Carbon::today());
            }
            if ($_GET['time'] == 'month') {
                $clients = $clients->whereMonth('created_at', Carbon::now());
            }
        }
        //filter by Name
        if (isset($_GET['Name'])) {
            if ($_GET['Name'] != '') {
                $clients = $clients->where('Name','like','%'.$_GET['Name'].'%');
            }
        }
        $clients = $clients->paginate(25);
        return view('AdminPanel.clients.index',[
            'active' => 'clients',
            'title' => trans('common.clients'),
            'clients' => $clients->appends($_GET),
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.clients')
                ]
            ]
        ]);
    }
    public function possibleClients()
    {
        if (!userCan('clients_view') && !userCan('clients_view_possible_clients') && !userCan('clients_view_branch') && !userCan('clients_view_mine_only')) {
            return redirect()->route('admin.index')
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $clients = Clients::where('status','!=','current');
        //if not allowed to view all just return his client employees
        if (!userCan('clients_view')) {
            if (!userCan('clients_view_branch')) {
                if (!userCan('clients_view_team')) {
                    $teamMembers = [];
                    $teamMembers[] = auth()->user()->id;
                    $myTeam = User::where('status','Active')->where('leader',auth()->user()->id)->get();
                    foreach ($myTeam as $myTeamKey => $myTeamV) {
                        $teamMembers[] = $myTeamV['id'];
                    }
                    $clients = $clients->whereIn('UID',$teamMembers);
                } else {
                    $clients = $clients->where('UID',auth()->user()->id);
                }
            } else {
                $clients = $clients->where('branch_id',auth()->user()->branch_id);
            }
        } else {
            //filter by client
            if (isset($_GET['client_id'])) {
                if ($_GET['client_id'] != 'all') {
                    $clients = $clients->where('client_id',$_GET['client_id']);
                }
            }
            //filter by agent
            if (isset($_GET['employee'])) {
                if ($_GET['employee'] != 'all' && $_GET['employee'] != '') {
                    $clients = $clients->where('UID',$_GET['employee']);
                }
            }
        }
        //filter by Name
        if (isset($_GET['Name'])) {
            if ($_GET['Name'] != '') {
                $clients = $clients->where('Name','like','%'.$_GET['Name'].'%');
            }
        }
        //filter by cellphone
        if (isset($_GET['cellphone'])) {
            if ($_GET['cellphone'] != '') {
                $clients = $clients->where('cellphone',$_GET['cellphone']);
            }
        }
        //filter by status
        if (isset($_GET['status'])) {
            if ($_GET['status'] != 'all') {
                $clients = $clients->where('status',$_GET['status']);
            }
        }
        //filter by time
        if (isset($_GET['month'])) {
            if ($_GET['month'] != 'all') {
                $clients = $clients->whereMonth('updated_at', $_GET['month']);
            }
        } else {
            $clients = $clients->whereMonth('updated_at', date('m'));
        }
        //filter by time
        if (isset($_GET['year'])) {
            if ($_GET['year'] != 'all') {
                $clients = $clients->whereYear('updated_at', $_GET['year']);
            }
        } else {
            $clients = $clients->whereYear('updated_at', date('Y'));
        }

        $clients = $clients->orderBy('updated_at','desc')->paginate(25);
        return view('AdminPanel.clients.possibleClients',[
            'active' => 'possibleClients',
            'title' => trans('common.possibleClients'),
            'clients' => $clients->appends($_GET),
            'breadcrumbs' => [
                [
                    'url' => '',
                    'text' => trans('common.possibleClients')
                ]
            ]
        ]);
    }

    public function changeAgent(Request $request)
    {
        $this->validate($request, [
            'clients' => 'required'
        ]);
        foreach ($request['clients'] as $key => $client) {
            $client_data = Clients::find($client);
            $old_agent_id = $client_data->UID;
            $update = $client_data->update([
                'UID' => $request['AgentID']
            ]);
            $agent = User::find($request['AgentID']);
            if ($agent) {
                $notificationData = [
                    'type' => 'change_agent',
                    'old_agent_id' => $old_agent_id,
                    'text' => 'قام: '.auth()->user()->name.' بنقل العميل ('.$client_data->Name.') إلى قائمة عملاءك',
                    'route' => route('admin.possibleClients')
                ];
                // $agent->notify(new \App\Notifications\ClientStatus($notificationData));
            }
        }
        return redirect()->back()
                        ->with('success',trans('common.successMessageText'));
    }



    public function store(CreateClient $request)
    {
        if (!userCan('clients_create')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);
        // $data['UID'] = auth()->user()->id;

        $client = Clients::create($data);
        if ($client) {

            // $new_account = AccountTree::create([
            //     'mainAcc_id' => 25,
            //     'account_name' => $client->Name,
            //     'accountType' => 'Credit',
            //     'linked_id' => $client->id,
            //     'type' => 'clients'
            // ]);
            $agent = User::find($request['UID']);
            if ($agent) {
                $notificationData = [
                    'type' => 'change_agent',
                    'text' => 'قام: '.auth()->user()->name.' بتسجيل العميل ('.$client->Name.') في قائمة عملاءك',
                    'route' => route('admin.possibleClients')
                ];
                // $agent->notify(new \App\Notifications\ClientStatus($notificationData));
            }
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function storeExcelClient(Request $request)
    {
        $this->validate($request, [
            'excel' => 'required'
        ]);
        $branch_id = auth()->user()->branch_id;
        $user_id = auth()->user()->id;
        if (isset($request->branch_id)) {
            if ($request->branch_id != 'all') {
                $branch_id = $request->branch_id;
            }
        }
        if (isset($request->user_id)) {
            $user_id = $request->user_id;
        }
        Excel::import(new ClientsImport($branch_id,$user_id), request()->excel('File'));

        $request->session()->put('PopSuccess', trans('Site.SavedSuccessfully'));
        return back();
    }

    public function update(EditClient $request, $id)
    {
        if (!userCan('clients_edit')) {
            return redirect()->back()
                                ->with('faild',trans('common.youAreNotAuthorized'));
        }
        $data = $request->except(['_token']);

        $update = Clients::find($id)->update($data);
        if ($update) {
            return redirect()->back()
                            ->with('success',trans('common.successMessageText'));
        } else {
            return redirect()->back()
                            ->with('faild',trans('common.faildMessageText'));
        }

    }

    public function delete($id)
    {
        if (!userCan('clients_delete')) {
            return Response::json("false");
        }
        $client = Clients::find($id);
        if ($client->delete()) {
            return Response::json($id);
        }
        return Response::json("false");
    }
}
