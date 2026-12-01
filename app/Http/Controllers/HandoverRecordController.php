<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HandoverRecordController extends Controller
{
    public function index(): View
    {
        return view('handovers.index');
    }
}
