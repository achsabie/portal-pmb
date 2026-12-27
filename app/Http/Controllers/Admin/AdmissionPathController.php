<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdmissionPathRequest;
use App\Models\AdmissionPath;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class AdmissionPathController extends Controller
{
    public function index(): View
    {
        $paths = AdmissionPath::query()
            ->withCount('inquiries')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admission-paths.index', [
            'paths' => $paths,
        ]);
    }

    public function create(): View
    {
        return view('admin.admission-paths.create', [
            'admissionPath' => new AdmissionPath,
        ]);
    }

    public function store(AdmissionPathRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_published'] = $request->boolean('is_published');

        AdmissionPath::create($data);

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil ditambahkan.');
    }

    public function edit(AdmissionPath $admissionPath): View
    {
        return view('admin.admission-paths.edit', [
            'admissionPath' => $admissionPath,
        ]);
    }

    public function update(AdmissionPathRequest $request, AdmissionPath $admissionPath): RedirectResponse
    {
        $data = $request->validated();

        if ($data['name'] !== $admissionPath->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $admissionPath->id);
        }

        $data['is_published'] = $request->boolean('is_published');

        $admissionPath->update($data);

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil diperbarui.');
    }

    public function destroy(AdmissionPath $admissionPath): RedirectResponse
    {
        if ($admissionPath->inquiries()->exists()) {
            return redirect()
                ->route('admin.admission-paths.index')
                ->with('error', 'Jalur seleksi "'.$admissionPath->name.'" tidak dapat dihapus karena sudah memiliki peminat.');
        }

        $admissionPath->delete();

        return redirect()
            ->route('admin.admission-paths.index')
            ->with('success', 'Jalur seleksi berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);

        if ($base === '') {
            $base = 'jalur-seleksi';
        }

        $slug = $base;
        $counter = 2;

        while (AdmissionPath::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
