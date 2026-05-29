<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FATestController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/FontAwesomeTest');
    }

    public function checkSweet(Request $request)
    {
        if($request->type == 'success') {
            return back()->with('success', 'This is a success message!');
        } elseif($request->type == 'error') {
            return back()->with('error', 'This is an error message!');
        } elseif($request->type == 'warning') {
            return back()->with('warning', 'This is a warning message!');
        } else {
            return back()->with('info', 'This is an info message!');
        }
    }

}
