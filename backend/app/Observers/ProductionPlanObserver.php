<?php

namespace App\Observers;

use App\Models\ProductionPlan;
use App\Models\ProductionOrder;
use App\Models\ProductionLog;
use Illuminate\Support\Str;

class ProductionPlanObserver
{
    /**
     * Handle the ProductionPlan "updated" event.
     */
    public function updated(ProductionPlan $productionPlan): void
    {
        // Check if status changed to 'approved'
        if ($productionPlan->isDirty('status') && $productionPlan->status === 'approved') {
            $this->createProductionOrder($productionPlan);
        }
    }

    /**
     * Create production order when plan is approved
     */
    private function createProductionOrder(ProductionPlan $plan): void
    {
        // Check if production order already exists for this plan
        if ($plan->productionOrders()->exists()) {
            return;
        }

        $orderData = [
            'order_number' => 'ORDER-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'production_plan_id' => $plan->id,
            'product_id' => $plan->product_id,
            'quantity' => $plan->quantity,
            'start_date' => $plan->start_date,
            'end_date' => $plan->end_date,
            'status' => 'waiting',
            'assigned_by' => $plan->approved_by,
            'assigned_at' => now()
        ];

        $order = ProductionOrder::create($orderData);

        // Log the creation
        ProductionLog::create([
            'production_order_id' => $order->id,
            'action' => 'assigned',
            'old_value' => null,
            'new_value' => 'Auto-created from approved plan',
            'description' => 'Production order automatically created from approved PPIC plan',
            'changed_by' => $plan->approved_by,
            'changed_at' => now()
        ]);
    }
}
