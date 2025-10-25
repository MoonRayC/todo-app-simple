<?php

namespace App\Http\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamShowResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'      => $this->id,
            'user_id' => $this->user_id,
            'name'    => $this->name,
            'projects' => $this->projects->map(fn($project) => [
                'id'           => $project->id,
                'title'        => $project->title,
                'is_completed' => $project->is_completed,
                'status'       => $project->status,
                'status_color' => $project->status_color,
                'progress'     => $project->tasks->count() > 0
                    ? round(($project->tasks->where('is_completed', true)->count() / $project->tasks->count()) * 100, 2)
                    : 0,
            ]),
            'members' => $this->members->map(fn($member) => [
                'id'             => $member->id,
                'avatar'         => $member->user->avatar,
                'avatar_bg_color' => $member->user->avatar_bg_color ?? '#808080',
                'name'           => $member->user->fullname,
                'email'          => $member->user->email,
                'role'           => $member->role,
            ]),
            'completion_rate' => $this->completion_rate,
            'total_members'   => $this->total_members,
            'total_projects'  => $this->total_projects,
            'created_at'      => $this->created_at->toIso8601String(),
        ];
    }
}
