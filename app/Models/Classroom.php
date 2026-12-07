<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    protected $fillable = [
        'leader_id',
        'name',
        'ab',
        'description',
        'school',
        'academic_year',
        'color',
        'code',
        'approval_required',
    ];

    protected $casts = [
        'approval_required' => 'boolean',
    ];

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_members')
            ->withPivot(['role', 'joined_at']);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('category', 'tugas')->latest();
    }

    public function groupTasks(): HasMany
    {
        return $this->hasMany(Task::class)->where('category', 'kelompok')->orderBy('mapel');
    }

    public function allTasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class)->latest();
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class)->orderBy('hari')->orderBy('mulai');
    }

    public function pendingInvites(): HasMany
    {
        return $this->hasMany(PendingInvite::class)->latest('sent_at');
    }

    public function scopeForUser(Builder $query, User $user, string $mode = 'diikuti'): Builder
    {
        return $query
            ->whereHas('members', fn (Builder $q) => $q->where('users.id', $user->id))
            ->when(
                $mode === 'dikelola',
                fn (Builder $q) => $q->where('leader_id', $user->id),
                fn (Builder $q) => $q->where('leader_id', '!=', $user->id)
            )
            ->withCount('members')
            ->with('leader');
    }
}
