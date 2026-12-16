<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Hiển thị trang Tổng quan
    public function index()
    {
        return view('home');
    }
}