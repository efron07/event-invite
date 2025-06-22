<?php

namespace App\Http\Controllers;

use App\Models\InvitationTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InvitationTemplateController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): JsonResponse|View
    {
        if ($request->ajax()) {
            return $this->getTemplatesAjax($request);
        }
        return view('templates.index');
    }

    private function getTemplatesAjax(Request $request): JsonResponse
    {
        $query = InvitationTemplate::where('user_id', $request->user()->id);

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalRecords = $query->count();

        $start = $request->input('start', 0);
        $length = $request->input('length', 25);

        $templates = $query->offset($start)->limit($length)->get();

        return response()->json([
            'draw' => $request->input('draw', 1),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $templates
        ]);
    }

    public function create(): View
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        // TODO: Implement template creation
        return redirect()->route('templates.index');
    }

    public function show($id): View
    {
        return view('templates.show');
    }

    public function edit($id): View
    {
        return view('templates.edit');
    }

    public function update(Request $request, $id)
    {
        // TODO: Implement template update
        return redirect()->route('templates.index');
    }

    public function destroy($id)
    {
        // TODO: Implement template deletion
        return redirect()->route('templates.index');
    }
} 