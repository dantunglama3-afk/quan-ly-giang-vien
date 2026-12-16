<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Hiển thị trang giới thiệu hệ thống
    public function about()
    {
        return view('about');
    }
}