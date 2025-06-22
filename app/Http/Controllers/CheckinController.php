<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckinController extends Controller
{
    public function index(): View
    {
        return view('checkin.index');
    }

    public function scan(Request $request)
    {
        // TODO: Implement QR code scanning
        return redirect()->route('checkin.index');
    }

    public function show($invitation): View
    {
        return view('checkin.show');
    }
} 