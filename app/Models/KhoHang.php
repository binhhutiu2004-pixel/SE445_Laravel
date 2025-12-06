<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhoHang extends Model
{
    protected $table = 'khohang';
    protected $primaryKey = 'MaSP'; // Lưu ý: Trong SQL gốc bạn để MaSP là PK bảng khohang? 
    // Nếu logic đúng là MaKho, hãy sửa lại trong DB và ở đây là 'MaKho'
    // Dựa theo file sql: ALTER TABLE `khohang` ADD PRIMARY KEY (`MaSP`); -> Khá lạ, thường là MaKho. 
    // Tôi sẽ giả định theo code consumer cũ là MaKho.

    public $timestamps = false;
    protected $fillable = ['MaSP', 'SoLuong']; // Mapping theo DB cuahangdb11
}