<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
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

    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Inquiry::create([
            'admission_path_id' => $data['admission_path_id'],
            'study_program_id' => $data['study_program_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'school' => $data['school'],
            'message' => $data['message'] ?? null,
            'status' => Inquiry::STATUS_NEW,
        ]);

        return redirect()
            ->route('inquiries.create')
            ->with('success', 'Formulir minat berhasil dikirim. Tim admisi kami akan menghubungi Anda melalui WhatsApp atau email.');
    }
}
