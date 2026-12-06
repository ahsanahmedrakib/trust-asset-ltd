<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Property;
use App\Models\TeamMember;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Projects', 'value' => Property::count(), 'icon' => 'building', 'route' => 'admin.properties.index'],
                ['label' => 'Team Members', 'value' => TeamMember::count(), 'icon' => 'users', 'route' => 'admin.team.index'],
                ['label' => 'News Posts', 'value' => News::count(), 'icon' => 'news', 'route' => 'admin.news.index'],
                ['label' => 'Gallery Images', 'value' => Gallery::count(), 'icon' => 'image', 'route' => 'admin.gallery.index'],
                ['label' => 'Activities', 'value' => Activity::count(), 'icon' => 'activity', 'route' => 'admin.activities.index'],
                ['label' => 'Testimonials', 'value' => Testimonial::count(), 'icon' => 'star', 'route' => 'admin.testimonials.index'],
            ],
            'unread' => ContactMessage::where('is_read', false)->count(),
            'messages' => ContactMessage::latest()->take(6)->get(),
            'recentProperties' => Property::with('categories')->latest()->take(5)->get(),
        ]);
    }
}
