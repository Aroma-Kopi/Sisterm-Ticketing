<?php

namespace App\Http\Controllers;

use App\Http\Resources\DashboardResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
// use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function getStatistic()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $endOfMonth = $currentMonth->copy()->endOfMonth();

        // Filter berdasarkan user jika user role adalah 'user'
        $isUser = auth()->user()->role == 'user';
        $userId = auth()->user()->id;

        $baseQuery = function ($query) use ($currentMonth, $endOfMonth, $isUser, $userId) {
            $query->whereBetween('created_at', [$currentMonth, $endOfMonth]);
            if ($isUser) {
                $query->where('user_id', $userId);
            }
        };

        $totalTicket = Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })->count();
        $activeTicket = Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })
            ->whereNotIn('status', ['resolved', 'rejected'])
            ->count();

        $resolvedTicket = Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })
            ->where('status', 'resolved')
            ->count();

        $averageResolvedTime = Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })
            ->where('status', 'resolved')
            ->whereNotNull('completed_at')
            ->select(DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, completed_at)) as avg_time'))
            ->value('avg_time') ?? 0;

        $statusDistribution = [
            'open' => Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })->where('status', 'open')->count(),
            'onProgress' => Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })->where('status', 'onProgress')->count(),
            'resolved' => Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })->where('status', 'resolved')->count(),
            'rejected' => Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })->where('status', 'rejected')->count(),
        ];

        $recentTickets = Ticket::where(function ($q) use ($baseQuery) { $baseQuery($q); })
            ->with('user')
            ->latest('created_at')
            ->limit(6)
            ->get();

        $dashboardData = [
            'total_ticket' => $totalTicket,
            'active_ticket' => $activeTicket,
            'resolved_ticket' => $resolvedTicket,
            'avg_resolution_time' => round($averageResolvedTime, 1),
            'status_distribution' => $statusDistribution,
            'recent_tickets' => TicketResource::collection($recentTickets),
        ];

        return response()->json([
            'message' => 'Berhasil menampilkan dashboard',
            'data' => new DashboardResource($dashboardData)
        ]);
    }
}
