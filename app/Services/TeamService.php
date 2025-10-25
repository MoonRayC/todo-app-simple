<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TeamService
{
    public function create(array $data): Team
    {
        return DB::transaction(function () use ($data) {
            $team = Team::create([
                'id'      => Str::uuid(),
                'user_id' => Auth::id(),
                'name'    => $data['name'],
            ]);

            if (!empty($data['members'])) {
                foreach ($data['members'] as $memberData) {
                    $user = User::where('email', $memberData['email'])->first();

                    if (!$user) {
                        continue;
                    }

                    Member::create([
                        'id'        => Str::uuid(),
                        'team_id'   => $team->id,
                        'user_id'   => $user->id,
                        'role'      => $memberData['role'] ?? 'member',
                        'is_active' => true,
                    ]);
                }
            }

            return $team;
        });
    }

    public function update(Team $team, array $data): Team
    {
        return DB::transaction(function () use ($team, $data) {
            $team->update([
                'name' => $data['name'],
            ]);

            return $team;
        });
    }

    public function delete(Team $team): void
    {
        if ($team->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function () use ($team) {
            $team->delete();
        });
    }

    public function toggleVisibility(Team $team): void
    {
        DB::transaction(function () use ($team) {
            $team->update([
                'is_visible' => !$team->is_visible,
            ]);
        });
    }

    public function toggleActivation(Team $team): void
    {
        DB::transaction(function () use ($team) {
            $team->update([
                'is_active' => !$team->is_active,
            ]);
        });
    }
}

