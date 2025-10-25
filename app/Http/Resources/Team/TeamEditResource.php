<?php

namespace App\Http\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamEditResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'name'    => $this->name,
            'user_id' => $this->user_id, 
            'members' => $this->members->map(function ($member) {
                return [
                    'id'        => $member->id,
                    'member_id'   => $member->user_id,
                    'avatar'    => $member->user->avatar,
                    'avatar_bg' => $member->user->avatar_bg_color ?? '#808080',
                    'name'      => $member->user->fullname,
                    'email'     => $member->user->email,
                    'role'      => $member->role,
                ];
            }),
        ];
    }
}
