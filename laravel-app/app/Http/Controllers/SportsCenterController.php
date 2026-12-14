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
        $sportsCenters = SportsCenter::query()
            ->latest()
            ->get();

        return response()->json($sportsCenters);
    }

    public function show(SportsCenter $sportsCenter): JsonResponse
    {
        return response()->json($sportsCenter->load('facilities'));
    }

    public function store(Request $request): JsonResponse
    {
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
        $sportsCenter->delete();

        return response()->json(null, 204);
    }
}
