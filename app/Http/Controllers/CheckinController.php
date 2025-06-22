<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CheckinController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse|View
    {
        if ($request->ajax()) {
            return $this->getCheckinsAjax($request);
        }

        $events = $request->user()->events()->pluck('name', 'id');
        return view('checkin.index', compact('events'));
    }

    private function getCheckinsAjax(Request $request): JsonResponse
    {
        $query = Guest::join('events', 'guests.event_id', '=', 'events.id')
            ->where('events.user_id', $request->user()->id)
            ->select('guests.id', 'guests.name', 'guests.email', 'guests.attendance_status', 'guests.checked_in_at', 'events.name as event_name');

        if ($request->filled('event_id')) {
            $query->where('guests.event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            $query->where('guests.attendance_status', $request->status);
        }

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('guests.name', 'like', "%{$search}%")
                  ->orWhere('guests.email', 'like', "%{$search}%")
                  ->orWhere('events.name', 'like', "%{$search}%");
            });
        }
        
        $totalRecords = $query->count();
        $start = $request->input('start', 0);
        $length = $request->input('length', 25);
        
        $guests = $query->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $guests
        ]);
    }

    public function scan(Request $request): JsonResponse
    {
        $guest = null;
        if ($request->has('qr_code')) {
            $guest = Guest::where('qr_code', $request->qr_code)->first();
        } elseif ($request->has('guest_id')) {
            $guest = Guest::find($request->guest_id);
        }

        if (!$guest) {
            return response()->json(['success' => false, 'message' => 'Guest not found.'], 404);
        }

        $this->authorize('update', $guest->event);
        
        if ($guest->attendance_status !== 'not_attended') {
            return response()->json(['success' => false, 'message' => "Guest '{$guest->name}' has already been checked in."], 409);
        }
        
        $guest->update([
            'attendance_status' => 'attended',
            'checked_in_at' => now()
        ]);

        return response()->json(['success' => true, 'message' => "Guest '{$guest->name}' checked in successfully!"]);
    }

    public function show($invitation): View
    {
        return view('checkin.show');
    }
} 