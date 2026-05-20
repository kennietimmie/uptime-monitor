<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMonitorRequest;
use App\Http\Resources\MonitorCheckResource;
use App\Http\Resources\MonitorResource;
use App\Models\Monitor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MonitorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => MonitorResource::collection(Monitor::latest('created_at')->get()),
        ], Response::HTTP_OK);
    }

    public function store(StoreMonitorRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $monitor = Monitor::create([
            'url' => $validated['url'],
            'check_interval' => $validated['check_interval'] ?? 5,
            'threshold' => $validated['threshold'] ?? 3,
        ]);

        return response()->json([
            'data' => new MonitorResource($monitor),
        ], Response::HTTP_CREATED);
    }

    public function history(Request $request, Monitor $monitor): JsonResponse
    {

        // if (! $monitor->exists) {
        //     return response()->json([
        //         'message' => 'Monitor not found.',
        //     ], Response::HTTP_NOT_FOUND);
        // }

        $perPage = min((int) $request->input('per_page', 15), 100);

        $history = $monitor->checks()->latest('checked_at')->paginate($perPage);

        return response()->json([
            'data' => MonitorCheckResource::collection($history->items()),
            'meta' => [
                'current_page' => $history->currentPage(),
                'per_page' => $history->perPage(),
                'total' => $history->total(),
            ],
        ], Response::HTTP_OK);
    }
}
