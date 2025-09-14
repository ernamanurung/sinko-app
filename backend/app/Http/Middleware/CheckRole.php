<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $userRole = $request->user()->role;

        // Manager can access all modules except production actions
        if ($userRole === 'manager' && $role !== 'produksi') {
            return $next($request);
        }

        // For production actions, only production role can access
        if ($role === 'produksi' && $userRole !== 'produksi') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Only production staff can perform this action.'
            ], 403);
        }

        // Check if user role matches required role
        if ($userRole !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Insufficient permissions.'
            ], 403);
        }

        return $next($request);
    }
}
