<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasUuid;
use App\Traits\Team\TeamAccessors;
use App\Traits\Team\TeamScopes;

class Team extends Model
{
    use HasFactory, HasUuid, TeamScopes, TeamAccessors;

    protected $fillable = [
        'name',
        'user_id',
        'is_active',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
