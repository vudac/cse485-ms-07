<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Số liệu giả theo yêu cầu CORE của đề bài
        $stats = [
            'categories' => 3,
            'products' => 8,
            'inventory_value' => 41380000,
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function about()
    {
        return view('admin.about');
    }
    public function flashDemo()
    {
        return redirect()->route('admin.dashboard')->with('success', 'Layout OK — san sang Migration');
    }
}
