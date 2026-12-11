<?php

namespace App\Models;

use Database\Factories\ClassroomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['teacher_id', 'name', 'description', 'join_code'])]
class Classroom extends Model
{
    /** @use HasFactory<ClassroomFactory> */
    use HasFactory;

    /**
     * The teacher who owns the classroom.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * The students enrolled in the classroom.
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * The materials posted in the classroom.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    /**
     * The assignments posted in the classroom.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /**
     * Generate a unique six-character join code.
     */
    public static function generateJoinCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (static::query()->where('join_code', $code)->exists());

        return $code;
    }

    /**
     * Delete every uploaded file in the classroom.
     *
     * Call this before deleting the classroom. Database cascades remove the
     * materials and assignments without firing Eloquent events, so their
     * files must be removed explicitly first.
     */
    public function deleteFiles(): void
    {
        $this->materials()->get()->each(fn (Material $material) => $material->deleteFile());
        $this->assignments()->get()->each(fn (Assignment $assignment) => $assignment->deleteFiles());
    }
}
