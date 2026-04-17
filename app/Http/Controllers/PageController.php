<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\ContactMessage;

class PageController extends Controller
{
    // Landing page (dipakai di route '/')
    public function index()
    {
        $projects = Project::latest()->get();
        $skills = Skill::orderBy('level', 'desc')->get();

        return view('welcome', compact('projects', 'skills'));
    }

    // OPTIONAL: kalau mau pakai route terpisah untuk home
    public function home()
    {
        $projects = Project::latest()->get();
        $skills = Skill::orderBy('level', 'desc')->get();

        return view('home', compact('projects', 'skills'));
    }

    // ABOUT PAGE
    public function about()
    {
        return view('about');
    }

    // CONTACT FORM
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}