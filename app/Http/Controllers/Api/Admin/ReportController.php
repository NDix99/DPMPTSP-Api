<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermitSubmission;
use App\Models\Dinas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SubmissionsReportExport;

class ReportController extends Controller
{
    /**
     * Get report statistics
     */
    public function statistics(Request $request)
    {
        $query = PermitSubmission::query();

        // Apply date range filter
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Apply dinas filter
        if ($request->has('dinas_id') && $request->dinas_id != 'all') {
            $query->where('dinas_id', $request->dinas_id);
        }

        // Get statistics
        $total = $query->count();
        $stats = [
            'total' => $total,
            'draft' => (clone $query)->where('status', 'DRAFT')->count(),
            'submitted' => (clone $query)->where('status', 'SUBMITTED')->count(),
            'verified' => (clone $query)->where('status', 'VERIFIED')->count(),
            'revision' => (clone $query)->where('status', 'REVISION')->count(),
            'approved' => (clone $query)->where('status', 'APPROVED')->count(),
            'rejected' => (clone $query)->where('status', 'REJECTED')->count(),
            'completed' => (clone $query)->where('status', 'COMPLETED')->count(),
            'cancelled' => (clone $query)->where('status', 'CANCELLED')->count(),
            'pending' => (clone $query)->whereIn('status', ['SUBMITTED', 'VERIFIED'])->count(),
        ];

        // Calculate percentages
        if ($total > 0) {
            $stats['approval_rate'] = round(($stats['approved'] / $total) * 100, 2);
            $stats['rejection_rate'] = round(($stats['rejected'] / $total) * 100, 2);
            $stats['completion_rate'] = round(($stats['completed'] / $total) * 100, 2);
        } else {
            $stats['approval_rate'] = 0;
            $stats['rejection_rate'] = 0;
            $stats['completion_rate'] = 0;
        }

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get report by dinas
     */
    public function byDinas(Request $request)
    {
        $startDate = $request->start_date ?? null;
        $endDate = $request->end_date ?? null;

        $dinas = Dinas::all()->map(function ($d) use ($startDate, $endDate) {
            $query = PermitSubmission::where('dinas_id', $d->id);

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            }

            $total = $query->count();

            return [
                'dinas_id' => $d->id,
                'dinas_name' => $d->name,
                'dinas_code' => $d->code,
                'total' => $total,
                'submitted' => (clone $query)->where('status', 'SUBMITTED')->count(),
                'verified' => (clone $query)->where('status', 'VERIFIED')->count(),
                'approved' => (clone $query)->where('status', 'APPROVED')->count(),
                'rejected' => (clone $query)->where('status', 'REJECTED')->count(),
                'completed' => (clone $query)->where('status', 'COMPLETED')->count(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $dinas
        ]);
    }

    /**
     * Get detailed report data
     */
    public function detailedReport(Request $request)
    {
        $query = PermitSubmission::with(['user', 'template', 'dinas'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        if ($request->has('dinas_id') && $request->dinas_id != 'all') {
            $query->where('dinas_id', $request->dinas_id);
        }

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $submissions = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'submission_number' => $item->submission_number,
                'user_name' => $item->user->name ?? '-',
                'user_email' => $item->user->email ?? '-',
                'template_name' => $item->template->name ?? '-',
                'dinas_name' => $item->dinas->name ?? '-',
                'status' => $item->status,
                'submitted_at' => $item->submitted_at ? $item->submitted_at->format('Y-m-d H:i:s') : '-',
                'verified_at' => $item->verified_at ? $item->verified_at->format('Y-m-d H:i:s') : '-',
                'approved_at' => $item->approved_at ? $item->approved_at->format('Y-m-d H:i:s') : '-',
                'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $submissions
        ]);
    }

    /**
     * Export report to PDF
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $dinasId = $request->dinas_id;
        $reportType = $request->report_type ?? 'summary';

        // Get statistics
        $statsResponse = $this->statistics($request);
        $stats = $statsResponse->getData()->data;

        // Get dinas info
        $dinasName = 'Semua Dinas';
        if ($dinasId && $dinasId != 'all') {
            $dinas = Dinas::find($dinasId);
            $dinasName = $dinas ? $dinas->name : 'Semua Dinas';
        }

        // Get detailed data if needed
        $submissions = [];
        if ($reportType == 'detailed') {
            $detailedResponse = $this->detailedReport($request);
            $submissions = $detailedResponse->getData()->data;
        }

        // Get by dinas data if needed
        $byDinas = [];
        if ($reportType == 'by_dinas') {
            $byDinasResponse = $this->byDinas($request);
            $byDinas = $byDinasResponse->getData()->data;
        }

        $data = [
            'title' => 'LAPORAN PERMOHONAN PERIZINAN',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'dinas_name' => $dinasName,
            'report_type' => $reportType,
            'stats' => $stats,
            'submissions' => $submissions,
            'by_dinas' => $byDinas,
            'generated_at' => now()->format('d F Y H:i:s'),
        ];

        $pdf = Pdf::loadView('reports.submissions', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Laporan-Permohonan-' . date('YmdHis') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export report to Excel
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $dinasId = $request->dinas_id;

        $filename = 'Laporan-Permohonan-' . date('YmdHis') . '.xlsx';

        return Excel::download(
            new SubmissionsReportExport($startDate, $endDate, $dinasId),
            $filename
        );
    }
}
