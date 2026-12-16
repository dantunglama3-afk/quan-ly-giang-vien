<?php

namespace App\Http\Controllers;

use App\Models\GiangVien;
use Illuminate\Http\Request;

class GiangVienController extends Controller
{
    /**
     * Hiển thị danh sách giảng viên, 10 người mỗi trang
     */
    public function index()
    {
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            ->orderBy('ma_gv')
            ->paginate(10);

        return view('giangvien.index', compact('giangViens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Hiển thị hồ sơ giảng viên
     * Route model binding: Laravel tự tìm GiangVien theo {giangvien} trên URL, không có thì trả về 404
     */
    public function show(GiangVien $giangvien)
    {
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);

        return view('giangvien.show', compact('giangVien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}