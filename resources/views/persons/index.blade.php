@extends('layouts.app')

@section('title', 'Directory')

@section('content')
<div class="px-4 sm:px-0">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-slate-900">Registered Persons</h1>
            <p class="mt-2 text-sm text-slate-600">A live read-only list of profile data synced from Supabase.</p>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="mt-6 p-4 bg-white rounded-lg border border-slate-200 shadow-sm">
        <form action="{{ route('persons.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:items-center md:gap-4">
            <div class="flex-1">
                <label for="search" class="sr-only">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search by name, email, or phone..." class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>

            <div class="w-full md:w-48">
                <label for="gender" class="sr-only">Gender</label>
                <select name="gender" id="gender" class="block w-full rounded-md border-0 py-2.5 px-3 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="">All Genders</option>
                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ request('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Apply Filter
                </button>
                @if(request()->anyFilled(['search', 'gender']))
                    <a href="{{ route('persons.index') }}" class="inline-flex items-center px-4 py-2.5 border border-slate-300 text-sm font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 focus:outline-none">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Responsive UI: Desktop Table / Mobile Cards -->
    <div class="mt-8 flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                
                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-slate-300 bg-white">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:pl-6">Profile</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Demographics</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Created At</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">View</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($persons as $person)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 sm:pl-6">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 shrink-0">
                                                <img class="h-10 w-10 rounded-full object-cover border border-slate-200" 
                                                     src="{{ $person->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($person->full_name).'&background=EBF4FF&color=7F9CF5' }}" 
                                                     alt="{{ $person->full_name }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-slate-900">{{ $person->full_name }}</div>
                                                <div class="text-xs text-slate-400">ID: {{ $person->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                        <div>{{ $person->email ?: 'N/A' }}</div>
                                        <div class="text-xs text-slate-400">{{ $person->phone ?: 'N/A' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800">
                                            {{ $person->gender ?: 'Unspecified' }}
                                        </span>
                                        <div class="mt-1 text-xs text-slate-500">{{ $person->age ? $person->age . ' yrs old' : 'No age provided' }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                        {{ $person->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <a href="{{ route('persons.show', $person->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-sm text-slate-500">
                                        No profiles found in database.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card Layout -->
                <div class="grid grid-cols-1 gap-4 md:hidden px-4">
                    @forelse($persons as $person)
                        <div class="bg-white p-4 rounded-lg shadow-sm border border-slate-200 flex flex-col justify-between">
                            <div class="flex items-center space-x-4">
                                <img class="h-12 w-12 rounded-full object-cover border border-slate-200" 
                                     src="{{ $person->avatar_url ?: 'https://ui-avatars.com/api/?name='.urlencode($person->full_name).'&background=EBF4FF&color=7F9CF5' }}" 
                                     alt="{{ $person->full_name }}">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $person->full_name }}</h3>
                                    <p class="text-xs text-slate-500">{{ $person->email ?: 'No email' }}</p>
                                </div>
                            </div>
                            <div class="mt-4 border-t border-slate-100 pt-3 flex justify-between items-center text-xs text-slate-500">
                                <div>
                                    <span class="font-semibold">Gender:</span> {{ $person->gender ?: 'N/A' }}
                                </div>
                                <a href="{{ route('persons.show', $person->id) }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-900 font-semibold">
                                    View Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-sm text-slate-500">
                            No profiles found in database.
                        </div>
                    @endforelse
                </div>

                <!-- Pagination Container -->
                <div class="mt-6 px-4 sm:px-0">
                    {{ $persons->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection