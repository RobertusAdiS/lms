<?php

namespace App\Http\Controllers;

use App\Http\Requests\JoinClassroomRequest;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;

class ClassroomJoinController extends Controller
{
    /**
     * Join a classroom using its join code.
     */
    public function store(JoinClassroomRequest $request): RedirectResponse
    {
        $classroom = Classroom::where('join_code', $request->validated('join_code'))->firstOrFail();

        $classroom->students()->syncWithoutDetaching([$request->user()->id]);

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('status', 'You have joined the classroom.');
    }
}
