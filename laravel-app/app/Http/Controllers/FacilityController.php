<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index(): JsonResponse
    {
        $facilities = Facility::query()
            ->latest()
            ->get();

        return response()->json($facilities);
    }

    public function show(Facility $facility): JsonResponse
    {
        return response()->json($facility->load('sportsCenter', 'sportType'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sports_center_id' => ['required', 'integer', 'exists:sports_centers,id'],
            'sport_type_id' => ['required', 'exists:sport_types,id'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $facility = Facility::create($validated);

        return response()->json($facility, 201);
    }

    public function update(Request $request, Facility $facility): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'sports_center_id' => ['sometimes', 'required', 'integer', 'exists:sports_centers,id'],
            'sport_type_id' => ['sometimes', 'required', 'exists:sport_types,id'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $facility->update($validated);

        return response()->json($facility);
    }

    public function destroy(Facility $facility): JsonResponse
    {
        $facility->delete();

        return response()->json(null, 204);
    }
}
