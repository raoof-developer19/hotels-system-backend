<?php

namespace App\Http\Controllers\Api;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $totalRooms = Room::where('tenant_id', $tenantId)->count();
        $availableRooms = Room::where('tenant_id', $tenantId)
            ->where('is_available', true)
            ->where('is_clean', true)
            ->count();
        $occupiedRooms = Room::where('tenant_id', $tenantId)
            ->where('is_available', false)
            ->count();

        $today = now()->toDateString();
        $checkIns = Booking::where('tenant_id', $tenantId)
            ->where('check_in_date', $today)
            ->where('status', 'confirmed')
            ->count();
        $checkOuts = Booking::where('tenant_id', $tenantId)
            ->where('check_out_date', $today)
            ->where('status', 'checked_in')
            ->count();

        $totalGuests = Guest::where('tenant_id', $tenantId)->count();

        $monthlyRevenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $todayRevenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->whereDate('paid_at', $today)
            ->sum('amount');

        $occupancyRate = $totalRooms > 0
            ? round(($occupiedRooms / $totalRooms) * 100, 2)
            : 0;

        $recentBookings = Booking::where('tenant_id', $tenantId)
            ->with(['guest', 'hotel'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $upcomingBookings = Booking::where('tenant_id', $tenantId)
            ->with(['guest', 'hotel'])
            ->where('check_in_date', '>=', $today)
            ->where('status', 'confirmed')
            ->orderBy('check_in_date', 'asc')
            ->limit(10)
            ->get();

        return $this->success([
            'total_rooms' => $totalRooms,
            'available_rooms' => $availableRooms,
            'occupied_rooms' => $occupiedRooms,
            'occupancy_rate' => $occupancyRate,
            'check_ins_today' => $checkIns,
            'check_outs_today' => $checkOuts,
            'total_guests' => $totalGuests,
            'monthly_revenue' => $monthlyRevenue,
            'today_revenue' => $todayRevenue,
            'recent_bookings' => $recentBookings,
            'upcoming_bookings' => $upcomingBookings,
        ], 'Dashboard data retrieved successfully');
    }

    public function revenueChart()
    {
        $tenantId = auth()->user()->tenant_id;
        $year = now()->year;

        // SQLite compatible - use strftime
        $revenue = Payment::where('tenant_id', $tenantId)
            ->where('status', 'completed')
            ->whereYear('paid_at', $year)
            ->select(
                \DB::raw("strftime('%m', paid_at) as month"),
                \DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        $chart = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthKey = str_pad($i, 2, '0', STR_PAD_LEFT);
            $chart[] = [
                'month' => date('M', mktime(0, 0, 0, $i, 1)),
                'revenue' => $revenue[$monthKey] ?? 0
            ];
        }

        return $this->success($chart, 'Revenue chart data retrieved successfully');
    }
    public function occupancyChart()
    {
        $tenantId = auth()->user()->tenant_id;
        $weeks = 4;

        $data = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $date = now()->subWeeks($i);
            $weekStart = $date->copy()->startOfWeek();
            $weekEnd = $date->copy()->endOfWeek();

            $bookings = Booking::where('tenant_id', $tenantId)
                ->whereBetween('check_in_date', [$weekStart, $weekEnd])
                ->orWhereBetween('check_out_date', [$weekStart, $weekEnd])
                ->count();

            $data[] = [
                'week' => 'Week ' . ($weeks - $i),
                'bookings' => $bookings
            ];
        }

        return $this->success($data, 'Occupancy chart data retrieved successfully');
    }
}
