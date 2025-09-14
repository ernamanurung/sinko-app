<?php

namespace App\Http\Controllers;

use App\Models\ProductionPlan;
use App\Models\ProductionOrder;
use App\Models\ProductionResult;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class PPICReportController extends Controller
{
    /**
     * Get weekly PPIC report
     */
    public function weekly(Request $request): JsonResponse
    {
        $week = $request->input('week');
        if (!$week) {
            return response()->json(['error' => 'Week parameter is required'], 400);
        }

        $startDate = Carbon::parse($week)->startOfWeek();
        $endDate = Carbon::parse($week)->endOfWeek();

        $data = $this->getPPICReportData($startDate, $endDate);
        $data['period'] = $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y');

        return response()->json($data);
    }

    /**
     * Get monthly PPIC report
     */
    public function monthly(Request $request): JsonResponse
    {
        $month = $request->input('month');
        if (!$month) {
            return response()->json(['error' => 'Month parameter is required'], 400);
        }

        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();

        $data = $this->getPPICReportData($startDate, $endDate);
        $data['period'] = $startDate->format('M Y');

        return response()->json($data);
    }

    /**
     * Get quarterly PPIC report
     */
    public function quarterly(Request $request): JsonResponse
    {
        $quarter = $request->input('quarter');
        if (!$quarter) {
            return response()->json(['error' => 'Quarter parameter is required'], 400);
        }

        // Parse quarter (e.g., "Q1-2024")
        $parts = explode('-', $quarter);
        $quarterNum = (int) str_replace('Q', '', $parts[0]);
        $year = (int) $parts[1];

        $startDate = Carbon::create($year, ($quarterNum - 1) * 3 + 1, 1)->startOfMonth();
        $endDate = $startDate->copy()->addMonths(2)->endOfMonth();

        $data = $this->getPPICReportData($startDate, $endDate);
        $data['period'] = $quarter;

        return response()->json($data);
    }

    /**
     * Get yearly PPIC report
     */
    public function yearly(Request $request): JsonResponse
    {
        $year = $request->input('year');
        if (!$year) {
            return response()->json(['error' => 'Year parameter is required'], 400);
        }

        $startDate = Carbon::create($year, 1, 1)->startOfYear();
        $endDate = Carbon::create($year, 12, 31)->endOfYear();

        $data = $this->getPPICReportData($startDate, $endDate);
        $data['period'] = $year;

        return response()->json($data);
    }

    /**
     * Download PDF report
     */
    public function downloadPDF(Request $request): JsonResponse
    {
        $data = $this->getPPICReportDataFromRequest($request);
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'PDF generation not implemented yet. Use print function instead.'
        ]);
    }

    /**
     * Download Excel report
     */
    public function downloadExcel(Request $request): JsonResponse
    {
        $data = $this->getPPICReportDataFromRequest($request);
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Excel generation not implemented yet. Use print function instead.'
        ]);
    }

    /**
     * Get PPIC report data for date range
     */
    private function getPPICReportData($startDate, $endDate)
    {
        // Get production plans
        $plans = ProductionPlan::with(['product', 'creator', 'approver'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        // Get production orders
        $orders = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        // Calculate summary
        $summary = $this->calculatePPICSummary($plans, $orders);

        // Product analysis
        $productAnalysis = $this->calculateProductAnalysis($plans, $orders);

        return [
            'summary' => $summary,
            'plans' => $plans,
            'orders' => $orders,
            'productAnalysis' => $productAnalysis
        ];
    }

    /**
     * Get PPIC report data from request
     */
    private function getPPICReportDataFromRequest(Request $request)
    {
        $reportType = $request->input('reportType', 'weekly');
        
        switch ($reportType) {
            case 'weekly':
                $week = $request->input('weekRange');
                $startDate = Carbon::parse($week)->startOfWeek();
                $endDate = Carbon::parse($week)->endOfWeek();
                break;
                
            case 'monthly':
                $month = $request->input('monthRange');
                $startDate = Carbon::parse($month)->startOfMonth();
                $endDate = Carbon::parse($month)->endOfMonth();
                break;
                
            case 'quarterly':
                $quarter = $request->input('quarterRange');
                $parts = explode('-', $quarter);
                $quarterNum = (int) str_replace('Q', '', $parts[0]);
                $year = (int) $parts[1];
                $startDate = Carbon::create($year, ($quarterNum - 1) * 3 + 1, 1)->startOfMonth();
                $endDate = $startDate->copy()->addMonths(2)->endOfMonth();
                break;
                
            case 'yearly':
                $year = $request->input('yearRange');
                $startDate = Carbon::create($year, 1, 1)->startOfYear();
                $endDate = Carbon::create($year, 12, 31)->endOfYear();
                break;
                
            default:
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
        }

        return $this->getPPICReportData($startDate, $endDate);
    }

    /**
     * Calculate PPIC summary statistics
     */
    private function calculatePPICSummary($plans, $orders)
    {
        $totalPlans = $plans->count();
        $approvedPlans = $plans->where('status', 'approved')->count();
        $totalOrders = $orders->count();
        $completedOrders = $orders->where('status', 'completed')->count();
        
        $totalProduction = 0;
        $totalReject = 0;
        $totalGood = 0;
        $totalTarget = 0;
        $onTimeOrders = 0;

        foreach ($orders as $order) {
            $totalTarget += $order->quantity;
            
            if ($order->status === 'completed') {
                // Check if completed on time
                if ($order->completed_at && $order->completed_at <= $order->end_date) {
                    $onTimeOrders++;
                }
                
                if ($order->productionResults && $order->productionResults->count() > 0) {
                    $result = $order->productionResults->first();
                    $totalProduction += $result->actual_quantity;
                    $totalReject += $result->rejected_quantity;
                    $totalGood += $result->good_quantity;
                }
            }
        }

        $averageEfficiency = $totalTarget > 0 ? round(($totalProduction / $totalTarget) * 100, 2) : 0;
        $rejectRate = $totalProduction > 0 ? round(($totalReject / $totalProduction) * 100, 2) : 0;
        $targetAchievement = $totalTarget > 0 ? round(($totalProduction / $totalTarget) * 100, 2) : 0;
        $onTimeDelivery = $completedOrders > 0 ? round(($onTimeOrders / $completedOrders) * 100, 2) : 0;
        $qualityRate = $totalProduction > 0 ? round(($totalGood / $totalProduction) * 100, 2) : 0;
        $goodProductRate = $totalProduction > 0 ? round(($totalGood / $totalProduction) * 100, 2) : 0;
        $resourceUtilization = $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100, 2) : 0;

        return [
            'totalPlans' => $totalPlans,
            'approvedPlans' => $approvedPlans,
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'totalProduction' => $totalProduction,
            'totalReject' => $totalReject,
            'totalGood' => $totalGood,
            'totalTarget' => $totalTarget,
            'averageEfficiency' => $averageEfficiency,
            'rejectRate' => $rejectRate,
            'targetAchievement' => $targetAchievement,
            'onTimeDelivery' => $onTimeDelivery,
            'qualityRate' => $qualityRate,
            'goodProductRate' => $goodProductRate,
            'resourceUtilization' => $resourceUtilization
        ];
    }

    /**
     * Calculate product analysis
     */
    private function calculateProductAnalysis($plans, $orders)
    {
        $productData = [];

        // Group by product
        $planGroups = $plans->groupBy('product_id');
        $orderGroups = $orders->groupBy('product_id');

        foreach ($planGroups as $productId => $productPlans) {
            $product = $productPlans->first()->product;
            $productOrders = $orderGroups->get($productId, collect());
            
            $totalPlans = $productPlans->sum('quantity');
            $totalOrders = $productOrders->sum('quantity');
            $totalProduction = 0;
            $totalReject = 0;

            foreach ($productOrders as $order) {
                if ($order->productionResults && $order->productionResults->count() > 0) {
                    $result = $order->productionResults->first();
                    $totalProduction += $result->actual_quantity;
                    $totalReject += $result->rejected_quantity;
                }
            }

            $efficiency = $totalOrders > 0 ? round(($totalProduction / $totalOrders) * 100, 2) : 0;
            $rejectRate = $totalProduction > 0 ? round(($totalReject / $totalProduction) * 100, 2) : 0;

            $productData[] = [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
                'unit' => $product->unit,
                'totalPlans' => $totalPlans,
                'totalOrders' => $totalOrders,
                'totalProduction' => $totalProduction,
                'efficiency' => $efficiency,
                'rejectRate' => $rejectRate
            ];
        }

        return $productData;
    }
}
