@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Messages')
@section('subheading', 'Enquiries submitted through the contact form')

@section('content')
    <div class="mb-5 flex items-center justify-between">
        <p class="text-sm text-gray-500">{{ $messages->total() }} message{{ $messages->total() === 1 ? '' : 's' }}.</p>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Sender</th>
                        <th class="px-5 py-3 font-semibold">Subject</th>
                        <th class="px-5 py-3 font-semibold">Received</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'bg-brand-50/40' }} transition hover:bg-gray-50">
                            <td class="px-5 py-3">
                                <p class="font-semibold text-gray-800">{{ $message->name }}</p>
                                <p class="text-xs text-gray-400">{{ $message->email }}</p>
                            </td>
                            <td class="px-5 py-3"><p class="max-w-[300px] truncate text-gray-600">{{ $message->subject ?: '(no subject)' }}</p></td>
                            <td class="px-5 py-3 text-gray-500">{{ $message->created_at->format('M d, Y H:i') }}</td>
                            <td class="px-5 py-3">
                                <span class="badge {{ $message->is_read ? 'bg-gray-100 text-gray-500' : 'bg-accent-600/10 text-accent-600' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.messages.show', $message) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 transition hover:border-brand-300 hover:text-brand-800">View</a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-accent-200 px-3 py-1.5 text-xs font-semibold text-accent-600 transition hover:bg-accent-600 hover:text-white">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-gray-400">No messages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($messages->hasPages())
        <div class="mt-6">{{ $messages->links() }}</div>
    @endif
@endsection
