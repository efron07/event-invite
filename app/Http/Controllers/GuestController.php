<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of guests.
     */
    public function index(Request $request): JsonResponse|View
    {
        if ($request->ajax()) {
            return $this->getGuestsAjax($request);
        }
        
        $events = $request->user()->events()->pluck('name', 'id');
        return view('guests.index', compact('events'));
    }

    /**
     * Store a newly created guest.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:guests,email,NULL,id,event_id,' . $request->event_id,
            'phone' => 'nullable|string|max:20',
            'invite_type' => 'required|in:single,double',
            'platform' => 'required|in:whatsapp,email,sms',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify user owns the event
        $event = $request->user()->events()->findOrFail($request->event_id);
        
        $guestData = $validator->validated();
        $guestData['card_number'] = 'CARD' . strtoupper(Str::random(10));
        
        $guest = $event->guests()->create($guestData);
        
        // Generate QR code
        $guest->generateQrCode();

        return response()->json([
            'success' => true,
            'message' => 'Guest added successfully!',
            'guest' => $guest
        ]);
    }

    /**
     * Display the specified guest.
     */
    public function show(Request $request, Guest $guest): JsonResponse|View
    {
        $this->authorize('view', $guest->event);
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'guest' => $guest->load('event')
            ]);
        }
        
        $events = $request->user()->events()->pluck('name', 'id');
        return view('guests.show', compact('guest', 'events'));
    }

    /**
     * Fetch the data for editing the specified guest.
     */
    public function edit(Guest $guest): JsonResponse
    {
        $this->authorize('update', $guest->event);
        
        return response()->json([
            'success' => true,
            'guest' => $guest
        ]);
    }

    /**
     * Update the specified guest.
     */
    public function update(Request $request, Guest $guest): JsonResponse
    {
        $this->authorize('update', $guest->event);

        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:guests,email,' . $guest->id . ',id,event_id,' . $request->event_id,
            'phone' => 'nullable|string|max:20',
            'invite_type' => 'required|in:single,double',
            'platform' => 'required|in:whatsapp,email,sms',
            'rsvp_status' => 'required|in:pending,confirmed,declined,maybe',
            'attendance_status' => 'required|in:not_attended,attended,late',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify user owns the event
        $request->user()->events()->findOrFail($request->event_id);
        
        $guest->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Guest updated successfully!',
            'guest' => $guest
        ]);
    }

    /**
     * Remove the specified guest.
     */
    public function destroy(Guest $guest): JsonResponse
    {
        $this->authorize('delete', $guest->event);

        $guest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Guest deleted successfully!'
        ]);
    }

    /**
     * Update guest RSVP status.
     */
    public function updateRsvpStatus(Request $request, Guest $guest): JsonResponse
    {
        $this->authorize('update', $guest->event);

        $validator = Validator::make($request->all(), [
            'rsvp_status' => 'required|in:pending,confirmed,declined,maybe'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $guest->updateRsvpStatus($request->rsvp_status);

        return response()->json([
            'success' => true,
            'message' => 'RSVP status updated successfully!',
            'guest' => $guest
        ]);
    }

    /**
     * Check in a guest.
     */
    public function checkIn(Guest $guest): JsonResponse
    {
        $this->authorize('update', $guest->event);

        $guest->checkIn();

        return response()->json([
            'success' => true,
            'message' => 'Guest checked in successfully!',
            'guest' => $guest
        ]);
    }

    /**
     * Toggle guest attendance status.
     */
    public function toggleAttendance(Guest $guest): JsonResponse
    {
        $this->authorize('update', $guest->event);

        $currentStatus = $guest->attendance_status;
        
        if ($currentStatus === 'attended') {
            $guest->update([
                'attendance_status' => 'not_attended',
                'checked_in_at' => null
            ]);
            $message = 'Guest marked as not attended';
        } else {
            $guest->update([
                'attendance_status' => 'attended',
                'checked_in_at' => now()
            ]);
            $message = 'Guest marked as attended';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'guest' => $guest
        ]);
    }

    /**
     * Bulk import guests.
     */
    public function import(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'guests' => 'required|array|min:1',
            'guests.*.name' => 'required|string|max:255',
            'guests.*.email' => 'nullable|email|max:255',
            'guests.*.phone' => 'nullable|string|max:20',
            'guests.*.invite_type' => 'required|in:single,double',
            'guests.*.platform' => 'required|in:whatsapp,email,sms',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify user owns the event
        $event = $request->user()->events()->findOrFail($request->event_id);
        
        $importedCount = 0;
        $errors = [];

        foreach ($request->guests as $index => $guestData) {
            try {
                $guestData['card_number'] = 'CARD' . strtoupper(Str::random(10));
                $guest = $event->guests()->create($guestData);
                $guest->generateQrCode();
                $importedCount++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully imported {$importedCount} guests!",
            'imported_count' => $importedCount,
            'errors' => $errors
        ]);
    }

    /**
     * Export guests.
     */
    public function export(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'format' => 'required|in:csv,excel'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify user owns the event
        $event = $request->user()->events()->findOrFail($request->event_id);
        
        $guests = $event->guests()->get();

        return response()->json([
            'success' => true,
            'message' => 'Export completed successfully!',
            'guests' => $guests,
            'format' => $request->format
        ]);
    }

    /**
     * Get guests for AJAX requests.
     */
    private function getGuestsAjax(Request $request): JsonResponse
    {
        try {
            $query = Guest::with('event')->whereHas('event', function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });

            // Apply event filter
            if ($request->filled('event_id')) {
                $query->where('event_id', $request->event_id);
            }

            // Apply search filter - DataTables sends search as an array
            if ($request->filled('search.value')) {
                $search = $request->input('search.value');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('card_number', 'like', "%{$search}%");
                });
            }

            // Apply status filters
            if ($request->filled('invitation_status')) {
                $query->where('invitation_status', $request->invitation_status);
            }

            if ($request->filled('rsvp_status')) {
                $query->where('rsvp_status', $request->rsvp_status);
            }

            if ($request->filled('attendance_status')) {
                $query->where('attendance_status', $request->attendance_status);
            }

            if ($request->filled('platform')) {
                $query->where('platform', $request->platform);
            }

            // Get total count for DataTables
            $totalRecords = $query->count();
            
            // Apply pagination for DataTables
            $start = $request->input('start', 0);
            $length = $request->input('length', 25);
            $page = ($start / $length) + 1;
            
            $guests = $query->orderBy('created_at', 'desc')
                           ->forPage($page, $length)
                           ->get();

            // Transform data for DataTables
            $data = $guests->map(function ($guest) {
                return [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'event_name' => $guest->event->name ?? 'N/A',
                    'email' => $guest->email,
                    'phone' => $guest->phone,
                    'rsvp_status' => $guest->rsvp_status ?? 'pending',
                    'attendance_status' => $guest->attendance_status ?? 'not_attended',
                    'invite_type' => $guest->invite_type,
                    'platform' => $guest->platform,
                    'notes' => $guest->notes,
                    'created_at' => $guest->created_at->format('Y-m-d H:i:s')
                ];
            });

            return response()->json([
                'draw' => $request->input('draw', 1),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getGuestsAjax: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'draw' => $request->input('draw', 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'An error occurred while loading guests data.'
            ], 500);
        }
    }
} 