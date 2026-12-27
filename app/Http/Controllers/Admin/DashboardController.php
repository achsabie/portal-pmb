<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $totalPaths = AdmissionPath::query()->count();
        $newInquiries = Inquiry::query()
            ->where('status', Inquiry::STATUS_NEW)
            ->count();
        $totalNews = News::query()->count();

        $latestPaths = $request->user()->isAdmin()
            ? AdmissionPath::query()
                ->withCount('inquiries')
                ->orderByDesc('id')
                ->take(5)
                ->get()
            : collect();

        return view('admin.dashboard', [
            'totalPaths' => $totalPaths,
            'newInquiries' => $newInquiries,
            'totalNews' => $totalNews,
            'latestPaths' => $latestPaths,
        ]);
    }
}
