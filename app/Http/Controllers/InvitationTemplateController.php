<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationTemplateController extends Controller
{
    public function index(): View
    {
        return view('templates.index');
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