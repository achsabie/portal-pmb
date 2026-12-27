<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateInquiryStatusRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $selectedPathId = $request->integer('admission_path_id');
        $selectedPathId = $selectedPathId > 0 ? $selectedPathId : null;

        $selectedStatus = (string) $request->query('status', '');

        if (! in_array($selectedStatus, Inquiry::STATUSES, true)) {
            $selectedStatus = '';
        }

        $inquiries = Inquiry::query()
            ->with(['admissionPath', 'studyProgram'])
            ->when($selectedPathId !== null, fn ($query) => $query->where('admission_path_id', $selectedPathId))
            ->when($selectedStatus !== '', fn ($query) => $query->where('status', $selectedStatus))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $paths = AdmissionPath::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'paths' => $paths,
            'selectedPathId' => $selectedPathId,
            'selectedStatus' => $selectedStatus,
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load(['admissionPath', 'studyProgram']);

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
        ]);
    }

    public function update(UpdateInquiryStatusRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update([
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->route('admin.inquiries.show', $inquiry)
            ->with('success', 'Status peminat berhasil diperbarui.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()
            ->route('admin.inquiries.index')
            ->with('success', 'Data peminat berhasil dihapus.');
    }
}
