<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class These extends Model
{
    use HasFactory;
    protected $table = 'theses';
    protected $primaryKey = 'id';
    protected $fillable = [
        'title',
        'student_id',
        'program',
        'supervisor',
        'abstract',
        'submission_date',
        'defense_date',
    ];
    
    public function sinhvien(){
        return $this->belongsTo(SinhVien::class, 'student_id', 'id');
    }
}

