<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserSummaryExport;
use App\Exports\ActivityLogExport;
use App\Exports\UserGrowthExport;
use App\Exports\VerificationStatusExport;
use Carbon\Carbon;

class UserReportController extends Controller
{
    /**
     * Generate user summary report
     */
    public function userSummary(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        // Get data
        $query = User::with('dinas');
        
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $users = $query->get();

        // Calculate statistics
        $stats = [
            'total' => $users->count(),
            'active' => $users->where('email_verified_at', '!=', null)->count(),
            'inactive' => $users->where('email_verified_at', null)->count(),
            'blocked' => $users->where('is_blocked', true)->count(),
            'by_role' => [
                'superadmin' => $users->where('role', 'SUPERADMIN')->count(),
                'admin' => $users->where('role', 'ADMIN')->count(),
                'verifikator' => $users->where('role', 'VERIFIKATOR')->count(),
                'user' => $users->where('role', 'USER')->count(),
            ],
        ];

        $data = [
            'users' => $users,
            'stats' => $stats,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        if ($format === 'pdf') {
            return $this->generateUserSummaryPDF($data);
        } elseif ($format === 'excel') {
            return Excel::download(new UserSummaryExport($data), 'user-summary-' . now()->format('Y-m-d') . '.xlsx');
        }

        return response()->json(['message' => 'Invalid format'], 400);
    }

    /**
     * Generate activity log report
     */
    public function activityLog(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $type = $request->get('type');

        $query = ActivityLog::with('user');
        
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }
        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        $logs = $query->orderBy('created_at', 'desc')->get();

        $stats = [
            'total' => $logs->count(),
            'login' => $logs->where('type', 'login')->count(),
            'logout' => $logs->where('type', 'logout')->count(),
            'create' => $logs->where('type', 'create')->count(),
            'update' => $logs->where('type', 'update')->count(),
            'delete' => $logs->where('type', 'delete')->count(),
        ];

        $data = [
            'logs' => $logs,
            'stats' => $stats,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'type' => $type,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        if ($format === 'pdf') {
            return $this->generateActivityLogPDF($data);
        } elseif ($format === 'excel') {
            return Excel::download(new ActivityLogExport($data), 'activity-log-' . now()->format('Y-m-d') . '.xlsx');
        }

        return response()->json(['message' => 'Invalid format'], 400);
    }

    /**
     * Generate user growth report
     */
    public function userGrowth(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $months = $request->get('months', 6);

        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('id')->format('F Y');
            
            $totalUsers = User::whereYear('created_at', '<=', $date->year)
                ->whereMonth('created_at', '<=', $date->month)
                ->count();
            
            $newUsers = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $data[] = [
                'month' => $monthName,
                'total' => $totalUsers,
                'new' => $newUsers,
            ];
        }

        $reportData = [
            'growth_data' => $data,
            'months' => $months,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        if ($format === 'pdf') {
            return $this->generateUserGrowthPDF($reportData);
        } elseif ($format === 'excel') {
            return Excel::download(new UserGrowthExport($reportData), 'user-growth-' . now()->format('Y-m-d') . '.xlsx');
        }

        return response()->json(['message' => 'Invalid format'], 400);
    }

    /**
     * Generate verification status report
     */
    public function verificationStatus(Request $request)
    {
        $format = $request->get('format', 'pdf');

        $verified = User::whereNotNull('email_verified_at')->get();
        $unverified = User::whereNull('email_verified_at')->get();

        $stats = [
            'total' => User::count(),
            'verified' => $verified->count(),
            'unverified' => $unverified->count(),
            'verification_rate' => User::count() > 0 ? ($verified->count() / User::count()) * 100 : 0,
        ];

        $data = [
            'verified' => $verified,
            'unverified' => $unverified,
            'stats' => $stats,
            'generated_at' => now()->format('d/m/Y H:i'),
        ];

        if ($format === 'pdf') {
            return $this->generateVerificationStatusPDF($data);
        } elseif ($format === 'excel') {
            return Excel::download(new VerificationStatusExport($data), 'verification-status-' . now()->format('Y-m-d') . '.xlsx');
        }

        return response()->json(['message' => 'Invalid format'], 400);
    }

    /**
     * Generate User Summary PDF
     */
    private function generateUserSummaryPDF($data)
    {
        $pdf = Pdf::loadView('reports.user-summary', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('user-summary-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Activity Log PDF
     */
    private function generateActivityLogPDF($data)
    {
        $pdf = Pdf::loadView('reports.activity-log', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('activity-log-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate User Growth PDF
     */
    private function generateUserGrowthPDF($data)
    {
        $pdf = Pdf::loadView('reports.user-growth', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('user-growth-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate Verification Status PDF
     */
    private function generateVerificationStatusPDF($data)
    {
        $pdf = Pdf::loadView('reports.verification-status', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('verification-status-' . now()->format('Y-m-d') . '.pdf');
    }
}
