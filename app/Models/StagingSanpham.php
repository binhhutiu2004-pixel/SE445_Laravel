<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StagingSanpham extends Model
{
    protected $table = 'staging_sanpham';
    public $timestamps = false;
    protected $fillable = ['routing_key', 'payload', 'original_msg', 'reason'];
    protected $casts = [
        'payload' => 'array', // Tự động chuyển JSON sang Array
    ];
}