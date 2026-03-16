<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
     protected $table = 'danh_muc'; // tên bảng trên csdl 

    protected $fillable = [
        'id',
        'ten_danh_muc' // tên trường dũ liệu muốn lấy ra 
    ];
}
