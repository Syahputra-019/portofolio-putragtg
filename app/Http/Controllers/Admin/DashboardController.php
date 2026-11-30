<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'skillCount' => Skill::count(),
            'projectCount' => Project::count(),
            'experienceCount' => Experience::count(),
            'unreadCount' => ContactMessage::where('is_read', false)->count(),
        ]);
    }
}