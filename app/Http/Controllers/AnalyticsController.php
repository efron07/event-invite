<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        return view('analytics.index');
    }

    public function events(): View
    {
        return view('analytics.events');
    }

    public function guests(): View
    {
        return view('analytics.guests');
    }

    public function invitations(): View
    {
        return view('analytics.invitations');
    }
} 