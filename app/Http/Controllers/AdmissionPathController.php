<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdmissionPathController extends Controller
{
    public function index(Request $request): View
    {
        $now = now();
        $activeStatus = (string) $request->query('status', 'semua');

        if (! in_array($activeStatus, ['semua', 'dibuka', 'akan-dibuka', 'ditutup'], true)) {
            $activeStatus = 'semua';
        }

        $baseQuery = AdmissionPath::query()->where('is_published', true);

        $counts = [
            'semua' => (clone $baseQuery)->count(),
            'dibuka' => (clone $baseQuery)
                ->where('opens_at', '<=', $now)
                ->where('closes_at', '>=', $now)
                ->count(),
            'akan-dibuka' => (clone $baseQuery)
                ->where('opens_at', '>', $now)
                ->count(),
            'ditutup' => (clone $baseQuery)
                ->where('closes_at', '<', $now)
                ->count(),
        ];

        $query = clone $baseQuery;

        match ($activeStatus) {
            'dibuka' => $query->where('opens_at', '<=', $now)->where('closes_at', '>=', $now),
            'akan-dibuka' => $query->where('opens_at', '>', $now),
            'ditutup' => $query->where('closes_at', '<', $now),
            default => null,
        };

        $paths = $query
            ->orderByRaw('CASE WHEN closes_at < ? THEN 1 ELSE 0 END', [$now->toDateTimeString()])
            ->orderBy('closes_at')
            ->paginate(9)
            ->withQueryString();

        return view('admission-paths.index', [
            'paths' => $paths,
            'counts' => $counts,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function show(AdmissionPath $admissionPath): View
    {
        abort_unless($admissionPath->is_published, 404);

        $studyProgramCount = StudyProgram::query()->count();

        return view('admission-paths.show', [
            'admissionPath' => $admissionPath,
            'studyProgramCount' => $studyProgramCount,
        ]);
    }
}
