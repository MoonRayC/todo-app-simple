<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Team;
use App\Models\Member;
use App\Services\TeamService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class TeamControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a test user and authenticate
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /** @test */
    public function it_displays_the_team_index()
    {
        Team::factory()->create(['user_id' => $this->user->id, 'is_active' => true]);

        $response = $this->get(route('teams.index'));

        $response->assertStatus(200);
        $response->assertInertia(
            fn($page) =>
            $page->component('Team/Index')
                ->has('teams')
                ->has('filters')
        );
    }

    /** @test */
    public function it_creates_a_team()
    {
        $service = Mockery::mock(TeamService::class);
        $this->app->instance(TeamService::class, $service);
        $service->shouldReceive('create')->once();

        $response = $this->post(route('teams.store'), [
            'name' => 'My Test Team',
            'description' => 'Testing',
        ]);

        $response->assertRedirect(route('teams.index'))
            ->assertSessionHas('success', 'Team "My Test Team" created successfully.');
    }

    /** @test */
    public function it_shows_a_team()
    {
        $team = Team::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('teams.show', $team));

        $response->assertStatus(200);
        $response->assertInertia(
            fn($page) =>
            $page->component('Team/Show')
                ->has('team')
        );
    }

    /** @test */
    public function it_updates_team_if_owner()
    {
        $team = Team::factory()->create(['user_id' => $this->user->id]);

        $service = Mockery::mock(TeamService::class);
        $this->app->instance(TeamService::class, $service);
        $service->shouldReceive('update')->once();

        $response = $this->put(route('teams.update', $team), [
            'name' => 'Updated Team',
        ]);

        $response->assertRedirect(route('teams.show', $team))
            ->assertSessionHas('success', 'Team updated successfully.');
    }

    /** @test */
    public function it_denies_update_if_not_owner()
    {
        $otherUser = User::factory()->create();
        $team = Team::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->put(route('teams.update', $team), [
            'name' => 'Should Fail',
        ]);

        $response->assertSessionHas('danger', 'You are not authorized to update this team.');
    }

    /** @test */
    public function it_deletes_team_if_owner()
    {
        $team = Team::factory()->create(['user_id' => $this->user->id]);

        $service = Mockery::mock(TeamService::class);
        $this->app->instance(TeamService::class, $service);
        $service->shouldReceive('delete')->once();

        $response = $this->delete(route('teams.destroy', $team));

        $response->assertRedirect(route('teams.manage'))
            ->assertSessionHas('success', 'Team deleted successfully.');
    }

    /** @test */
    public function it_denies_delete_if_not_owner()
    {
        $team = Team::factory()->create(['user_id' => User::factory()->create()->id]);

        $response = $this->delete(route('teams.destroy', $team));

        $response->assertSessionHas('danger', 'You are not authorized to delete this team.');
    }

    /** @test */
    public function it_toggles_activation_if_owner()
    {
        $team = Team::factory()->create(['user_id' => $this->user->id]);

        $service = Mockery::mock(TeamService::class);
        $this->app->instance(TeamService::class, $service);
        $service->shouldReceive('toggleActivation')->once();

        $response = $this->from('/teams/manage')->patch(route('teams.toggleActivation', $team));

        $response->assertRedirect('teams/manage')
            ->assertSessionHas('success', 'Team status updated successfully.');
    }

     /** @test */
    public function it_denies_access_to_show_if_not_owner_or_member()
    {
        $team = Team::factory()->create(); // owned by another user

        $response = $this->get(route('teams.show', $team));

        $response->assertForbidden();
    }

    /** @test */
    public function it_denies_activation_if_not_owner()
    {
        $owner = User::factory()->create();
        $team = Team::factory()->create(['user_id' => $owner->id]);

        $response = $this->patch(route('teams.toggleActivation', $team));

        $response->assertForbidden();
    }

    /** @test */
    public function it_displays_manage_if_owner()
    {
        $team = Team::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('teams.manage'));

        $response->assertOk()
                 ->assertViewIs('teams.manage')
                 ->assertViewHas('teams', function ($teams) use ($team) {
                     return $teams->contains($team);
                 });
    }

    /** @test */
    public function it_displays_manage_if_member()
    {
        $team = Team::factory()->create(); // owned by someone else
        Member::factory()->create([
            'team_id' => $team->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->get(route('teams.manage'));

        $response->assertOk()
                 ->assertViewIs('teams.manage')
                 ->assertViewHas('teams', function ($teams) use ($team) {
                     return $teams->contains($team);
                 });
    }
}
