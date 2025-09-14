<?php

namespace App\Http\Controllers;

use App\Models\ProductionLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductionLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = ProductionLog::with(['productionOrder.product', 'changedBy']);

        if ($request->has('production_order_id')) {
            $query->where('production_order_id', $request->production_order_id);
        }

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->orderBy('changed_at', 'desc')->get();
        return response()->json($logs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'production_order_id' => 'required|exists:production_orders,id',
            'action' => 'required|in:status_changed,quantity_updated,notes_added,assigned,started,completed',
            'old_value' => 'nullable|string',
            'new_value' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $validated['changed_by'] = auth()->id();
        $validated['changed_at'] = now();

        $log = ProductionLog::create($validated);
        $log->load(['productionOrder.product', 'changedBy']);
        
        return response()->json($log, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $log = ProductionLog::with(['productionOrder.product', 'changedBy'])
            ->findOrFail($id);
        return response()->json($log);
    }

    /**
     * Get logs for a specific production order
     */
    public function getOrderLogs(string $orderId): JsonResponse
    {
        $logs = ProductionLog::with(['changedBy'])
            ->where('production_order_id', $orderId)
            ->orderBy('changed_at', 'desc')
            ->get();
        
        return response()->json($logs);
    }

    /**
     * Get logs by action type
     */
    public function getLogsByAction(string $action): JsonResponse
    {
        $logs = ProductionLog::with(['productionOrder.product', 'changedBy'])
            ->where('action', $action)
            ->orderBy('changed_at', 'desc')
            ->get();
        
        return response()->json($logs);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $log = ProductionLog::findOrFail($id);
        
        $validated = $request->validate([
            'description' => 'nullable|string'
        ]);

        $log->update($validated);
        $log->load(['productionOrder.product', 'changedBy']);
        
        return response()->json($log);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $log = ProductionLog::findOrFail($id);
        $log->delete();
        return response()->json(['message' => 'Production log deleted successfully']);
    }
}
