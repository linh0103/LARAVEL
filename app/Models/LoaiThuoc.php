<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaiThuoc extends Model
{
    use HasFactory;
    protected $table = 'loaithuoc';
    protected $primaryKey = 'MaLoaiThuoc';
    public $timestamps = false;
}
