<?php

namespace App\Http\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class TeamCreateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $authMember = $this->members
            ->where('user_id', Auth::id())
            ->first();

        return [
            'id'             => $this->id,
            'auth_id'        => Auth::id(),
            'name'           => $this->name,
            'total_projects' => $this->projects->count(),
            'is_visible'     => $authMember ? $authMember->is_visible : false,
            'is_active'      => $this->is_active,
            'members'        => $this->members->map(function ($member) {
                return [
                    'id'        => $member->id,
                    'avatar'    => $member->user->avatar,
                    'avatar_bg' => $member->user->avatar_bg_color,
                    'name'      => $member->user->fullname,
                    'role'      => $member->role,
                ];
            }),
            'created_ago' => $this->created_at->diffForHumans(),
        ];
    }
}
