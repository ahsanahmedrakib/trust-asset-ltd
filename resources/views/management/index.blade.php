@extends('layouts.app')

@section('title', 'Management')

@section('content')
    <x-page-hero title="Our Management"
        subtitle="Experienced leaders guiding Trust Asset Limited with vision, integrity and a commitment to quality."
        crumb="Management" />

    <section class="bg-brand-50 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-brand-400"></span> Leadership Team <span
                        class="h-px w-8 bg-brand-400"></span></p>
                <h2 class="section-title mt-3">The People Behind Trust Asset</h2>
                <p class="mt-3 text-sm text-gray-500">Decades of combined experience in the armed forces, engineering,
                    business and real estate development.</p>
            </div>

            <div class="mt-12 space-y-8">
                @foreach ($members as $index => $member)
                    <article
                        class="group grid overflow-hidden rounded-xl bg-white shadow-soft ring-1 ring-gray-100 lg:grid-cols-[320px_1fr]"
                        data-reveal="{{ $index % 2 === 0 ? 'left' : 'right' }}">
                        <a href="{{ route('management.show', $member) }}"
                            class="relative block min-h-75 overflow-hidden bg-brand-100">
                            <img src="{{ media_url($member->photo, 'images/team/abdul-faiz-chairman.jpeg') }}"
                                alt="{{ $member->name }}"
                                class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-105">
                            <span class="absolute inset-0 bg-linear-to-t from-brand-50/40 to-transparent"></span>
                        </a>
                        <div class="flex flex-col justify-center p-6 sm:p-9">
                            <span class="badge w-fit bg-brand-50 text-brand-800">{{ $member->designation }}</span>
                            <h3 class="mt-4 font-display text-2xl font-semibold text-brand-950 sm:text-3xl">
                                <a href="{{ route('management.show', $member) }}"
                                    class="transition hover:text-brand-600">{{ $member->name }}</a>
                            </h3>
                            <p class="mt-4 line-clamp-3 leading-relaxed text-gray-600">{{ $member->bio }}</p>
                            <div class="mt-6 flex flex-wrap items-center gap-4">
                                <a href="{{ route('management.show', $member) }}" class="btn-primary">Read Full Profile</a>
                                @if ($member->email)
                                    <a href="mailto:{{ $member->email }}"
                                        class="text-sm font-medium text-brand-700 hover:text-brand-600">{{ $member->email }}</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Business Activity --}}
    <section class="bg-brand-100/70 py-16 sm:py-20 lg:py-24">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center" data-reveal="up">
                <p class="section-eyebrow justify-center"><span class="h-px w-8 bg-brand-400"></span> Corporate Information
                    <span class="h-px w-8 bg-brand-400"></span></p>
                <h2 class="section-title mt-3">Business Activity</h2>
                <p class="mt-3 text-sm text-gray-500">Key registration, licensing and contact details of Trust Asset Ltd.
                </p>
            </div>

            @php
                $rows = [
                    ['Name of the Company', 'Trust Asset Ltd'],
                    ['Name of the Chairman', 'W/Cdr Khondaker Abul Faiz Md Mohibullah, psc (Retd)'],
                    ['Name of the Managing Director', 'Maisha Farzana'],
                    ['No. of Director', '02 (Two)'],
                    ['Registered Address', 'House-1244 (5th Floor), Road - 09, DOHS, Mirpur, Dhaka-1216'],
                    ['Operational Address', 'House-1244 (5th Floor), Road - 09, DOHS, Mirpur, Dhaka-1216'],
                    [
                        'Establishment',
                        'Incorporated under the Companies Act -1994 as a Private company Limited by Shares under RJSC in 2009',
                    ],
                    ['Certificate of Incorporation No.', 'C-80900/09'],
                    ['VAT Registered No.', '19011078046'],
                    ['E-TIN', '815949657530'],
                    ['Trade License No.', '2049914'],
                    ['Cantt Board Trade License No.', '156/2011-2012'],
                    ['REHAB Membership No.', '1221/12'],
                    ['RAJUK Membership No.', 'RAJUK/DC/REDMR-000426'],
                    ['Civil Aviation (CAAB) License No.', '102-2469'],
                    ['MES Index No.', 'C-616 (AIR)'],
                    ['IRC No', 'BA-188474, Dt. 25/09/14'],
                    [
                        'Bank Info',
                        'Al-Arafah Islami Bank Ltd. Sonargaon Janapath Br. A/C No-0981020007662; Trust Bank Ltd., Mirpur Br, A/C No-0028-0210012616',
                    ],
                    ['Email', 'k_mohibullah_bd@hotmail.com, m.gm@trustassetbd.net, info@trustassetbd.net'],
                    ['Website', 'www.trustassetbd.net'],
                    ['Contact No.', '02-58071163-65 / +88-01924588707'],
                ];
            @endphp

            <div class="mt-10 overflow-hidden rounded-xl bg-white shadow-card ring-1 ring-gray-100" data-reveal="up">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-160 border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-brand-600 text-white">
                                <th class="w-1/3 px-6 py-4 font-semibold">Name of the Company</th>
                                <th class="px-6 py-4 font-semibold">Trust Asset Ltd</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $i => [$label, $value])
                                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} border-t border-gray-100">
                                    <td class="px-6 py-3.5 font-medium text-brand-900">{{ $label }}</td>
                                    <td class="px-6 py-3.5 text-gray-600">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
