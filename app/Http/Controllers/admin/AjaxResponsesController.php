<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Supplier;
use App\Models\Clients;
use Response;

class AjaxResponsesController extends Controller
{
    public function getAjaxData()
    {
        $data = [];
        if (!isset($_GET['type'])) {
            return $type;
        }

        $type = $_GET['type'];
        if ($type == 'productList') {
            foreach (getProductsList() as $key => $value) {
                $data[] = ['id' => $key, 'name' => $value];
            }
        }

        return Response::json($data);
    }
    public function getAjaxSafesList()
    {
        $data = [];
        if ($_GET['type'] == 'partener') {
            $parteners = Partner::orderBy('id','desc')->get();
            // return $parteners;
            foreach ($parteners as $key => $value) {
                if ($value->account('partner_account') != '') {
                    $data[] = [ 'id' => $value->account('partner_account')->id,'name' => $value->name];
                }
            }
        } elseif ($_GET['type'] == 'supplier') {
            $suppliers = Supplier::orderBy('id','desc')->get();
            foreach ($suppliers as $key => $value) {
                if ($value->account() != '') {
                    $data[] = ['id' => $value->account()->id,'name' => $value->CompanyName.' ('.$value->OwnerName.')'];
                }
            }
        } elseif ($_GET['type'] == 'client') {
            $Clients = Clients::orderBy('id','desc')->get();
            // return $Clients;
            foreach ($Clients as $key => $value) {
                $data[] = [ 'id' => $value->id,'name' => $value->Name];
            }
        } else {
            foreach (getAvailableSafesList($_GET['type']) as $key => $value) {
                $data[] = ['id' => $key, 'name' => $value];
            }
        }

        return Response::json($data);
    }
}
