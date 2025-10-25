<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Team;
use Exception;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\ProjectResource;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $projects = Project::query()
            ->onHold()
            ->forAuthenticatedUser()
            ->search($request->get('search'))
            ->with('tasks', 'team.members.user')
            ->get();

        // compute progress + override status if needed
        $projects->transform(function ($project) {
            $totalTasks     = $project->tasks->count();
            $completedTasks = $project->tasks->where('is_completed', true)->count();
            $progress       = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

            $project->progress = $progress;

            // special rules override
            if ($totalTasks > 0 && $completedTasks === $totalTasks) {
                $project->tag = 'completed';
            } elseif ($project->deadline && $project->deadline->isPast() && $project->tag !== 'completed') {
                $project->tag = 'deadline_missed';
            }

            return $project;
        });

        // --- Status counts ---
        $statuses = [
            'all'             => $projects->count(),
            'completed'       => $projects->where('status', 'completed')->count(),
            'deadline_missed' => $projects->where('status', 'deadline_missed')->count(),
        ];

        // --- Filtering ---
        if ($filter = $request->get('tag')) {
            if ($filter !== 'all') {
                $projects = $projects->where('tag', $filter)->values();
            }
        }

        $projects = ProjectResource::collection($projects)->resolve();

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'statuses' => $statuses,
            'filters' => [
                'search' => $request->get('search'),
                'status' => $request->get('status'),
            ]
        ]);
    }


    public function create(Request $request)
    {
        try {
            // Get team_id from query parameter
            $teamId = $request->query('team_id');

            // Validate team_id if provided
            if ($teamId) {
                $request->validate([
                    'team_id' => 'uuid|exists:teams,id'
                ]);
            }

            // Get all teams for the authenticated user
            $teams = Team::forAuthenticatedUser()->get();

            // Get the selected team if team_id is provided and valid
            $selectedTeam = null;
            if ($teamId && $teams->where('id', $teamId)->isNotEmpty()) {
                $selectedTeam = $teams->where('id', $teamId)->first();
            }

            $tagColors = [
                '#808080', // Gray
                '#0000ff', // Blue  
                '#008000', // Green
                '#ffff00', // Yellow
                '#ff0000', // Red
                '#ffa500', // Orange
                '#800080', // Purple
                '#ff69b4', // Pink
                '#00ffff', // Cyan
                '#008080'  // Teal
            ];

            return Inertia::render('Projects/Create', [
                'teams' => $teams,
                'tagColors' => $tagColors,
                'defaultColor' => $tagColors[0],
                'team_id' => $teamId,
                'selectedTeam' => $selectedTeam,
                'hasPreselectedTeam' => !is_null($teamId),
            ]);
        } catch (ValidationException $e) {
            return back()->withErrors([
                'team_id' => 'Invalid team selected.'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load create project page', [
                'error' => $e->getMessage(),
                'team_id' => $teamId ?? null,
                'user_id' => Auth::id()
            ]);

            return back()->withErrors([
                'error' => 'Failed to load create project page. Please try again later.'
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the request data
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'team_id' => ['nullable', 'uuid'],
            'description' => ['nullable', 'string'],
            'client' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'budget_currency' => ['nullable', 'string', 'max:3'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'tag' => ['required', 'string', 'max:255'],
            'tag_color' => ['required', 'string', 'regex:/^#[a-f0-9]{6}$/i'],
        ]);

        try {
            $project = Project::create([
                'id' => Str::uuid(),
                'owner_id' => Auth::id(),
                'team_id' => $validated['team_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'client' => $validated['client'],
                'budget' => $validated['budget'] ?? null,
                'budget_currency' => $validated['budget_currency'] ?? 'USD',
                'deadline' => $validated['deadline'],
                'tag' => $validated['tag'],
                'tag_color' => $validated['tag_color'],
                'on_hold' => false
            ]);

            // Log success
            Log::info('Project created successfully!', [
                'project_id' => $project->id,
                'user_id' => Auth::id()
            ]);

            // Redirect with success message
            return redirect()->route('projects.index')
                ->with('success', 'Project "' . $validated['title'] . '" created successfully!');
        } catch (\Exception $e) {
            // Log error with more details
            Log::error('Failed to create project', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'request_data' => $request->except(['_token'])
            ]);

            // Redirect with error message
            return redirect()->back()
                ->with('error', 'Failed to create project. Please check your input and try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return Inertia::render('Projects/Show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
