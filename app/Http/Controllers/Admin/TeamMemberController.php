<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.team.index', [
            'members' => TeamMember::orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.team.form', ['member' => new TeamMember(['is_active' => true, 'is_leadership' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo'] = $this->uploadImage($request, 'photo');
        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member created successfully.');
    }

    public function edit(TeamMember $member)
    {
        return view('admin.team.form', compact('member'));
    }

    public function update(Request $request, TeamMember $member)
    {
        $data = $this->validated($request);
        $data['photo'] = $this->uploadImage($request, 'photo', $member->photo);
        $member->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $member)
    {
        $this->deleteImage($member->photo);
        $member->delete();

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'designation' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:60'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_leadership'] = $request->boolean('is_leadership');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
