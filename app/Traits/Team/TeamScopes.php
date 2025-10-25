<?php

namespace App\Traits\Team;

use Illuminate\Support\Facades\Auth;

trait TeamScopes
{
    public function scopeForAuthenticatedUser($query)
    {
        $userId = Auth::id();

        return $query->where('user_id', $userId)
            ->orWhereHas('members', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            });
    }

    public function scopeSearch($query, $searchTerm = null)
    {
        if ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }
        return $query;
    }

    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('owner_id', $userId);
    }

    public function scopeMemberOf($query, $userId)
    {
        return $query->whereHas('members', fn($q) => $q->where('user_id', $userId));
    }

    public function scopePubliclyAvailable($query)
    {
        return $query->whereHas('members', function ($q) {
            $q->where('user_id', Auth::id())
                ->where('is_visible', true);
        })->where('is_active', true);
    }

    public function scopeActive($query, $status = null)
    {
        if (!is_null($status)) {
            return $query->where('is_active', $status);
        }

        return $query;
    }

    public function scopeVisible($query, $visibility = null)
    {
        if ($visibility !== null) {
            $query->whereHas('members', fn($q) => $q->where('is_visible', $visibility));
        }
        return $query;
    }

    public function scopeSortByCreatedAt($query, $direction = 'asc')
    {
        return $query->orderBy('created_at', $direction);
    }
}
