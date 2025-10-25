<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'team_id' => Team::factory(),
            'user_id' => User::factory(),
            'role' => 'member',
            'is_visible' => true,
        ];
    }

    /**
     * State for invisible member
     */
    public function invisible(): static
    {
        return $this->state(fn () => [
            'is_visible' => false,
        ]);
    }

    /**
     * State for owner/admin role
     */
    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'leader',
        ]);
    }
}
