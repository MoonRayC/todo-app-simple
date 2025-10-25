<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalTasks = $this->tasks->count();
        $completedTasks = $this->tasks->where('is_completed', true)->count();
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

        return [
            'id'              => $this->id,
            'owner_id'        => $this->owner_id,
            'title'           => $this->title,
            'description'     => $this->description,
            'client'          => $this->client,
            'budget'          => $this->budget,
            'budget_currency' => $this->budget_currency,
            'deadline'        => $this->deadline,
            'tag'          => $this->tag,
            'tag_color'    => $this->tag_color,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
            'total_tasks'     => $totalTasks,
            'completed_tasks' => $completedTasks,
            'progress'        => $progress,

            'team_name'       => $this->team?->name,
            'team'            => $this->team
                ? $this->team->members->map(fn ($member) => [
                    'id'         => $member->user->id,
                    'name'       => $member->user->fullname,
                    'avatar'     => $member->user->avatar ?? null,
                    'avatar_bg'  => $member->user->avatar_bg_color ?? null,
                ])
                : [],
        ];
    }
}
