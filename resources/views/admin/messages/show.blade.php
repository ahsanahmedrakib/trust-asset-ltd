@extends('layouts.admin')

@section('title', 'Message')
@section('heading', 'Message Details')
@section('subheading', 'Received ' . $message->created_at->format('M d, Y \a\t H:i'))

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <div class="flex items-start justify-between gap-4 border-b border-gray-100 pb-5">
                <div>
                    <h2 class="font-display text-xl font-semibold text-brand-950">{{ $message->subject ?: '(no subject)' }}</h2>
                    <p class="mt-1 text-sm text-gray-500">From <span class="font-semibold text-gray-700">{{ $message->name }}</span> &lt;{{ $message->email }}&gt;</p>
                </div>
                <span class="badge {{ $message->is_read ? 'bg-gray-100 text-gray-500' : 'bg-accent-600/10 text-accent-600' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span>
            </div>
            <p class="mt-5 whitespace-pre-line leading-relaxed text-gray-700">{{ $message->message }}</p>

            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject ?: 'Your enquiry') }}" class="btn-primary">Reply by Email</a>
                <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-outline">{{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}</button>
                </form>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline !border-accent-200 !text-accent-600 hover:!bg-accent-600 hover:!text-white">Delete</button>
                </form>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-soft ring-1 ring-gray-100">
            <h3 class="font-display text-lg font-semibold text-brand-950">Sender Information</h3>
            <dl class="mt-4 space-y-4 text-sm">
                <div>
                    <dt class="text-xs uppercase tracking-wider text-gray-400">Name</dt>
                    <dd class="mt-0.5 font-medium text-gray-800">{{ $message->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-gray-400">Email</dt>
                    <dd class="mt-0.5"><a href="mailto:{{ $message->email }}" class="font-medium text-brand-700 hover:text-accent-600">{{ $message->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-gray-400">Phone</dt>
                    <dd class="mt-0.5 font-medium text-gray-800">{{ $message->phone ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wider text-gray-400">Received</dt>
                    <dd class="mt-0.5 font-medium text-gray-800">{{ $message->created_at->format('F d, Y H:i A') }}</dd>
                </div>
            </dl>
            <a href="{{ route('admin.messages.index') }}" class="btn-outline mt-6 w-full">Back to Messages</a>
        </div>
    </div>
@endsection
