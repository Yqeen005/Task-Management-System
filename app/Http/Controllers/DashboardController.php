<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect('/admin/dashboard'),
            'manager' => redirect('/manager/dashboard'),
            'employee' => redirect('/employee/dashboard'),
            default => abort(403),
        };
    }
}