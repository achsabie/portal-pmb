<?php

namespace App\Http\Controllers;

use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        $latestNews = News::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        $latestAnnouncements = Announcement::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('id')->take(4)->get();
        $studyProgramCount = StudyProgram::query()->count();

        $facilities = Facility::query()->orderBy('id')->take(3)->get();
        $facilityCount = Facility::query()->count();

        $totalQuota = (int) AdmissionPath::query()->where('is_published', true)->sum('quota');

        return view('home', [
            'settings' => $settings,
            'latestNews' => $latestNews,
            'latestAnnouncements' => $latestAnnouncements,
            'studyPrograms' => $studyPrograms,
            'studyProgramCount' => $studyProgramCount,
            'facilities' => $facilities,
            'facilityCount' => $facilityCount,
            'totalQuota' => $totalQuota,
        ]);
    }
}
