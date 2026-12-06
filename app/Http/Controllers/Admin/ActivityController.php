<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.activities.index', [
            'activities' => Activity::latest('activity_date')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.activities.form', ['activity' => new Activity(['is_published' => true, 'activity_date' => now()])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request, 'image');
        Activity::create($data);

        return redirect()->route('admin.activities.index')->with('success', 'Activity created successfully.');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.form', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request, 'image', $activity->image);
        $activity->update($data);

        return redirect()->route('admin.activities.index')->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $this->deleteImage($activity->image);
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Activity deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'activity_date' => ['nullable', 'date'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
