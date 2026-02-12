<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Message;
use App\Models\TechStack;
use App\Models\ContactInfo;
use App\Models\Education;
use App\Models\Language;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'projectCount'   => Project::count(),
            'messageCount'   => Message::count(),
            'techCount'      => TechStack::count(),
            'contactCount'   => ContactInfo::count(),
            'educationCount' => Education::count(),
            'languageCount'  => Language::count(),
        ]);
    }
}
