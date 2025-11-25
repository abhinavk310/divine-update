<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboardView()
    {
        return redirect()->route('admin.contact.list');
        return view('admin.dashboard');
    }
}

