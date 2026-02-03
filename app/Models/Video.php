<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;
    protected $guarded = []; // يجعل كل الحقول fillable بشكل تلقائي
    public function module(){
        return $this->belongsTo(Module::class);
    }
}
