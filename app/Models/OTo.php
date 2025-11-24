<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OTo extends Model
{
    use HasFactory;
     public $timestamps = false;
    protected $primaryKey = 'MaOto';
    protected $table = 'oto';
    public function Loaioto(){
        return $this->belongsTo(LoaiOTo::class, 'MaLoaiOTo','MaLoaiOTo');

    }
    protected $fillable = ['MaOto','TenOto', 'MoTa', 'HangSanXuat', 'MaLoaiOTo'];
}
