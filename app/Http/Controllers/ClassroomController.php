<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClassroomRequest;
use App\Http\Requests\UpdateClassroomRequest;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    /**
     * List the classrooms for the current user.
     *
     * Teachers see the classes they teach; students see the classes they joined.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Classroom::class);

        $user = $request->user();

        $classrooms = $user->isTeacher()
            ? $user->teachingClassrooms()->withCount('students')->latest()->get()
            : $user->enrolledClassrooms()->withCount('students')->latest()->get();

        return view('classrooms.index', [
            'classrooms' => $classrooms,
        ]);
    }

    /**
     * Show the form for creating a new classroom.
     */
    public function create(): View
    {
        $this->authorize('create', Classroom::class);

        return view('classrooms.create');
    }

    /**
     * Store a newly created classroom.
     */
    public function store(StoreClassroomRequest $request): RedirectResponse
    {
        $classroom = $request->user()->teachingClassrooms()->create([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'join_code' => Classroom::generateJoinCode(),
        ]);

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('status', 'Classroom created.');
    }

    /**
     * Display the classroom with its materials and assignments.
     */
    public function show(Classroom $classroom): View
    {
        $this->authorize('view', $classroom);

        $classroom->loadCount('students');
        $classroom->load(['materials' => fn ($query) => $query->latest(), 'assignments' => fn ($query) => $query->latest()]);

        return view('classrooms.show', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Show the form for editing the classroom.
     */
    public function edit(Classroom $classroom): View
    {
        $this->authorize('update', $classroom);

        return view('classrooms.edit', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Update the classroom.
     */
    public function update(UpdateClassroomRequest $request, Classroom $classroom): RedirectResponse
    {
        $classroom->update($request->validated());

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('status', 'Classroom updated.');
    }

    /**
     * Delete the classroom.
     */
    public function destroy(Classroom $classroom): RedirectResponse
    {
        $this->authorize('delete', $classroom);

        $classroom->deleteFiles();
        $classroom->delete();

        return redirect()
            ->route('classrooms.index')
            ->with('status', 'Classroom deleted.');
    }
}
