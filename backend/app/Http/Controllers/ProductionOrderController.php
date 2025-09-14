<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use App\Models\ProductionPlan;
use App\Models\ProductionLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ProductionOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $orders = ProductionOrder::with(['productionPlan', 'product', 'assignedUser', 'productionResults.creator'])
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($orders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'production_plan_id' => 'required|exists:production_plans,id',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $plan = ProductionPlan::findOrFail($validated['production_plan_id']);
        
        if ($plan->status !== 'approved') {
            return response()->json(['error' => 'Production plan must be approved first'], 400);
        }

        $orderData = [
            'order_number' => 'PO-' . strtoupper(Str::random(8)),
            'production_plan_id' => $plan->id,
            'product_id' => $plan->product_id,
            'quantity' => $plan->quantity,
            'start_date' => $plan->start_date,
            'end_date' => $plan->end_date,
            'status' => 'waiting',
            'assigned_to' => $validated['assigned_to'] ?? null,
            'assigned_by' => auth()->id(),
            'assigned_at' => now()
        ];

        $order = ProductionOrder::create($orderData);
        
        // Update plan status to 'completed'
        $plan->update(['status' => 'completed']);
        
        // Log the creation
        $this->createLog($order->id, 'assigned', null, $order->assigned_to ? 'Assigned to user' : 'Created without assignment');
        
        $order->load(['productionPlan', 'product', 'assignedUser']);
        return response()->json($order, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $order = ProductionOrder::with(['productionPlan', 'product', 'assignedUser', 'productionLogs.changedBy'])
            ->findOrFail($id);
        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $order = ProductionOrder::findOrFail($id);
        
        $validated = $request->validate([
            'status' => 'in:waiting,in_progress,completed,cancelled',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $oldStatus = $order->status;

        $order->update($validated);

        // Log status changes
        if (isset($validated['status']) && $validated['status'] !== $oldStatus) {
            $this->createLog($order->id, 'status_changed', $oldStatus, $validated['status']);
            
            // Set timestamps based on status
            if ($validated['status'] === 'in_progress' && !$order->started_at) {
                $order->update(['started_at' => now()]);
            } elseif ($validated['status'] === 'completed' && !$order->completed_at) {
                $order->update(['completed_at' => now()]);
            }
        }

        $order->load(['productionPlan', 'product', 'assignedUser']);
        return response()->json($order);
    }

    /**
     * Start production
     */
    public function start(string $id): JsonResponse
    {
        $order = ProductionOrder::findOrFail($id);
        
        if ($order->status !== 'waiting') {
            return response()->json(['error' => 'Order must be in waiting status to start'], 400);
        }

        $order->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);

        $this->createLog($order->id, 'started', 'waiting', 'in_progress');
        
        $order->load(['productionPlan', 'product', 'assignedUser']);
        return response()->json($order);
    }

    /**
     * Complete production
     */
    public function complete(Request $request, string $id): JsonResponse
    {
        $order = ProductionOrder::findOrFail($id);
        
        if ($order->status !== 'in_progress') {
            return response()->json(['error' => 'Order must be in progress to complete'], 400);
        }

        $validated = $request->validate([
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

        $order->update([
            'status' => 'completed',
            'notes' => $validated['notes'],
            'completed_at' => now()
        ]);

        // Create production result
        \App\Models\ProductionResult::create([
            'production_order_id' => $order->id,
            'actual_quantity' => $validated['actual_quantity'],
            'rejected_quantity' => $validated['rejected_quantity'],
            'good_quantity' => $validated['good_quantity'],
            'notes' => $validated['notes'],
            'created_by' => auth()->id()
        ]);

        $this->createLog($order->id, 'completed', 'in_progress', 'completed', 'Production completed');
        
        $order->load(['productionPlan', 'product', 'assignedUser']);
        return response()->json($order);
    }

    /**
     * Get production reports
     */
    public function reports(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'period' => 'in:daily,weekly,monthly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $query = ProductionOrder::with(['product', 'assignedUser'])
            ->whereBetween('created_at', [$validated['start_date'], $validated['end_date']]);

        $orders = $query->get();
        
        $report = [
            'period' => $validated['period'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_orders' => $orders->count(),
            'completed_orders' => $orders->where('status', 'selesai')->count(),
            'total_produced' => $orders->sum('quantity_produced'),
            'total_reject' => $orders->sum('quantity_reject'),
            'orders' => $orders
        ];

        return response()->json($report);
    }

    /**
     * Create production log
     */
    private function createLog($orderId, $action, $oldValue, $newValue, $description = null)
    {
        ProductionLog::create([
            'production_order_id' => $orderId,
            'action' => $action,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'description' => $description,
            'changed_by' => auth()->id(),
            'changed_at' => now()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $order = ProductionOrder::findOrFail($id);
        
        if ($order->status !== 'waiting') {
            return response()->json(['error' => 'Cannot delete order in current status'], 400);
        }

        $order->delete();
        return response()->json(['message' => 'Production order deleted successfully']);
    }
}
