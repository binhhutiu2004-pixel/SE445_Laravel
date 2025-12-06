<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhapHang extends Model
{
    protected $table = 'nhaphang';
    public $timestamps = false;
    protected $fillable = ['ma_nhap_hang', 'ngay_nhap', 'ma_sp', 'so_luong', 'don_gia', 'nha_cung_cap'];
}