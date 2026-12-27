<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function create(Request $request): View
    {
        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        $openPaths = AdmissionPath::query()
            ->where('is_published', true)
            ->orderBy('closes_at')
            ->get()
            ->filter(fn (AdmissionPath $path): bool => $path->status === AdmissionPath::STATUS_OPEN)
            ->values();

        $selectedPathId = null;
        $requestedSlug = (string) $request->query('jalur', '');

        if ($requestedSlug !== '') {
            $selectedPathId = $openPaths->firstWhere('slug', $requestedSlug)?->id;
        }

        return view('inquiries.create', [
            'studyPrograms' => $studyPrograms,
            'openPaths' => $openPaths,
            'selectedPathId' => $selectedPathId,
        ]);
    }
}
