<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->withCount('inquiries')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.create', [
            'studyProgram' => new StudyProgram,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);

        StudyProgram::create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', [
            'studyProgram' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();

        if ($data['name'] !== $studyProgram->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $studyProgram->id);
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        if ($studyProgram->inquiries()->exists()) {
            return redirect()
                ->route('admin.study-programs.index')
                ->with('error', 'Program studi "'.$studyProgram->name.'" tidak dapat dihapus karena sudah dipilih peminat.');
        }

        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);

        if ($base === '') {
            $base = 'program-studi';
        }

        $slug = $base;
        $counter = 2;

        while (StudyProgram::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
