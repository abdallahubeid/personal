<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class MainController extends Controller
{

    function index()
    {
        return view('front.index');
    }

    function resume()
    {
        $experiences = Experience::latest()->take(2)->get();
        $educations = Education::latest()->take(2)->get();
        $skills = Skill::latest()->take(6)->get();
        $languages = Language::latest()->take(6)->get();
        return view('front.resume', compact('experiences', 'educations', 'skills', 'languages'));
    }

    function projects()
    {
        $projects = Project::latest()->take(2)->get();
        return view('front.projects', compact('projects'));
    }

    function contact()
    {
        return view('front.contact');
    }
}
