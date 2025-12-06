<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanPham extends Model
{
    protected $table = 'sanpham';
    protected $primaryKey = 'MaSP';
    public $timestamps = false; // Bảng gốc không có created_at, updated_at

    // Các trường được phép gán dữ liệu
    protected $fillable = ['MaSP', 'TenSP', 'MoTa', 'GiaBan', 'HinhAnh', 'MaKho'];
}