<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignLink extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'module_id',
        'title',
        'url',
        'description',
    ];

    /**
     * Get the module that owns the ForeignLink.
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
