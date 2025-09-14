<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use App\Models\ProductionResult;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class ProductionReportController extends Controller
{
    /**
     * Get weekly production report
     */
    public function weekly(Request $request): JsonResponse
    {
        $week = $request->input('week');
        if (!$week) {
            return response()->json(['error' => 'Week parameter is required'], 400);
        }

        $startDate = Carbon::parse($week)->startOfWeek();
        $endDate = Carbon::parse($week)->endOfWeek();

        $orders = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $summary = $this->calculateSummary($orders);
        $summary['period'] = $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y');

        return response()->json([
            'summary' => $summary,
            'orders' => $orders
        ]);
    }

    /**
     * Get monthly production report
     */
    public function monthly(Request $request): JsonResponse
    {
        $month = $request->input('month');
        if (!$month) {
            return response()->json(['error' => 'Month parameter is required'], 400);
        }

        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();

        $orders = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $summary = $this->calculateSummary($orders);
        $summary['period'] = $startDate->format('M Y');

        return response()->json([
            'summary' => $summary,
            'orders' => $orders
        ]);
    }

    /**
     * Get production reports with filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator']);

        if ($request->has('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('created_at', '<=', $request->end_date);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        $summary = $this->calculateSummary($orders);

        return response()->json([
            'summary' => $summary,
            'orders' => $orders
        ]);
    }

    /**
     * Download PDF report
     */
    public function downloadPDF(Request $request): JsonResponse
    {
        $data = $this->getReportData($request);
        
        // Generate PDF using a PDF library like DomPDF or similar
        // For now, return JSON with data that can be used to generate PDF on frontend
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
        $data = $this->getReportData($request);
        
        // Generate Excel using a library like PhpSpreadsheet
        // For now, return JSON with data that can be used to generate Excel on frontend
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Excel generation not implemented yet. Use print function instead.'
        ]);
    }

    /**
     * Get report data based on request parameters
     */
    private function getReportData(Request $request)
    {
        $reportType = $request->input('reportType', 'order');
        
        switch ($reportType) {
            case 'order':
                $orderId = $request->input('orderId');
                $order = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
                    ->findOrFail($orderId);
                return [
                    'summary' => $this->calculateSummary([$order]),
                    'orders' => [$order]
                ];
                
            case 'weekly':
                $week = $request->input('weekRange');
                $startDate = Carbon::parse($week)->startOfWeek();
                $endDate = Carbon::parse($week)->endOfWeek();
                $orders = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                return [
                    'summary' => $this->calculateSummary($orders),
                    'orders' => $orders
                ];
                
            case 'monthly':
                $month = $request->input('monthRange');
                $startDate = Carbon::parse($month)->startOfMonth();
                $endDate = Carbon::parse($month)->endOfMonth();
                $orders = ProductionOrder::with(['product', 'assignedUser', 'productionResults.creator'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                return [
                    'summary' => $this->calculateSummary($orders),
                    'orders' => $orders
                ];
                
            default:
                return [
                    'summary' => $this->calculateSummary([]),
                    'orders' => []
                ];
        }
    }

    /**
     * Calculate summary statistics
     */
    private function calculateSummary($orders)
    {
        $totalOrders = $orders->count();
        $totalProduction = 0;
        $totalReject = 0;
        $totalGood = 0;
        $totalTarget = 0;
        $completedOrders = 0;

        foreach ($orders as $order) {
            $totalTarget += $order->quantity;
            
            if ($order->status === 'completed') {
                $completedOrders++;
                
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

        return [
            'totalOrders' => $totalOrders,
            'completedOrders' => $completedOrders,
            'totalProduction' => $totalProduction,
            'totalReject' => $totalReject,
            'totalGood' => $totalGood,
            'totalTarget' => $totalTarget,
            'averageEfficiency' => $averageEfficiency,
            'rejectRate' => $rejectRate,
            'targetAchievement' => $targetAchievement
        ];
    }
}
