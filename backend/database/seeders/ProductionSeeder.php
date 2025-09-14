<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\ProductionOrder;
use App\Models\ProductionLog;
use App\Models\ProductionResult;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create users
        $ppicUser = User::create([
            'name' => 'Staff PPIC',
            'email' => 'ppic@sinko.com',
            'password' => bcrypt('password'),
            'role' => 'ppic'
        ]);

        $managerUser = User::create([
            'name' => 'Manager Produksi',
            'email' => 'manager@sinko.com',
            'password' => bcrypt('password'),
            'role' => 'manager'
        ]);

        $productionUser = User::create([
            'name' => 'Staff Produksi',
            'email' => 'produksi@sinko.com',
            'password' => bcrypt('password'),
            'role' => 'produksi'
        ]);

        // Create products
        $product1 = Product::create([
            'code' => 'PRD001',
            'name' => 'Bolt M8 x 20mm',
            'description' => 'Bolt stainless steel M8 x 20mm',
            'unit' => 'pcs',
            'price' => 2500.00,
            'stock' => 0,
            'min_stock' => 100,
            'is_active' => true
        ]);

        $product2 = Product::create([
            'code' => 'PRD002',
            'name' => 'Nut M8',
            'description' => 'Nut stainless steel M8',
            'unit' => 'pcs',
            'price' => 1500.00,
            'stock' => 0,
            'min_stock' => 200,
            'is_active' => true
        ]);

        $product3 = Product::create([
            'code' => 'PRD003',
            'name' => 'Washer M8',
            'description' => 'Washer stainless steel M8',
            'unit' => 'pcs',
            'price' => 800.00,
            'stock' => 0,
            'min_stock' => 300,
            'is_active' => true
        ]);

        // Create production plans
        $plan1 = ProductionPlan::create([
            'plan_number' => 'PP-20250910-001',
            'product_id' => $product1->id,
            'quantity' => 1000,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(10),
            'status' => 'approved',
            'notes' => 'Produksi bolt untuk proyek A',
            'created_by' => $ppicUser->id,
            'approved_by' => $managerUser->id,
            'approved_at' => now()->subHours(2)
        ]);

        $plan2 = ProductionPlan::create([
            'plan_number' => 'PP-20250910-002',
            'product_id' => $product2->id,
            'quantity' => 800,
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(12),
            'status' => 'approved',
            'notes' => 'Produksi nut untuk proyek B',
            'created_by' => $ppicUser->id,
            'approved_by' => $managerUser->id,
            'approved_at' => now()->subHours(1)
        ]);

        $plan3 = ProductionPlan::create([
            'plan_number' => 'PP-20250910-003',
            'product_id' => $product3->id,
            'quantity' => 1200,
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(15),
            'status' => 'pending',
            'notes' => 'Produksi washer untuk proyek C',
            'created_by' => $ppicUser->id
        ]);

        // Create production orders from approved plans
        $order1 = ProductionOrder::create([
            'order_number' => 'ORDER-20250910-YRGSV4',
            'production_plan_id' => $plan1->id,
            'product_id' => $product1->id,
            'quantity' => 1000,
            'start_date' => $plan1->start_date,
            'end_date' => $plan1->end_date,
            'status' => 'completed',
            'actual_quantity' => 980,
            'rejected_quantity' => 20,
            'assigned_to' => $productionUser->id,
            'assigned_by' => $managerUser->id,
            'assigned_at' => now()->subDays(5),
            'started_at' => now()->subDays(5),
            'completed_at' => now()->subDays(1)
        ]);

        $order2 = ProductionOrder::create([
            'order_number' => 'ORDER-20250910-VEUQOX',
            'production_plan_id' => $plan2->id,
            'product_id' => $product2->id,
            'quantity' => 800,
            'start_date' => $plan2->start_date,
            'end_date' => $plan2->end_date,
            'status' => 'completed',
            'actual_quantity' => 785,
            'rejected_quantity' => 15,
            'assigned_to' => $productionUser->id,
            'assigned_by' => $managerUser->id,
            'assigned_at' => now()->subDays(4),
            'started_at' => now()->subDays(4),
            'completed_at' => now()->subHours(2)
        ]);

        $order3 = ProductionOrder::create([
            'order_number' => 'ORDER-20250910-NEW123',
            'production_plan_id' => $plan1->id,
            'product_id' => $product1->id,
            'quantity' => 500,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(8),
            'status' => 'waiting',
            'assigned_to' => $productionUser->id,
            'assigned_by' => $managerUser->id,
            'assigned_at' => now()->subHours(1)
        ]);

        // Create production logs
        ProductionLog::create([
            'production_order_id' => $order1->id,
            'action' => 'assigned',
            'old_value' => null,
            'new_value' => $productionUser->name,
            'description' => 'Order assigned to Staff Produksi',
            'changed_by' => $managerUser->id,
            'changed_at' => $order1->assigned_at
        ]);

        ProductionLog::create([
            'production_order_id' => $order1->id,
            'action' => 'started',
            'old_value' => 'waiting',
            'new_value' => 'in_progress',
            'description' => 'Production started',
            'changed_by' => $productionUser->id,
            'changed_at' => $order1->started_at
        ]);

        ProductionLog::create([
            'production_order_id' => $order1->id,
            'action' => 'completed',
            'old_value' => 'in_progress',
            'new_value' => 'completed',
            'description' => 'Production completed - 980 good, 20 reject',
            'changed_by' => $productionUser->id,
            'changed_at' => $order1->completed_at
        ]);

        // Create production results
        ProductionResult::create([
            'production_order_id' => $order1->id,
            'actual_quantity' => 980,
            'rejected_quantity' => 20,
            'good_quantity' => 960,
            'notes' => 'Produksi selesai dengan efisiensi 98%',
            'created_by' => $productionUser->id
        ]);

        ProductionResult::create([
            'production_order_id' => $order2->id,
            'actual_quantity' => 785,
            'rejected_quantity' => 15,
            'good_quantity' => 770,
            'notes' => 'Produksi selesai dengan efisiensi 98.1%',
            'created_by' => $productionUser->id
        ]);

        // Update plan status to completed after creating orders
        $plan1->update(['status' => 'completed']);
        $plan2->update(['status' => 'completed']);
    }
}
