<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function MainDashboard()
    {
        $data['TopName']  = "Dashboard";
        $data['PageName'] = "Dashboard";

        return view('Pages.index');
    }
}
