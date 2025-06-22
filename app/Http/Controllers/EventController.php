<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class EventController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of events.
     */
    public function index(Request $request): JsonResponse|View
    {
        if ($request->ajax()) {
            return $this->getEventsAjax($request);
        }
        
        return view('events.index');
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(): View
    {
        return view('events.create');
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:wedding,corporate,birthday,anniversary,graduation,other',
            'status' => 'required|string|in:draft,active,completed,cancelled',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'expected_guests' => 'nullable|integer|min:0',
            'venue_address' => 'nullable|string|max:255',
            'venue_city' => 'nullable|string|max:255',
            'venue_state' => 'nullable|string|max:255',
            'venue_country' => 'nullable|string|max:255',
            'venue_zip_code' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $event = $request->user()->events()->create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully!',
            'event' => $event,
            'redirect' => route('events.show', $event)
        ]);
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event): View
    {
        $this->authorize('view', $event);
        
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event): View
    {
        $this->authorize('update', $event);
        
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified event.
     */
    public function update(Request $request, Event $event): JsonResponse
    {
        $this->authorize('update', $event);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:wedding,corporate,birthday,anniversary,graduation,other',
            'status' => 'required|string|in:draft,active,completed,cancelled',
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
            'expected_guests' => 'nullable|integer|min:0',
            'venue_address' => 'nullable|string|max:255',
            'venue_city' => 'nullable|string|max:255',
            'venue_state' => 'nullable|string|max:255',
            'venue_country' => 'nullable|string|max:255',
            'venue_zip_code' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $event->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully!',
            'event' => $event
        ]);
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Event $event): JsonResponse
    {
        $this->authorize('delete', $event);

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully!'
        ]);
    }

    /**
     * Duplicate an event.
     */
    public function duplicate(Request $request, Event $event): JsonResponse
    {
        $this->authorize('view', $event);

        $newEvent = $event->replicate();
        $newEvent->name = $event->name . ' (Copy)';
        $newEvent->status = 'draft';
        $newEvent->user_id = $request->user()->id;
        $newEvent->save();

        return response()->json([
            'success' => true,
            'message' => 'Event duplicated successfully!',
            'event' => $newEvent
        ]);
    }

    /**
     * Update event status.
     */
    public function updateStatus(Request $request, Event $event): JsonResponse
    {
        $this->authorize('update', $event);

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:draft,active,completed,cancelled'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $event->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Event status updated successfully!',
            'event' => $event
        ]);
    }

    /**
     * Get events for AJAX requests.
     */
    private function getEventsAjax(Request $request): JsonResponse
    {
        $query = $request->user()->events()->withCount('guests');

        // Apply search filter
        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $totalRecords = $query->count();

        $start = $request->input('start', 0);
        $length = $request->input('length', 25);

        $events = $query->orderBy('date', 'desc')
                       ->offset($start)
                       ->limit($length)
                       ->get();

        return response()->json([
            'draw' => $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $events
        ]);
    }
} 