<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['lesson_id', 'name', 'description'];

    // ... keep existing lesson(), files(), videos(), audios(), exams(), foreignLinks() methods ...
    public function lesson() { return $this->belongsTo(Lesson::class); }
    public function files() { return $this->hasMany(File::class); }
    public function videos() { return $this->hasMany(Video::class); }
    public function audios() { return $this->hasMany(Audio::class); }
    public function exams() { return $this->hasMany(Exam::class); }
    public function foreignLinks() { return $this->hasMany(ForeignLink::class); }

    // Corrected Relationships
    public function ourVideos()
    {
        return $this->hasMany(Video::class)->where('type', 'our_videos');
    }

    public function lectureVideos()
    {
        return $this->hasMany(Video::class)->where('type', 'lectures_videos');
    }

    public function otherVideos() // Corrected
    {
        return $this->hasMany(Video::class)->where('type', 'other_videos'); // Corrected
    }
}