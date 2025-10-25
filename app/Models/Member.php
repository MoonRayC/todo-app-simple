<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Member extends Model
{
    use HasFactory;

    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'team_id',
        'user_id',
        'role',
        'is_visible',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            $member->id = (string) Str::uuid();
        });
    }

    public function team():BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
