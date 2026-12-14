<?php

namespace App\Http\Controllers;

use App\Models\SportsCenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SportsCenterController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', SportsCenter::class);

        $sportsCenters = SportsCenter::query()
            ->latest()
            ->get();

        return response()->json($sportsCenters);
    }

    public function show(SportsCenter $sportsCenter): JsonResponse
    {
        $this->authorize('view', $sportsCenter);

        return response()->json($sportsCenter->load('facilities'));
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', SportsCenter::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $sportsCenter = SportsCenter::create($validated);

        return response()->json($sportsCenter, 201);
    }

    public function update(Request $request, SportsCenter $sportsCenter): JsonResponse
    {
        $this->authorize('update', $sportsCenter);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $sportsCenter->update($validated);

        return response()->json($sportsCenter);
    }

    public function destroy(SportsCenter $sportsCenter): JsonResponse
    {
        $this->authorize('delete', $sportsCenter);

        $sportsCenter->delete();

        return response()->json(null, 204);
    }
}
