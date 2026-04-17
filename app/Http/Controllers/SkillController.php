<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'level' => 'required|numeric|min:1|max:100',
            'icon' => 'nullable|string'
        ]);

        Skill::create($request->all());

        return redirect()->route('home')->with('success', 'Kelebihan baru berhasil ditambahkan!');
    }
}