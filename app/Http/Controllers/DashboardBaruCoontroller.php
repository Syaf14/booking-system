<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardBaruCoontroller extends Controller
{
    public function index_baru()
    {
        return view('dashboard_baru.index');
    }
}
