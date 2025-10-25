<?php

namespace App\Traits\Team;

trait TeamAccessors
{
    public function getCompletionRateAttribute(): float
    {
        $totalTasks = $this->projects->flatMap->tasks->count();
        $completedTasks = $this->projects->flatMap->tasks
            ->whereNotNull('completed_at')
            ->count();

        return $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 2)
            : 0;
    }

    public function getTotalMembersAttribute(): int
    {
        return $this->members->count();
    }

    public function getTotalProjectsAttribute(): int
    {
        return $this->projects->count();
    }
}
