<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductionPlan;

class TestNewPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users
        $ppicUser = User::where('email', 'ppic@sinko.com')->first();
        $managerUser = User::where('email', 'manager@sinko.com')->first();
        
        // Get existing product
        $product = Product::where('code', 'PRD001')->first();

        // Create a new production plan
        $newPlan = ProductionPlan::create([
            'plan_number' => 'PP-20250914-NEW002',
            'product_id' => $product->id,
            'quantity' => 750,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(8),
            'status' => 'pending',
            'notes' => 'Rencana produksi baru untuk test auto-create order',
            'created_by' => $ppicUser->id
        ]);

        echo "Created new plan: {$newPlan->plan_number}\n";
        echo "Status: {$newPlan->status}\n";

        // Approve the plan (this should trigger the observer)
        $newPlan->update([
            'status' => 'approved',
            'approved_by' => $managerUser->id,
            'approved_at' => now()
        ]);

        echo "Plan approved! Status: {$newPlan->status}\n";

        // Check if production order was created
        $productionOrders = $newPlan->productionOrders;
        echo "Production orders created: " . $productionOrders->count() . "\n";
        
        if ($productionOrders->count() > 0) {
            foreach ($productionOrders as $order) {
                echo "Order: {$order->order_number} - Status: {$order->status}\n";
            }
        }
    }
}
