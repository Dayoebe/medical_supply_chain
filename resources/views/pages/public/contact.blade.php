@extends('layouts.public')

@section('title', 'Contact | Luminary')
@section('description', 'Contact the Luminary implementation team for regulatory programs, national rollouts, private networks, and API integrations.')

@section('content')
    <section class="bg-zinc-950 py-20 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.78fr_0.22fr] lg:items-end lg:px-8">
            <div class="max-w-4xl">
                <p class="text-sm font-extrabold uppercase tracking-[0.22em] text-amber-200">Contact</p>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">Plan a production rollout.</h1>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-zinc-300">Send your implementation context and the team will respond with next steps for regulatory program setup, organization onboarding, data migration, API integrations, and deployment.</p>
            </div>
            <div class="grid grid-cols-3 gap-2 lg:block lg:space-y-2">
                <div class="h-14 bg-cyan-300"></div>
                <div class="h-14 bg-amber-300"></div>
                <div class="h-14 bg-rose-500"></div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.82fr_1.18fr] lg:px-8">
            <aside class="space-y-5">
                <div class="border border-zinc-200 bg-stone-50 p-6">
                    <div class="h-1 w-12 bg-cyan-300"></div>
                    <h2 class="mt-4 text-lg font-extrabold text-zinc-950">Global implementation desk</h2>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-zinc-600">
                        <p>Email: implementation@luminary.health</p>
                        <p>Coverage: Regional programs across Africa, Europe, the Middle East, Asia-Pacific, and the Americas.</p>
                        <p>Response window: Two business days for qualified production inquiries.</p>
                    </div>
                </div>

                <div class="border border-zinc-950 bg-zinc-950 p-6 text-white">
                    <div class="h-1 w-12 bg-amber-300"></div>
                    <h2 class="mt-4 text-lg font-extrabold">Useful context to include</h2>
                    <ul class="mt-4 space-y-3 text-sm leading-7 text-zinc-300">
                        <li>Number of manufacturers and pharmacies to onboard.</li>
                        <li>Existing medicine registration and licensing records.</li>
                        <li>Expected monthly batch and unit volume.</li>
                        <li>Regulatory Program, National Rollout, Private Network, or API Integrations priority.</li>
                    </ul>
                </div>
            </aside>

            <form method="POST" action="{{ route('contact.store') }}" class="border border-zinc-200 bg-stone-50 p-6 shadow-sm">
                @csrf
                <div class="absolute left-[-9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                @if (session('status'))
                    <div class="mb-5 border border-cyan-200 bg-cyan-50 px-4 py-3 text-sm font-semibold text-zinc-900">{{ session('status') }}</div>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="text-sm font-bold text-zinc-800">Full name</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        @error('name') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="organization" class="text-sm font-bold text-zinc-800">Organization</label>
                        <input id="organization" name="organization" value="{{ old('organization') }}" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        @error('organization') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="email" class="text-sm font-bold text-zinc-800">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        @error('email') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="phone" class="text-sm font-bold text-zinc-800">Phone</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        @error('phone') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="role" class="text-sm font-bold text-zinc-800">Your role</label>
                        <select id="role" name="role" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                            <option value="">Select role</option>
                            @foreach (['Regulator', 'Manufacturer', 'Pharmacy', 'Technology partner', 'Other'] as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                            @endforeach
                        </select>
                        @error('role') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="subject" class="text-sm font-bold text-zinc-800">Subject</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">
                        @error('subject') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="text-sm font-bold text-zinc-800">Message</label>
                        <textarea id="message" name="message" rows="6" class="mt-1 w-full rounded-md border-zinc-300 bg-white text-sm shadow-sm focus:border-cyan-500 focus:ring-cyan-500">{{ old('message') }}</textarea>
                        @error('message') <div class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button class="rounded-md bg-zinc-950 px-5 py-3 text-sm font-extrabold text-white shadow-sm hover:bg-zinc-800">Send Message</button>
                </div>
            </form>
        </div>
    </section>
@endsection
