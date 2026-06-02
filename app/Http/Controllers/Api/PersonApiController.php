<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use Illuminate\Http\Request;

class PersonApiController extends Controller
{
    /**
     * Display all persons
     */
    public function index(Request $request)
    {
        $query = Person::query();

        // Search feature
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%")
                  ->orWhere('phone', 'ilike', "%{$search}%");
            });
        }

        $persons = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'count' => $persons->count(),
            'data' => $persons
        ], 200);
    }

    /**
     * Store a newly created person
     */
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

        $person = Person::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Person created successfully',
            'data' => $person
        ], 201);
    }

    /**
     * Update the specified person
     */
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

        return response()->json([
            'status' => 'success',
            'message' => 'Person updated successfully',
            'data' => $person
        ], 200);
    }

    /**
     * Delete the specified person
     */
    public function destroy($id)
    {
        $person = Person::findOrFail($id);
        $person->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Person deleted successfully',
            'data' => null
        ], 200);
    }
}
