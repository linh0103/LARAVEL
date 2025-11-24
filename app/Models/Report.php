<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $table = 'reports';
    protected $primaryKey = 'id';
    protected $fillable = [
        'location_id',
        'reporter_name',
        'issue_description',
        'status',
       
    ];
    
    public function location(){
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }
}
