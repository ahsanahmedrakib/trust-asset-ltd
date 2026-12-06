@extends('layouts.admin')

@section('title', 'Team Members')
@section('heading', 'Team Members')
@section('subheading', 'Manage leadership and management profiles')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <p class="text-sm text-gray-500">{{ $members->total() }} team member{{ $members->total() === 1 ? '' : 's' }}.</p>
        <a href="{{ route('admin.team.create') }}" class="btn-primary">+ Add Member</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Member</th>
                        <th class="px-5 py-3 font-semibold">Designation</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Order</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($members as $member)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ media_url($member->photo, 'images/team/abdul-faiz-chairman.jpeg') }}" alt="" class="h-11 w-11 rounded-full object-cover object-top">
                                    <div>
                                        <p class="max-w-[260px] truncate font-semibold text-gray-800">{{ $member->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $member->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3"><span class="badge bg-brand-50 text-brand-800">{{ $member->designation }}</span></td>
                            <td class="px-5 py-3 text-gray-600">{{ $member->email ?? '—' }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $member->sort_order }}</td>
                            <td class="px-5 py-3"><span class="badge {{ $member->is_active ? 'bg-leaf-600/10 text-leaf-700' : 'bg-gray-100 text-gray-500' }}">{{ $member->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.team.edit', $member) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">Edit</a>
                                    <form method="POST" action="{{ route('admin.team.destroy', $member) }}" onsubmit="return confirm('Delete this team member?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-14 text-center text-sm text-gray-400">No team members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($members->hasPages())
        <div class="mt-6">{{ $members->links() }}</div>
    @endif
@endsection
