<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    // Show the dashboard home page
    public function index(Request $request)
    {
        // Not the owner? Show the page without the numbers.
        if (! $request->user()->can('manage-portfolio')) {
            return Inertia::render('Dashboard', [
                'stats' => null,
            ]);
        }

        return Inertia::render('Dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'messages' => Message::count(),
                'unread' => Message::whereNull('read_at')->count(),
            ],
            'latestProjects' => Project::orderBy('id', 'desc')->take(3)->get(),
        ]);
    }
}
