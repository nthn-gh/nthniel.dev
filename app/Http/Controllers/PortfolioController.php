<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    // Show the public portfolio page
    public function index()
    {
        // Newest projects first
        $projects = Project::orderBy('id', 'desc')->get();

        return Inertia::render('Portfolio', [
            'projects' => $projects,
        ]);
    }
}
