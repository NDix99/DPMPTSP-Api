<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermitSubmission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Get submission statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => PermitSubmission::count(),
            'draft' => PermitSubmission::where('status', 'DRAFT')->count(),
            'submitted' => PermitSubmission::where('status', 'SUBMITTED')->count(),
            'verified' => PermitSubmission::where('status', 'VERIFIED')->count(),
            'revision' => PermitSubmission::where('status', 'REVISION')->count(),
            'approved' => PermitSubmission::where('status', 'APPROVED')->count(),
            'rejected' => PermitSubmission::where('status', 'REJECTED')->count(),
            'completed' => PermitSubmission::where('status', 'COMPLETED')->count(),
            'cancelled' => PermitSubmission::where('status', 'CANCELLED')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get monthly trend data
     */
    public function monthlyTrend(Request $request)
    {
        $query = PermitSubmission::query();
        
        // Apply date range filter if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }
        
        // Get all submissions
        $submissions = $query->orderBy('created_at', 'asc')->get();
        
        // If no data, return empty array
        if ($submissions->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [],
                'total_records' => 0
            ]);
        }
        
        // Group by month
        $grouped = $submissions->groupBy(function($item) {
            return $item->created_at->format('Y-m');
        });
        
        // Format data for chart
        $months = $grouped->map(function($items, $month) {
            $date = \Carbon\Carbon::createFromFormat('Y-m', $month);
            
            return [
                'month' => $date->format('M'),  // Short month name: Jan, Feb, Mar
                'year' => $date->format('Y'),
                'full_date' => $date->format('M Y'),
                'total' => $items->count(),
                'approved' => $items->where('status', 'APPROVED')->count(),
                'rejected' => $items->where('status', 'REJECTED')->count(),
                'pending' => $items->whereIn('status', ['SUBMITTED', 'VERIFIED'])->count(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => $months,
            'total_records' => $submissions->count()
        ]);
    }

    /**
     * Get all submissions with filters
     */
    public function index(Request $request)
    {
        $query = PermitSubmission::with(['user', 'template', 'dinas'])
            ->orderBy($request->get('sort_by', 'created_at'), $request->get('sort_order', 'desc'));

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by dinas
        if ($request->has('dinas_id')) {
            $query->where('dinas_id', $request->dinas_id);
        }

        // Filter by template
        if ($request->has('template_id')) {
            $query->where('template_id', $request->template_id);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('submission_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $perPage = $request->get('per_page', 15);
        $submissions = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $submissions
        ]);
    }

    /**
     * Get submission detail
     */
    public function show($id)
    {
        $submission = PermitSubmission::with(['user', 'template', 'dinas', 'documents', 'histories'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $submission
        ]);
    }

    /**
     * Update submission form data
     */
    public function updateFormData(Request $request, $id)
    {
        $submission = PermitSubmission::findOrFail($id);

        $request->validate([
            'form_data' => 'required|array',
        ]);

        $submission->form_data = array_merge(
            $submission->form_data ?? [],
            $request->form_data
        );
        $submission->save();

        return response()->json([
            'success' => true,
            'message' => 'Data formulir berhasil diperbarui',
            'data' => $submission
        ]);
    }

}
