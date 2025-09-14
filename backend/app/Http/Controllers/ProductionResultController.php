<?php

namespace App\Http\Controllers;

use App\Models\ProductionResult;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductionResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = ProductionResult::with(['productionOrder.product', 'creator']);

        if ($request->has('production_order_id')) {
            $query->where('production_order_id', $request->production_order_id);
        }

        $results = $query->orderBy('created_at', 'desc')->get();
        return response()->json($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'production_order_id' => 'required|exists:production_orders,id',
            'actual_quantity' => 'required|integer|min:0',
            'rejected_quantity' => 'required|integer|min:0',
            'good_quantity' => 'required|integer|min:0',
            'notes' => 'nullable|string'
        ]);

        // Validate that rejected_quantity + good_quantity = actual_quantity
        if ($validated['rejected_quantity'] + $validated['good_quantity'] !== $validated['actual_quantity']) {
            return response()->json([
                'error' => 'Jumlah reject + jumlah baik harus sama dengan jumlah aktual',
                'details' => [
                    'actual_quantity' => $validated['actual_quantity'],
                    'rejected_quantity' => $validated['rejected_quantity'],
                    'good_quantity' => $validated['good_quantity'],
                    'total' => $validated['rejected_quantity'] + $validated['good_quantity']
                ]
            ], 422);
        }

        $validated['created_by'] = auth()->id();

        $result = ProductionResult::create($validated);
        $result->load(['productionOrder.product', 'creator']);
        
        return response()->json($result, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $result = ProductionResult::with(['productionOrder.product', 'creator'])
            ->findOrFail($id);
        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $result = ProductionResult::findOrFail($id);
        
        $validated = $request->validate([
            'actual_quantity' => 'required|integer|min:0',
            'rejected_quantity' => 'required|integer|min:0',
            'good_quantity' => 'required|integer|min:0',
            'notes' => 'nullable|string'
        ]);

        $result->update($validated);
        $result->load(['productionOrder.product', 'creator']);
        
        return response()->json($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $result = ProductionResult::findOrFail($id);
        $result->delete();
        return response()->json(['message' => 'Production result deleted successfully']);
    }

    /**
     * Get results for a specific production order
     */
    public function getOrderResults(string $orderId): JsonResponse
    {
        $results = ProductionResult::with(['creator'])
            ->where('production_order_id', $orderId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($results);
    }
}
