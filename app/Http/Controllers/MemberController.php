<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\User;
use App\Models\Member;
use App\Traits\FlashMessages;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class MemberController extends Controller
{
    use FlashMessages;

    /**
     * Add a member to the team
     */
    public function add(Request $request, Team $team)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'role'  => 'required|string',
            ]);

            // Check if current user is the team owner
            if ($team->user_id !== Auth::id()) {
                return back()->withErrors(['team' => 'Only the team owner can add members.']);
            }

            // Find user by email
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return back()->withErrors(['team' => 'User does not exist.']);
            }

            // Check if user is already a member
            $exists = Member::where('team_id', $team->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($exists) {
                return back()->withErrors(['team' => 'This user is already a member.']);
            }

            // Use transaction to ensure data consistency
            DB::transaction(function () use ($team, $user, $request) {
                Member::create([
                    'team_id' => $team->id,
                    'user_id' => $user->id,
                    'role'    => $request->role,
                    'is_visible' => true, // Default to visible
                ]);
            });

            return back()->with('success', 'Member added successfully.');
        } catch (Exception $e) {
            Log::error('Error adding member', [
                'team_id' => $team->id ?? null,
                'request' => $request->all(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['team' => 'Something went wrong while adding member.']);
        }
    }

    /**
     * Remove a member from the team
     */
    public function remove(Team $team, User $user)
    {
        try {
            // Check if current user is the team owner
            if ($team->user_id !== Auth::id()) {
                return back()->withErrors(['team' => 'Only the team owner can remove members.']);
            }

            // Prevent owner from removing themselves
            if ($user->id === $team->user_id) {
                return back()->withErrors(['team' => 'Owner cannot be removed from the team.']);
            }

            // Use transaction to ensure data consistency
            DB::transaction(function () use ($team, $user) {
                $member = Member::where('team_id', $team->id)
                    ->where('user_id', $user->id)
                    ->first();

                if ($member) {
                    $member->delete();
                }
            });

            return back()->with('success', 'Member removed successfully.');
        } catch (Exception $e) {
            Log::error('Error removing member', [
                'team_id' => $team->id ?? null,
                'user_id' => $user->id ?? null,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['team' => 'Something went wrong while removing member.']);
        }
    }

    /**
     * Leave the team
     */
    public function leave(Team $team)
    {
        try {
            $userId = Auth::id();

            // Prevent team owner from leaving their own team
            if ($team->user_id === $userId) {
                return back()->withErrors(['team' => 'The owner cannot leave their own team.']);
            }

            // Use transaction to ensure data consistency
            DB::transaction(function () use ($team, $userId) {
                $member = Member::where('team_id', $team->id)
                    ->where('user_id', $userId)
                    ->first();

                if ($member) {
                    $member->delete();
                }
            });

            return back()->with('success', 'You have successfully left the team.');
        } catch (Exception $e) {
            Log::error('Error leaving team', [
                'team_id' => $team->id ?? null,
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['team' => 'Something went wrong while leaving the team.']);
        }
    }

    /**
     * Check if a user exists and is not a member of the team
     */
    public function check(Request $request, Team $team)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'exists' => false,
                    'message' => 'User not found',
                ], 404);
            }

            $alreadyMember = $team->members()->where('user_id', $user->id)->exists();

            if ($alreadyMember) {
                return response()->json([
                    'exists' => false,
                    'message' => 'User already a member of this team',
                ], 409);
            }

            return response()->json([
                'exists' => true,
                'id' => $user->id,
                'name' => $user->fullname,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'avatar_bg_color' => $user->avatar_bg_color ?? '#808080',
            ]);
        } catch (Exception $e) {
            Log::error('Error checking user in team', [
                'team_id' => $team->id ?? null,
                'request' => $request->all(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'exists' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    /**
     * Change a member's role
     */
    public function changeRole(Request $request, Team $team)
    {
        try {
            $request->validate([
                'role' => 'required|string',
                'email' => 'required|email',
            ]);

            // Check if current user is the team owner
            if ($team->user_id !== Auth::id()) {
                return back()->withErrors(['team' => 'Only the team owner can change member roles.']);
            }

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'exists' => false,
                    'message' => 'User not found',
                ], 404);
            }

            // Use transaction to ensure data consistency
            DB::transaction(function () use ($team, $user, $request) {
                $member = $team->members()->where('user_id', $user->id)->first();

                if (!$member) {
                    throw new Exception('User is not a member of this team');
                }

                $member->update([
                    'role' => $request->role
                ]);
            });

            return redirect()->back()->with('success', 'Role updated successfully.');
        } catch (Exception $e) {
            Log::error('Error changing role', [
                'team_id' => $team->id ?? null,
                'request' => $request->all(),
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['team' => 'Something went wrong while updating role.']);
        }
    }

    /**
     * Toggle visibility of a team member
     */
    public function toggleVisibility(Team $team, User $user)
    {
        try {
            $currentUserId = Auth::id();
            $isTeamOwner = $team->user_id === $currentUserId;
            $isMember = $team->members()->where('user_id', $currentUserId)->exists();

            if (!$isTeamOwner && !$isMember) {
                $this->flashDanger('You are not authorized to change this member\'s visibility.');
                return back();
            }

            DB::transaction(function () use ($team, $user) {
                $member = $team->members()
                    ->where('user_id', $user->id)
                    ->firstOrFail();

                $member->updateQuietly([
                    'is_visible' => !$member->is_visible
                ]);
            });

            $this->flashSuccess('Visibility updated successfully.');

            return redirect()->back();
        } catch (ModelNotFoundException) {
            $this->flashDanger('Member not found in this team.');

            return back();
        } catch (Exception) {
            $this->flashDanger('Failed to update visibility. Please try again later.');
            return back();
        }
    }
}
