<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        // Get user statistics
        $stats = [
            'total_events' => $user->events()->count(),
            'active_events' => $user->events()->where('status', 'published')->count(),
            'total_guests' => $user->events()->withCount('guests')->get()->sum('guests_count'),
            'total_invitations' => $user->invitationJobs()->count(),
            'recent_activity' => $user->activities()->latest()->take(5)->get(),
        ];
        
        // Get user roles and permissions
        $roles = $user->roles;
        $permissions = $user->getAllPermissions();
        
        return view('profile.edit', compact('user', 'stats', 'roles', 'permissions'));
    }

    /**
     * Display the user's profile view (read-only).
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        
        // Get user statistics
        $stats = [
            'total_events' => $user->events()->count(),
            'active_events' => $user->events()->where('status', 'published')->count(),
            'total_guests' => $user->events()->withCount('guests')->get()->sum('guests_count'),
            'total_invitations' => $user->invitationJobs()->count(),
            'recent_activity' => $user->activities()->latest()->take(5)->get(),
        ];
        
        // Get user roles and permissions
        $roles = $user->roles;
        $permissions = $user->getAllPermissions();
        
        return view('profile.show', compact('user', 'stats', 'roles', 'permissions'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        $validated = $request->validated();
        
        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $avatarPath;
        }
        
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Update user settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'timezone' => ['required', 'string', 'timezone'],
            'settings.notifications.email' => ['boolean'],
            'settings.notifications.sms' => ['boolean'],
            'settings.theme' => ['string', Rule::in(['light', 'dark', 'auto'])],
            'settings.language' => ['string', Rule::in(['en', 'es', 'fr'])],
        ]);

        $user = $request->user();
        $user->update($validated);

        return back()->with('status', 'settings-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Delete user's avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Get user activity log.
     */
    public function activity(Request $request): View
    {
        $user = $request->user();
        $activities = $user->activities()->latest()->paginate(20);
        
        return view('profile.activity', compact('user', 'activities'));
    }

    /**
     * Get user statistics.
     */
    public function statistics(Request $request): View
    {
        $user = $request->user();
        
        // Get detailed statistics
        $stats = [
            'total_events' => $user->events()->count(),
            'active_events' => $user->events()->where('status', 'published')->count(),
            'draft_events' => $user->events()->where('status', 'draft')->count(),
            'completed_events' => $user->events()->where('status', 'completed')->count(),
            'total_guests' => $user->events()->withCount('guests')->get()->sum('guests_count'),
            'total_invitations' => $user->invitationJobs()->count(),
            'sent_invitations' => $user->invitationJobs()->where('status', 'sent')->count(),
            'pending_invitations' => $user->invitationJobs()->where('status', 'pending')->count(),
        ];
        
        // Get monthly event creation stats
        $monthlyEvents = $user->events()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        return view('profile.statistics', compact('user', 'stats', 'monthlyEvents'));
    }
}
