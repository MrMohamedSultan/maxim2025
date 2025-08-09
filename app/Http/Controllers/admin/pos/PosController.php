<?php

namespace App\Http\Controllers\admin\pos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PosController extends Controller
{
    //
    public function index()
    {
        return view('AdminPanel.pos.index',[
            'active' => '',
            'title' => 'pos'
        ]);
    }
}
