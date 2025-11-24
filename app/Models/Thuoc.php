<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thuoc extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $primaryKey = 'MaThuoc';
    protected $table = 'thuoc';
    public function Loaithuoc(){
        return $this->belongsTo(LoaiThuoc::class, 'MaLoaiThuoc','MaLoaiThuoc');

    }
    protected $fillable = ['MaThuoc','TenThuoc', 'NgaySX', 'NhomDuongTinh', 'MoTa', 'MaLoaiThuoc'];
}
