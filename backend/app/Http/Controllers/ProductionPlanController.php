<?php

namespace App\Http\Controllers;

use App\Models\ProductionPlan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ProductionPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $plans = ProductionPlan::with(['product', 'creator', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($plans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string'
        ]);

        $validated['plan_number'] = 'PP-' . strtoupper(Str::random(8));
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'draft';

        $plan = ProductionPlan::create($validated);
        $plan->load(['product', 'creator']);
        
        return response()->json($plan, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $plan = ProductionPlan::with(['product', 'creator', 'approver', 'productionOrders'])
            ->findOrFail($id);
        return response()->json($plan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $plan = ProductionPlan::findOrFail($id);
        
        // Only allow updates if status is 'draft' or 'pending'
        if (!in_array($plan->status, ['draft', 'pending'])) {
            return response()->json(['error' => 'Cannot update plan in current status'], 400);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string'
        ]);

        $plan->update($validated);
        $plan->load(['product', 'creator']);
        
        return response()->json($plan);
    }

    /**
     * Submit plan for approval
     */
    public function submitForApproval(string $id): JsonResponse
    {
        $plan = ProductionPlan::findOrFail($id);
        
        if ($plan->status !== 'draft') {
            return response()->json(['error' => 'Plan can only be submitted from draft status'], 400);
        }

        $plan->update(['status' => 'pending']);
        $plan->load(['product', 'creator']);
        
        return response()->json($plan);
    }

    /**
     * Approve or reject plan
     */
    public function approveOrReject(Request $request, string $id): JsonResponse
    {
        $plan = ProductionPlan::findOrFail($id);
        
        if ($plan->status !== 'pending') {
            return response()->json(['error' => 'Plan is not waiting for approval'], 400);
        }

        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'rejection_reason' => 'required_if:action,reject|nullable|string'
        ]);

        if ($validated['action'] === 'approve') {
            $plan->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);
        } else {
            $plan->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'rejection_reason' => $validated['rejection_reason']
            ]);
        }

        $plan->load(['product', 'creator', 'approver']);
        return response()->json($plan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $plan = ProductionPlan::findOrFail($id);
        
        if (!in_array($plan->status, ['draft', 'rejected'])) {
            return response()->json(['error' => 'Cannot delete plan in current status'], 400);
        }

        $plan->delete();
        return response()->json(['message' => 'Production plan deleted successfully']);
    }
}
