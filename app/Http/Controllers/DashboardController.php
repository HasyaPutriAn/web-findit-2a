<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $route = auth()->user()->role === 'admin'
            ? 'admin.dashboard'
            : 'student.dashboard';

        return redirect()->route($route);
    }
}
