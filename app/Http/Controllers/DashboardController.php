<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }

    public function create()
    {

    }
}
