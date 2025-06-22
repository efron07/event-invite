<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        
        // Get dashboard statistics
        $stats = [
            'events' => $user->getEventStats(),
            'guests' => $user->getGuestStats(),
            'invitations' => $user->getInvitationStats(),
        ];
        
        // Get recent activity
        $recentActivity = $user->getRecentActivity(5);
        
        // Get upcoming events
        $upcomingEvents = $user->events()
            ->where('start_date', '>', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_date')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact('stats', 'recentActivity', 'upcomingEvents'));
    }
} 