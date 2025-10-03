<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboardContrller extends Controller
{
    public function adminDashboard()
    {
      return view('admin.dashboard'); 
    }
}
