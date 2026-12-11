<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssignmentRequest;
use App\Http\Requests\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Show the form for creating an assignment in the classroom.
     */
    public function create(Classroom $classroom): View
    {
        $this->authorize('create', [Assignment::class, $classroom]);

        return view('assignments.create', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Store a new assignment in the classroom.
     */
    public function store(StoreAssignmentRequest $request, Classroom $classroom): RedirectResponse
    {
        $assignment = $classroom->assignments()->create([
            'title' => $request->validated('title'),
            'instructions' => $request->validated('instructions'),
            'due_at' => $request->validated('due_at'),
            'max_score' => $request->validated('max_score'),
            'attachment_path' => $request->file('attachment')?->store('assignments', 'public'),
        ]);

        return redirect()
            ->route('assignments.show', [$classroom, $assignment])
            ->with('status', 'Assignment created.');
    }

    /**
     * Display the assignment. Students also see their own submission.
     */
    public function show(Classroom $classroom, Assignment $assignment): View
    {
        $this->authorize('view', $assignment);

        $submission = null;

        if (auth()->user()->isStudent()) {
            $submission = $assignment->submissions()
                ->where('student_id', auth()->id())
                ->first();
        }

        return view('assignments.show', [
            'classroom' => $classroom,
            'assignment' => $assignment,
            'submission' => $submission,
        ]);
    }

    /**
     * Show the form for editing the assignment.
     */
    public function edit(Classroom $classroom, Assignment $assignment): View
    {
        $this->authorize('update', $assignment);

        return view('assignments.edit', [
            'classroom' => $classroom,
            'assignment' => $assignment,
        ]);
    }

    /**
     * Update the assignment.
     */
    public function update(UpdateAssignmentRequest $request, Classroom $classroom, Assignment $assignment): RedirectResponse
    {
        $assignment->fill([
            'title' => $request->validated('title'),
            'instructions' => $request->validated('instructions'),
            'due_at' => $request->validated('due_at'),
            'max_score' => $request->validated('max_score'),
        ]);

        if ($request->hasFile('attachment')) {
            if ($assignment->attachment_path) {
                Storage::disk('public')->delete($assignment->attachment_path);
            }

            $assignment->attachment_path = $request->file('attachment')->store('assignments', 'public');
        }

        $assignment->save();

        return redirect()
            ->route('assignments.show', [$classroom, $assignment])
            ->with('status', 'Assignment updated.');
    }

    /**
     * Delete the assignment and its attachment.
     */
    public function destroy(Classroom $classroom, Assignment $assignment): RedirectResponse
    {
        $this->authorize('delete', $assignment);

        if ($assignment->attachment_path) {
            Storage::disk('public')->delete($assignment->attachment_path);
        }

        $assignment->delete();

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('status', 'Assignment deleted.');
    }
}
