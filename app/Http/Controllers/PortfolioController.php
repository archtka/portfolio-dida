<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $featuredProjects = Project::orderBy('sort_order')->take(3)->get();
        $previewExperiences = Experience::orderBy('sort_order')->take(3)->get();

        return view('home', compact('featuredProjects', 'previewExperiences'));
    }

    public function about(): View
    {
        return view('pages.about', [
            'education' => config('portfolio.education'),
            'skillGroups' => config('portfolio.skills'),
        ]);
    }

    public function projects(): View
    {
        $projects = Project::orderBy('sort_order')->get();
        $categories = $projects->pluck('category')->unique()->values();

        return view('pages.projects', compact('projects', 'categories'));
    }

    public function showProject(Project $project): View
    {
        $relatedProjects = Project::where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('pages.project-detail', compact('project', 'relatedProjects'));
    }

    public function experience(): View
    {
        $experiences = Experience::orderBy('sort_order')->get();

        return view('pages.experience', compact('experiences'));
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
