<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InvitationController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse|View
    {
        if ($request->ajax()) {
            return $this->getInvitationsAjax($request);
        }

        $events = $request->user()->events()->pluck('name', 'id');
        return view('invitations.index', compact('events'));
    }

    private function getInvitationsAjax(Request $request): JsonResponse
    {
        $query = Invitation::with(['guest.event'])
            ->whereHas('guest.event', function ($q) use ($request) {
                $q->where('user_id', $request->user()->id);
            });

        if ($request->filled('event_id')) {
            $query->whereHas('guest', function ($q) use ($request) {
                $q->where('event_id', $request->event_id);
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->whereHas('guest', function ($guestQuery) use ($search) {
                    $guestQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('guest.event', function ($eventQuery) use ($search) {
                    $eventQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        $totalRecords = $query->count();

        $start = $request->input('start', 0);
        $length = $request->input('length', 25);

        $invitations = $query->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $invitations
        ]);
    }

    public function create(): View
    {
        return view('invitations.create');
    }

    public function store(Request $request)
    {
        // TODO: Implement invitation creation
        return redirect()->route('invitations.index');
    }

    public function show($id): View
    {
        return view('invitations.show');
    }

    public function edit($id): View
    {
        return view('invitations.edit');
    }

    public function update(Request $request, $id)
    {
        // TODO: Implement invitation update
        return redirect()->route('invitations.index');
    }

    public function destroy($id)
    {
        // TODO: Implement invitation deletion
        return redirect()->route('invitations.index');
    }

    public function bulkSend(Request $request)
    {
        // TODO: Implement bulk send
        return redirect()->route('invitations.index');
    }

    public function preview($id): View
    {
        return view('invitations.preview');
    }
} 