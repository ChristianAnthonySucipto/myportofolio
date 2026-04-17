<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $projectCount = Project::count();
        $skillCount = Skill::count();
        $messageCount = ContactMessage::count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        return view('admin.dashboard', compact('projectCount', 'skillCount', 'messageCount', 'unreadMessages'));
    }
}
