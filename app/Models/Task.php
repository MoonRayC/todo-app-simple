<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Task extends Model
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
        'title',
        'objective',
        'description',
        'creator_id',
        'project_id',
        'is_completed',
    ];

    /**
     * Automatically generate a UUID when creating a new task.
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Each task belongs to a user.
     */
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
