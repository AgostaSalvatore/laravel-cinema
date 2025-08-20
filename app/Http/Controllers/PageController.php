<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $cinemas = Cinema::all();
        return view('welcome', compact('cinemas'));
    }
}
