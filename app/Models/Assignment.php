<?php

namespace App\Models;

use Database\Factories\AssignmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['classroom_id', 'title', 'instructions', 'due_at', 'attachment_path', 'max_score'])]
class Assignment extends Model
{
    /** @use HasFactory<AssignmentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'max_score' => 'integer',
        ];
    }

    /**
     * The classroom the assignment belongs to.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * The submissions for the assignment.
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Determine whether the assignment deadline has passed.
     */
    public function isPastDue(): bool
    {
        return now()->greaterThan($this->due_at);
    }

    /**
     * Delete the assignment attachment and every submission file.
     *
     * Call this before deleting the assignment. Database cascades remove
     * the submission rows without firing Eloquent events, so their files
     * must be removed explicitly first.
     */
    public function deleteFiles(): void
    {
        if ($this->attachment_path) {
            Storage::disk('public')->delete($this->attachment_path);
        }

        $this->submissions()->get()->each(fn (Submission $submission) => $submission->deleteFile());
    }
}
