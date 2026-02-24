<?php

namespace App\Http\Controllers;

use App\Models\PermitSubmission;
use App\Models\User;
use App\Models\Dinas;
use App\Models\PermitTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $request->input('period', 'this_month');
        
        // Get date range based on period
        $dateRange = $this->getDateRange($period);
        
        // Submissions statistics
        $submissions = $this->getSubmissionsStats($dateRange);
        
        // Performance statistics
        $performance = $this->getPerformanceStats($dateRange);
        
        // User statistics
        $users = $this->getUserStats($dateRange);
        
        // By Dinas
        $byDinas = $this->getByDinas($dateRange);
        
        // By Template
        $byTemplate = $this->getByTemplate($dateRange);
        
        // Monthly Trend
        $monthlyTrend = $this->getMonthlyTrend($dateRange);
        
        return response()->json([
            'success' => true,
            'data' => [
                'submissions' => $submissions,
                'performance' => $performance,
                'users' => $users,
                'by_dinas' => $byDinas,
                'by_template' => $byTemplate,
                'monthly_trend' => $monthlyTrend,
            ]
        ]);
    }
    
    private function getDateRange($period)
    {
        $now = Carbon::now();
        
        switch ($period) {
            case 'today':
                return [
                    'start' => $now->copy()->startOfDay(),
                    'end' => $now->copy()->endOfDay(),
                ];
            case 'this_week':
                return [
                    'start' => $now->copy()->startOfWeek(),
                    'end' => $now->copy()->endOfWeek(),
                ];
            case 'this_month':
                return [
                    'start' => $now->copy()->startOfMonth(),
                    'end' => $now->copy()->endOfMonth(),
                ];
            case 'last_month':
                return [
                    'start' => $now->copy()->subMonth()->startOfMonth(),
                    'end' => $now->copy()->subMonth()->endOfMonth(),
                ];
            case 'this_year':
                return [
                    'start' => $now->copy()->startOfYear(),
                    'end' => $now->copy()->endOfYear(),
                ];
            case 'all':
            default:
                return [
                    'start' => null,
                    'end' => null,
                ];
        }
    }
    
    private function getSubmissionsStats($dateRange)
    {
        $query = PermitSubmission::query();
        
        if ($dateRange['start'] && $dateRange['end']) {
            $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        }
        
        $total = $query->count();
        $approved = $query->clone()->where('status', 'APPROVED')->count();
        $rejected = $query->clone()->where('status', 'REJECTED')->count();
        $pending = $query->clone()->whereIn('status', ['SUBMITTED', 'VERIFIED'])->count();
        
        $approvalRate = $total > 0 ? round(($approved / $total) * 100, 1) : 0;
        $rejectionRate = $total > 0 ? round(($rejected / $total) * 100, 1) : 0;
        
        return [
            'total' => $total,
            'approved' => $approved,
            'rejected' => $rejected,
            'pending' => $pending,
            'approval_rate' => $approvalRate,
            'rejection_rate' => $rejectionRate,
        ];
    }
    
    private function getPerformanceStats($dateRange)
    {
        $query = PermitSubmission::query()
            ->whereNotNull('verified_at')
            ->whereNotNull('approved_at');
        
        if ($dateRange['start'] && $dateRange['end']) {
            $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        }
        
        $submissions = $query->get();
        
        if ($submissions->isEmpty()) {
            return [
                'avg_verification_time' => 0,
                'avg_approval_time' => 0,
                'avg_total_time' => 0,
                'fastest_process' => 0,
                'slowest_process' => 0,
            ];
        }
        
        $verificationTimes = [];
        $approvalTimes = [];
        $totalTimes = [];
        
        foreach ($submissions as $submission) {
            $createdAt = Carbon::parse($submission->created_at);
            $verifiedAt = Carbon::parse($submission->verified_at);
            $approvedAt = Carbon::parse($submission->approved_at);
            
            $verificationTime = $createdAt->diffInDays($verifiedAt);
            $approvalTime = $verifiedAt->diffInDays($approvedAt);
            $totalTime = $createdAt->diffInDays($approvedAt);
            
            $verificationTimes[] = $verificationTime;
            $approvalTimes[] = $approvalTime;
            $totalTimes[] = $totalTime;
        }
        
        return [
            'avg_verification_time' => round(array_sum($verificationTimes) / count($verificationTimes)),
            'avg_approval_time' => round(array_sum($approvalTimes) / count($approvalTimes)),
            'avg_total_time' => round(array_sum($totalTimes) / count($totalTimes)),
            'fastest_process' => min($totalTimes),
            'slowest_process' => max($totalTimes),
        ];
    }
    
    private function getUserStats($dateRange)
    {
        $totalUsers = User::count();
        
        $newUsersQuery = User::query();
        if ($dateRange['start'] && $dateRange['end']) {
            $newUsersQuery->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        } else {
            // Default to this month if no range
            $newUsersQuery->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ]);
        }
        $newUsersThisMonth = $newUsersQuery->count();
        
        // Active users (users who have created submissions in last 30 days)
        $activeUserIds = PermitSubmission::where('created_at', '>=', Carbon::now()->subDays(30))
            ->distinct()
            ->pluck('user_id');
        $activeUsers = $activeUserIds->count();
        
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        
        return [
            'total_users' => $totalUsers,
            'new_users_this_month' => $newUsersThisMonth,
            'active_users' => $activeUsers,
            'verified_users' => $verifiedUsers,
        ];
    }
    
    private function getByDinas($dateRange)
    {
        $query = PermitSubmission::query()
            ->select(
                'dinas.name as dinas_name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN permit_submissions.status = "APPROVED" THEN 1 ELSE 0 END) as approved'),
                DB::raw('SUM(CASE WHEN permit_submissions.status = "REJECTED" THEN 1 ELSE 0 END) as rejected'),
                DB::raw('SUM(CASE WHEN permit_submissions.status IN ("SUBMITTED", "VERIFIED") THEN 1 ELSE 0 END) as pending')
            )
            ->join('dinas', 'permit_submissions.dinas_id', '=', 'dinas.id');
        
        if ($dateRange['start'] && $dateRange['end']) {
            $query->whereBetween('permit_submissions.created_at', [$dateRange['start'], $dateRange['end']]);
        }
        
        return $query->groupBy('dinas.id', 'dinas.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
    }
    
    private function getByTemplate($dateRange)
    {
        $query = PermitSubmission::query()
            ->select(
                'permit_templates.name as template_name',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN permit_submissions.status = "APPROVED" THEN 1 ELSE 0 END) as approved'),
                DB::raw('AVG(CASE 
                    WHEN permit_submissions.approved_at IS NOT NULL 
                    THEN DATEDIFF(permit_submissions.approved_at, permit_submissions.created_at) 
                    ELSE NULL 
                END) as avg_time')
            )
            ->join('permit_templates', 'permit_submissions.template_id', '=', 'permit_templates.id');
        
        if ($dateRange['start'] && $dateRange['end']) {
            $query->whereBetween('permit_submissions.created_at', [$dateRange['start'], $dateRange['end']]);
        }
        
        $results = $query->groupBy('permit_templates.id', 'permit_templates.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
        
        // Round avg_time
        foreach ($results as $result) {
            $result->avg_time = round($result->avg_time ?? 0);
        }
        
        return $results;
    }
    
    private function getMonthlyTrend($dateRange)
    {
        // Get last 6 months
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = [
                'start' => $date->copy()->startOfMonth(),
                'end' => $date->copy()->endOfMonth(),
                'label' => $date->locale('id')->isoFormat('MMMM YYYY'),
            ];
        }
        
        $trend = [];
        foreach ($months as $month) {
            $total = PermitSubmission::whereBetween('created_at', [$month['start'], $month['end']])->count();
            $approved = PermitSubmission::whereBetween('created_at', [$month['start'], $month['end']])
                ->where('status', 'APPROVED')
                ->count();
            $rejected = PermitSubmission::whereBetween('created_at', [$month['start'], $month['end']])
                ->where('status', 'REJECTED')
                ->count();
            
            $trend[] = [
                'month' => $month['label'],
                'total' => $total,
                'approved' => $approved,
                'rejected' => $rejected,
            ];
        }
        
        return $trend;
    }
    
    public function exportSubmissions(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $dateRange = $this->getDateRange($period);
        
        $query = PermitSubmission::with(['user', 'template', 'dinas'])
            ->orderBy('created_at', 'desc');
        
        if ($dateRange['start'] && $dateRange['end']) {
            $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        }
        
        $submissions = $query->get();
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SubmissionsReportExport($submissions, $period),
            'laporan-permohonan-' . date('Y-m-d') . '.xlsx'
        );
    }
    
    public function exportPerformance(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $dateRange = $this->getDateRange($period);
        
        $performance = $this->getPerformanceStats($dateRange);
        $byDinas = $this->getByDinas($dateRange);
        $byTemplate = $this->getByTemplate($dateRange);
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PerformanceReportExport($performance, $byDinas, $byTemplate, $period),
            'laporan-kinerja-' . date('Y-m-d') . '.xlsx'
        );
    }
    
    public function exportUsers(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $dateRange = $this->getDateRange($period);
        
        $users = User::with('dinas')->orderBy('created_at', 'desc')->get();
        $stats = $this->getUserStats($dateRange);
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\UsersReportExport($users, $stats, $period),
            'laporan-pengguna-' . date('Y-m-d') . '.xlsx'
        );
    }
    
    public function exportComplete(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $dateRange = $this->getDateRange($period);
        
        $submissions = $this->getSubmissionsStats($dateRange);
        $performance = $this->getPerformanceStats($dateRange);
        $users = $this->getUserStats($dateRange);
        $byDinas = $this->getByDinas($dateRange);
        $byTemplate = $this->getByTemplate($dateRange);
        $monthlyTrend = $this->getMonthlyTrend($dateRange);
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\CompleteReportExport([
                'submissions' => $submissions,
                'performance' => $performance,
                'users' => $users,
                'by_dinas' => $byDinas,
                'by_template' => $byTemplate,
                'monthly_trend' => $monthlyTrend,
            ], $period),
            'laporan-lengkap-' . date('Y-m-d') . '.xlsx'
        );
    }
    
    public function exportPdf(Request $request)
    {
        $period = $request->input('period', 'this_month');
        $type = $request->input('type', 'complete'); // complete, submissions, performance, users
        $dateRange = $this->getDateRange($period);
        
        $data = [
            'period' => $period,
            'period_label' => $this->getPeriodLabel($period),
            'generated_at' => Carbon::now()->locale('id')->isoFormat('DD MMMM YYYY HH:mm'),
        ];
        
        switch ($type) {
            case 'submissions':
                $data['submissions'] = PermitSubmission::with(['user', 'template', 'dinas'])
                    ->when($dateRange['start'] && $dateRange['end'], function($q) use ($dateRange) {
                        $q->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();
                $data['stats'] = $this->getSubmissionsStats($dateRange);
                $view = 'reports.pdf.submissions';
                break;
                
            case 'performance':
                $data['performance'] = $this->getPerformanceStats($dateRange);
                $data['by_dinas'] = $this->getByDinas($dateRange);
                $data['by_template'] = $this->getByTemplate($dateRange);
                $view = 'reports.pdf.performance';
                break;
                
            case 'users':
                $data['users'] = User::with('dinas')->orderBy('created_at', 'desc')->get();
                $data['stats'] = $this->getUserStats($dateRange);
                $view = 'reports.pdf.users';
                break;
                
            default: // complete
                $data['submissions'] = $this->getSubmissionsStats($dateRange);
                $data['performance'] = $this->getPerformanceStats($dateRange);
                $data['users'] = $this->getUserStats($dateRange);
                $data['by_dinas'] = $this->getByDinas($dateRange);
                $data['by_template'] = $this->getByTemplate($dateRange);
                $data['monthly_trend'] = $this->getMonthlyTrend($dateRange);
                $view = 'reports.pdf.complete';
                break;
        }
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-' . $type . '-' . date('Y-m-d') . '.pdf');
    }
    
    private function getPeriodLabel($period)
    {
        $labels = [
            'today' => 'Hari Ini',
            'this_week' => 'Minggu Ini',
            'this_month' => 'Bulan Ini',
            'last_month' => 'Bulan Lalu',
            'this_year' => 'Tahun Ini',
            'all' => 'Semua Waktu',
        ];
        
        return $labels[$period] ?? 'Semua Waktu';
    }
}
