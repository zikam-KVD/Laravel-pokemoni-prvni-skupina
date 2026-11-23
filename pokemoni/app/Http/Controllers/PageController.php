<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request; 

class PageController extends Controller
{
    public function showIndex() {
        return view('welcome');
    }

    public function showVideo(): View
    {
        return View("youtube");
    }
}
