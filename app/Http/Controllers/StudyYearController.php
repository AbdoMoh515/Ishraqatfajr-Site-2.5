<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyYear;


class StudyYearController extends Controller
{
    public function getByFaculty($facultyId)
{
    $years = StudyYear::where('faculty_id', $facultyId)->get();
    return response()->json($years);
}
}
