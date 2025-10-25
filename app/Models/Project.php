<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    /**
     * Disable auto-incrementing because we're using UUIDs.
     */
    public $incrementing = false;

    /**
     * UUIDs are stored as strings, not integers.
     */
    protected $keyType = 'string';

    /**
     * Mass-assignable fields.
     */
    protected $fillable = [
        'owner_id',
        'team_id',
        'title',
        'description',
        'client',
        'budget',
        'budget_currency',
        'deadline',
        'is_completed',
        'on_hold',
        'tag',
        'tag_color',
        'completed_at'
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
        'is_visible' => 'boolean',
        'is_completed' => 'boolean',
        'budget' => 'decimal:2',
    ];

    /**
     * Automatically generate a UUID when creating a new project.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Each project belongs to an owner.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Each project can have many tasks.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    /**
     * Each project belongs to a team.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Scope to search projects by title or description.
     */
    public function scopeSearch($query, $searchTerm = null)
    {
        if ($searchTerm) {
            $query->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                    ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }
        return $query;
    }

    public function scopeOnHold($query)
    {
        return $query->where('on_hold', false);
    }

    public function scopeForAuthenticatedUser($query)
    {
        $userId = Auth::id();

        return $query->where('user_id', $userId)
            ->orWhereHas('team.members', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
    }

    public function scopeSortByCreatedAt($direction = 'asc')
    {
        return $this->orderBy('created_at', $direction);
    }
}
