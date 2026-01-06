<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }

    public function indexV2()
    {
        return view('dashboard.index-v2');
    }

    public function projects()
    {
        return view('projects.index');
    }

    public function projectsV2()
    {
        return view('projects.index-v2');
    }

    public function ecommerce()
    {
        return view('ecommerce.index');
    }

    public function ecommerceV2()
    {
        return view('ecommerce.index-v2');
    }

    public function userProfile()
    {
        return view('user.profile');
    }
}
