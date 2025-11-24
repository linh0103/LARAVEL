<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaiOTo extends Model
{
    use HasFactory;
    protected $table = 'loaioto';
    protected $primaryKey = 'MaLoaiOto';
    public $timestamps = false;
}
