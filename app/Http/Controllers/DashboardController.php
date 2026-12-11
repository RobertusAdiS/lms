<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the role-aware dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $classrooms = $user->isTeacher()
            ? $user->teachingClassrooms()->withCount('students')->latest()->get()
            : $user->enrolledClassrooms()->withCount('students')->latest()->get();

        $needingGrading = new Collection;
        $upcomingAssignments = new Collection;
        $overdueAssignments = new Collection;

        if ($user->isTeacher()) {
            $needingGrading = Submission::query()
                ->whereNotNull('submitted_at')
                ->whereNull('graded_at')
                ->whereHas('assignment.classroom', fn ($query) => $query->where('teacher_id', $user->id))
                ->with(['assignment.classroom', 'student'])
                ->latest('submitted_at')
                ->get();
        } else {
            $assignments = Assignment::query()
                ->whereIn('classroom_id', $classrooms->pluck('id'))
                ->with(['classroom', 'submissions' => fn ($query) => $query->where('student_id', $user->id)])
                ->orderBy('due_at')
                ->get();

            $upcomingAssignments = $assignments
                ->filter(fn (Assignment $assignment) => ! $assignment->isPastDue()
                    && ! ($assignment->submissions->first()?->isGraded() ?? false))
                ->values();

            $overdueAssignments = $assignments
                ->filter(fn (Assignment $assignment) => $assignment->isPastDue()
                    && $assignment->submissions->isEmpty())
                ->values();
        }

        return view('dashboard', [
            'classrooms' => $classrooms,
            'needingGrading' => $needingGrading,
            'upcomingAssignments' => $upcomingAssignments,
            'overdueAssignments' => $overdueAssignments,
        ]);
    }
}
