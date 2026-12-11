<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Assignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Create or update the student's submission for the assignment.
     *
     * A resubmission before the due date replaces the content (and file
     * when a new one is uploaded) and clears any existing grade, so the
     * teacher always grades the latest work.
     */
    public function store(StoreSubmissionRequest $request, Assignment $assignment): RedirectResponse
    {
        if ($assignment->isPastDue()) {
            abort(403, 'This assignment is closed.');
        }

        $submission = $assignment->submissions()
            ->firstOrNew(['student_id' => $request->user()->id]);

        $submission->content = $request->validated('content');

        if ($request->hasFile('file')) {
            if ($submission->exists && $submission->file_path) {
                Storage::disk('public')->delete($submission->file_path);
            }

            $submission->file_path = $request->file('file')->store('submissions', 'public');
        }

        $submission->score = null;
        $submission->feedback = null;
        $submission->graded_at = null;
        $submission->submitted_at = now();
        $submission->save();

        return redirect()
            ->route('assignments.show', [$assignment->classroom, $assignment])
            ->with('status', 'Submission saved.');
    }
}
