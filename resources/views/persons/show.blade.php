@extends('layouts.app')

@section('title', $person->full_name)

@section('content')
<div class="px-4 sm:px-0">
    <div class="mb-6">
        <a href="{{ route('persons.index') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-indigo-600 transition duration-150">
            &larr; Back to Directory
        </a>
    </div>

    <div class="overflow-hidden bg-white shadow sm:rounded-lg border border-slate-200">
        <!-- Profile Banner/Header -->
        <div class="border-b border-slate-200 px-4 py-6 sm:px-6 bg-slate-50/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img class="h-16 w-16 rounded-full object-cover border-2 border-indigo-100 ring-2 ring-indigo-50/50 shadow-sm" 
                         src="{{ $person->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($person->full_name).'&background=EBF4FF&color=7F9CF5' }}" 
                         alt="{{ $person->full_name }}">
                    <div>
                        <h3 class="text-lg font-bold leading-6 text-slate-900">{{ $person->full_name }}</h3>
                        <p class="mt-1 text-xs text-slate-400">Database Record ID: {{ $person->id }}</p>
                    </div>
                </div>
                <div>
                    <span class="inline-flex items-center rounded-md bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-700/10">
                        Supabase Document
                    </span>
                </div>
            </div>
        </div>

        <!-- Detail Data Fields (Applying HCI visual hierarchy principles) -->
        <div class="px-4 py-5 sm:px-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Full Name</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $person->full_name }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Email Address</dt>
                    <dd class="mt-1 text-sm text-indigo-600 hover:underline">
                        @if($person->email)
                            <a href="mailto:{{ $person->email }}">{{ $person->email }}</a>
                        @else
                            <span class="text-slate-400">Not Provided</span>
                        @endif
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Phone Number</dt>
                    <dd class="mt-1 text-sm text-slate-900">
                        @if($person->phone)
                            <a href="tel:{{ $person->phone }}" class="hover:underline text-slate-700">{{ $person->phone }}</a>
                        @else
                            <span class="text-slate-400">Not Provided</span>
                        @endif
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Demographics</dt>
                    <dd class="mt-1 text-sm text-slate-900">
                        <span class="font-semibold">{{ $person->gender ?: 'Unknown' }}</span>, 
                        <span>{{ $person->age ? $person->age . ' years old' : 'No age provided' }}</span>
                    </dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Home/Mailing Address</dt>
                    <dd class="mt-1 text-sm text-slate-900 leading-relaxed">
                        {{ $person->address ?: 'No registered physical address.' }}
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">First Created</dt>
                    <dd class="mt-1 text-sm text-slate-600">
                        {{ $person->created_at->toDayDateTimeString() }}
                        <span class="block text-xs text-slate-400">({{ $person->created_at->diffForHumans() }})</span>
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Last Modified</dt>
                    <dd class="mt-1 text-sm text-slate-600">
                        {{ $person->updated_at->toDayDateTimeString() }}
                        <span class="block text-xs text-slate-400">({{ $person->updated_at->diffForHumans() }})</span>
                    </dd>
                </div>
                @if($person->avatar_url)
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Direct Avatar Resource URL</dt>
                        <dd class="mt-1 text-xs font-mono break-all text-indigo-500 hover:underline">
                            <a href="{{ $person->avatar_url }}" target="_blank" rel="noopener noreferrer">
                                {{ $person->avatar_url }}
                            </a>
                        </dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection