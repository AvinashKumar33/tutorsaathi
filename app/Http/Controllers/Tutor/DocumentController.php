<?php

namespace App\Http\Controllers\Tutor;

use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Models\TutorDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $profile = $request->user()->tutorProfile()->firstOrFail();
        $this->authorize('manageDocuments', $profile);

        $validated = $request->validate([
            'type' => ['required', Rule::enum(DocumentType::class)],
            // Private verification docs: PDF or images only, capped at 4 MB.
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ]);

        $file = $request->file('file');
        $path = $file->store('tutor-documents', 'local');   // storage/app/private/tutor-documents

        $profile->documents()->create([
            'type' => $validated['type'],
            'original_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with('status', 'document-uploaded');
    }

    public function download(Request $request, TutorDocument $document): StreamedResponse
    {
        $this->authorize('manageDocuments', $document->tutorProfile);

        abort_unless(Storage::disk('local')->exists($document->path), 404);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    public function destroy(Request $request, TutorDocument $document): RedirectResponse
    {
        $this->authorize('manageDocuments', $document->tutorProfile);

        Storage::disk('local')->delete($document->path);
        $document->delete();

        return back()->with('status', 'document-deleted');
    }
}
