<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitedSection extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'course_id',
        'section_id',
        'section_type',
        'model_name',
        'data_id'
    ];
        public function user(){
    return $this->belongsTo(User::class);
}
}
