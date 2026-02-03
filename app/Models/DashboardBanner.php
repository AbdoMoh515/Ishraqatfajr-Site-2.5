<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'title',
        'description',
        'faculty_id',
        'study_year_id',
        'is_default',
    ];

    /**
     * Get the faculty that owns the banner.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the study year that owns the banner.
     */
    public function studyYear()
    {
        return $this->belongsTo(StudyYear::class);
    }
}
