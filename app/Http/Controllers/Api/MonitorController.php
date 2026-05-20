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
    /**
     * List all monitors.
     * Returns a collection of monitor resources.
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => MonitorResource::collection(Monitor::latest('created_at')->get()),
        ], Response::HTTP_OK);
    }

    /**
     * Create a new monitor.
     * Validates the input and returns the created monitor resource.
     * @return JsonResponse
     */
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

    /**
     * Get the monitoring history for a specific monitor.
     * Supports pagination with a customizable 'per_page' query parameter (default: 15, max: 100).
     * @return JsonResponse
     */
    public function history(Request $request, Monitor $monitor): JsonResponse
    {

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
