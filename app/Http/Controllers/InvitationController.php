<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function index(): View
    {
        return view('invitations.index');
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