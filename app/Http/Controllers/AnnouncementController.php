<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $announcements = Announcement::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $term = '%'.$search.'%';
                    $query->where('title', 'like', $term)
                        ->orWhere('body', 'like', $term);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(7)
            ->withQueryString();

        return view('announcements.index', [
            'announcements' => $announcements,
            'search' => $search,
        ]);
    }

    public function show(Announcement $announcement): View
    {
        $relatedAnnouncements = Announcement::query()
            ->whereKeyNot($announcement->getKey())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('announcements.show', [
            'announcement' => $announcement,
            'relatedAnnouncements' => $relatedAnnouncements,
        ]);
    }
}
