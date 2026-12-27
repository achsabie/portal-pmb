<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        return view('study-programs.index', [
            'studyPrograms' => $studyPrograms,
        ]);
    }
}
