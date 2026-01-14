<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardsController extends Controller
{
    public function index(){
        $user = Auth::user();

        if($user->role === 'admin'){
            return view('admins.index');
        }

        return view('dashboard');
    }
}
