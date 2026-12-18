<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->get();
        $categories = $projects->pluck('category')->unique()->values();
        $experiences = Experience::orderBy('sort_order')->get();

        return view('home', compact('projects', 'categories', 'experiences'));
    }

    public function showProject(Project $project)
    {
        $relatedProjects = Project::where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('project-detail', compact('project', 'relatedProjects'));
    }
}
