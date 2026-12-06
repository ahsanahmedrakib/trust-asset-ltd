@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <x-page-hero
        title="Contact Us"
        subtitle="We would love to hear from you. Reach out for project details, site visits or any enquiry."
        crumb="Contact Us" />

    <section class="bg-white py-14 sm:py-16 lg:py-20">
        <div class="container-page grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-14">
            <div class="space-y-6" data-reveal="left">
                <div class="rounded-xl bg-brand-950 p-8 text-white shadow-card">
                    <h2 class="font-display text-2xl font-semibold">Get in Touch</h2>
                    <span class="mt-2 block h-0.5 w-12 rounded bg-silver-400"></span>
                    <ul class="mt-6 space-y-5 text-sm">
                        <li class="flex gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 text-silver-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.28 6.72 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.37c0-.98-.63-1.85-1.56-2.15l-3.06-1.02a2.25 2.25 0 00-2.6.94l-.55.82a12.04 12.04 0 01-6.7-6.7l.82-.55a2.25 2.25 0 00.94-2.6L8.02 3.81A2.25 2.25 0 005.87 2.25H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-white/50">Phone</p>
                                <p class="mt-0.5 font-medium">{{ setting('phone_alt') }}</p>
                                <p class="font-medium">{{ setting('phone') }}</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 text-silver-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            </span>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-white/50">Email</p>
                                <a href="mailto:{{ setting('email') }}" class="mt-0.5 block font-medium hover:text-silver-400">{{ setting('email') }}</a>
                                <a href="mailto:{{ setting('email_alt') }}" class="block font-medium hover:text-silver-400">{{ setting('email_alt') }}</a>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 text-silver-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18 15 15 0 010-18z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-white/50">Website</p>
                                <a href="https://{{ setting('website') }}" target="_blank" rel="noopener" class="mt-0.5 block font-medium hover:text-silver-400">{{ setting('website') }}</a>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 text-silver-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs uppercase tracking-wider text-white/50">Address</p>
                                <p class="mt-0.5 font-medium leading-relaxed">{{ setting('address') }}</p>
                            </div>
                        </li>
                    </ul>
                    <x-socials variant="light" class="mt-7" />
                </div>

                <div class="overflow-hidden rounded-xl shadow-soft ring-1 ring-gray-100">
                    <iframe src="{{ setting('map_embed') }}" width="100%" height="280" style="border:0" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Trust Asset Limited location"></iframe>
                </div>
            </div>

            <div data-reveal="right">
                <div class="rounded-xl bg-white p-6 shadow-card ring-1 ring-gray-100 sm:p-8">
                    <h2 class="font-display text-2xl font-semibold text-brand-950">Send Us a Message</h2>
                    <p class="mt-2 text-sm text-gray-500">Fill in the form below and our team will get back to you as soon as possible.</p>

                    @if ($errors->any())
                        <div class="mt-5 rounded-lg border border-accent-500/30 bg-accent-500/5 p-4 text-sm text-accent-700">
                            Please review the highlighted fields and try again.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="label">Full Name <span class="text-accent-600">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input @error('name') border-accent-500 @enderror" placeholder="Your name">
                                @error('name')<p class="mt-1 text-xs text-accent-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="label">Email Address <span class="text-accent-600">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input @error('email') border-accent-500 @enderror" placeholder="you@example.com">
                                @error('email')<p class="mt-1 text-xs text-accent-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="label">Phone Number</label>
                                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="input" placeholder="+880 1XXX XXXXXX">
                            </div>
                            <div>
                                <label for="subject" class="label">Subject</label>
                                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" class="input" placeholder="How can we help?">
                            </div>
                        </div>

                        <div>
                            <label for="message" class="label">Message <span class="text-accent-600">*</span></label>
                            <textarea id="message" name="message" rows="5" required class="input @error('message') border-accent-500 @enderror" placeholder="Write your message...">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-accent-600">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="btn-accent w-full sm:w-auto">
                            Send Message
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
