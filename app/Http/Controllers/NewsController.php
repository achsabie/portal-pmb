<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::query()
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

        return view('news.index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function show(News $news): View
    {
        $relatedNews = News::query()
            ->whereKeyNot($news->getKey())
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
