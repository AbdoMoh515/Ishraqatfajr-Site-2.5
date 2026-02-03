<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    use HasFactory;
    protected $guarded = []; // يجعل كل الحقول fillable بشكل تلقائي

    public function course(){
        return $this->belongsTo(related: Course::class);
    }
}
