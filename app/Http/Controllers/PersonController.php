<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $query = Person::query();

        // HCI principle: Simple, predictive search to reduce user cognitive load
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'ilike', "%{$search}%") // ilike is case-insensitive in PostgreSQL
                  ->orWhere('email', 'ilike', "%{$search}%")
                  ->orWhere('phone', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        // Fetch records with pagination
        $persons = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('persons.index', compact('persons'));
    }

    public function show($id)
    {
        $person = Person::findOrFail($id);
        return view('persons.show', compact('person'));
    }

    public function create()
    {
        return view('persons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'nullable|string|max:50',
            'email' => 'required|email|unique:persons,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'avatar_url' => 'nullable|string',
        ]);

        Person::create($validated);

        return redirect()->route('persons.index')
            ->with('success', 'Person created successfully');
    }

    public function edit($id)
    {
        $person = Person::findOrFail($id);
        return view('persons.edit', compact('person'));
    }

    public function update(Request $request, $id)
    {
        $person = Person::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'age' => 'nullable|integer',
            'gender' => 'nullable|string|max:50',
            'email' => 'sometimes|required|email|unique:persons,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'avatar_url' => 'nullable|string',
        ]);

        $person->update($validated);

        return redirect()->route('persons.index')
            ->with('success', 'Person updated successfully');
    }

    public function destroy($id)
    {
        $person = Person::findOrFail($id);
        $person->delete();

        return redirect()->route('persons.index')
            ->with('success', 'Person deleted successfully');
    }
}