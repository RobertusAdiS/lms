<?php

namespace App\Http\Controllers;

use App\Http\Requests\GradeSubmissionRequest;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeController extends Controller
{
    /**
     * List the enrolled students and their submissions for the assignment.
     */
    public function index(Assignment $assignment): View
    {
        $this->authorize('view', $assignment);

        $students = $assignment->classroom->students()
            ->with(['submissions' => fn ($query) => $query->where('assignment_id', $assignment->id)])
            ->orderBy('name')
            ->get();

        return view('submissions.index', [
            'assignment' => $assignment,
            'students' => $students,
        ]);
    }

    /**
     * Show a submission and the grading form.
     */
    public function show(Submission $submission): View
    {
        $this->authorize('view', $submission);

        return view('submissions.show', [
            'submission' => $submission,
        ]);
    }

    /**
     * Save the score and feedback for a submission.
     */
    public function update(GradeSubmissionRequest $request, Submission $submission): RedirectResponse
    {
        $submission->update([
            'score' => $request->validated('score'),
            'feedback' => $request->validated('feedback'),
            'graded_at' => now(),
        ]);

        return redirect()
            ->route('grades.index', $submission->assignment)
            ->with('status', 'Submission graded.');
    }
}
