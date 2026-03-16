<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhMuc;
class StudentController extends Controller
{
    public function index() {
         $students = DanhMuc::all(); // lấy toàn bộ dữ liệu từ danh mục đổ ra
         return view('students.index', compact('students'));

    }
}
