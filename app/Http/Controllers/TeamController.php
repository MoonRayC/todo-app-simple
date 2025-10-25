<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Http\Resources\Team\TeamCreateResource;
use App\Http\Resources\Team\TeamShowResource;
use App\Http\Resources\Team\TeamEditResource;
use App\Http\Requests\Team\TeamStoreRequest;
use App\Http\Requests\Team\TeamUpdateRequest;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $teamsQuery = Team::with('members.user', 'projects')
                ->where(fn($q) => $q->ownedBy(Auth::id()))->publiclyAvailable()
                ->orWhere(fn($q) => $q->memberOf(Auth::id()))->publiclyAvailable()
                ->search($request->input('search'))
                ->sortByCreatedAt($request->input('direction', 'desc'));

            $teams = TeamCreateResource::collection($teamsQuery->get())->resolve();

            return Inertia::render('Team/Index', [
                'teams' => $teams,
                'filters' => [
                    'search' => $request->input('search'),
                ],
            ]);
        } catch (\Exception $e) {
            return back()->with('danger', 'Failed to load teams. Please try again later.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Team/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TeamStoreRequest $request, TeamService $service)
    {
        try {
            $service->create($request->validated());

            return redirect()->route('teams.index')->with('success', 'Team "' . $request->input('name') . '" created successfully.');
        } catch (\Exception) {
            return back()->with('danger', 'Failed to create team. Please try again later.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        try {
            $team->load(['members.user', 'projects.tasks']);
            return Inertia::render('Team/Show', [
                'team' => TeamShowResource::make($team)->resolve(),
            ]);
        } catch (\Exception) {
            return redirect()->route('teams.index')->with('danger', 'Failed to load team. Please try again later.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        try {
            $team->load(['members.user', 'projects',]);

            $user = Auth::user();

            return Inertia::render('Team/Edit', [
                'team'     => TeamEditResource::make($team)->resolve(),
                'authUser' => [
                    'id'      => $user->id,
                    'name'    => $user->name,
                    'email'   => $user->email,
                    'avatar'  => $user->avatar,
                ],
            ]);
        } catch (\Exception) {
            return redirect()->route('teams.index')->with('danger', 'Failed to create team for editing. Please try again later.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TeamUpdateRequest $request, Team $team, TeamService $service)
    {
        try {
            if ($team->user_id !== Auth::id()) {
                return back()->with('danger', 'You are not authorized to update this team.');
            }
            $service->update($team, $request->validated());
            return redirect()->route('teams.show', $team)->with('success', 'Team updated successfully.');
        } catch (\Exception) {
            return back()->with('danger', 'Failed to update team. Please try again later.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team, TeamService $service)
    {
        try {
            if ($team->user_id !== Auth::id()) {
                return back()->with('danger', 'You are not authorized to delete this team.');
            }

            $service->delete($team);
            return redirect()->route('teams.manage')->with('success', 'Team deleted successfully.');
        } catch (\Exception) {
            return redirect()->route('teams.manage')->with('danger', 'Failed to delete team. Please try again later.');
        }
    }

    /**
     * Manage list of the resource.
     */
    public function manage(Request $request)
    {
        try {
            $userId = Auth::id();

            $query = Team::where('user_id', $userId)
                ->orWhereHas('members', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })
                ->search($request->input('search'))
                ->active($request->input('status'))
                ->visible($request->input('visibility'))
                ->sortByCreatedAt($request->input('direction', 'desc'))
                ->withCount('members')
                ->with(['members' => function ($q) use ($userId) {
                    $q->where('user_id', $userId)->select('id', 'team_id', 'user_id', 'role', 'is_visible');
                }]);

            $teams = $query->paginate(5)->withQueryString();

            $teams->getCollection()->transform(function ($team) use ($userId) {
                $member = $team->members->first();

                $team->is_member = !is_null($member);
                $team->is_visible = $member ? (bool) $member->is_visible : false;
                unset($team->members);

                return $team;
            });

            return Inertia::render('Team/Manage', [
                'teams' => $teams,
                'auth_id' => $userId,
                'filters' => [
                    'search' => $request->input('search'),
                    'status' => $request->input('status'),
                    'visibility' => $request->input('visibility'),
                    'direction' => $request->input('direction', 'desc'),
                ],
            ]);
        } catch (\Exception) {
            return redirect()->route('teams.index')->with('danger', 'Failed to load teams. Please try again later.');
        }
    }

    public function toggleActivation(Team $team, TeamService $service)
    {
        if ($team->user_id !== Auth::id()) {
            return back()->with('danger', 'You are not authorized to update this team.');
        }

        try {
            $service->toggleActivation($team);
            return back()->with('success', 'Team status updated successfully.');
        } catch (\Exception) {
            return back()->with('danger', 'Failed to update team status. Please try again later.');
        }
    }
}