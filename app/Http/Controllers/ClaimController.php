<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ClaimController extends Controller
{
    public function index(): View
    {
        return view('claims.index');
    }
}
