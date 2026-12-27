<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::query()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'news' => new News,
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title']);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        News::create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($data['title'] !== $news->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $news->id);
        }

        $oldImage = null;

        if ($request->hasFile('image')) {
            $oldImage = $news->image;
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $news->update($data);
        $this->deleteImage($oldImage);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $image = $news->image;
        $news->delete();
        $this->deleteImage($image);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);

        if ($base === '') {
            $base = 'berita';
        }

        $slug = $base;
        $counter = 2;

        while (News::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function storeImage(UploadedFile $file): string
    {
        return Storage::disk(config('filesystems.uploads_disk'))->putFile('news', $file);
    }

    private function deleteImage(?string $image): void
    {
        if (filled($image) && ! Str::startsWith($image, ['http://', 'https://', '/', 'images/'])) {
            Storage::disk(config('filesystems.uploads_disk'))->delete($image);
        }
    }
}
