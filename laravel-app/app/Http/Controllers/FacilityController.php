<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\SportsCenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Facility::class);

        $facilities = Facility::query()
            ->latest()
            ->get();

        return response()->json($facilities);
    }

    public function show(Facility $facility): JsonResponse
    {
        $this->authorize('view', $facility);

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

        $sportsCenter = SportsCenter::findOrFail($validated['sports_center_id']);
        $this->authorize('createForCenter', [Facility::class, $sportsCenter]);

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

        $targetCenter = SportsCenter::findOrFail(
            $validated['sports_center_id'] ?? $facility->sports_center_id
        );
        $this->authorize('createForCenter', [Facility::class, $targetCenter]);

        if (strtolower((string) $request->user()->role) === 'manager'
            && $facility->sports_center_id !== $targetCenter->id) {
            $this->authorize('update', $facility);
        }

        $facility->update($validated);

        return response()->json($facility);
    }

    public function destroy(Facility $facility): JsonResponse
    {
        $this->authorize('delete', $facility);

        $facility->delete();

        return response()->json(null, 204);
    }
}
