<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use App\Models\User;
use App\Models\PermitSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DinasController extends Controller
{
    /**
     * Get all dinas with statistics
     */
    public function index()
    {
        $dinas = Dinas::all()->map(function ($item) {
            // Count verifikators for this dinas
            $verifikatorCount = User::where('dinas_id', $item->id)
                ->where('role', 'VERIFIKATOR')
                ->count();
            
            // Count total submissions for this dinas
            $totalSubmissions = PermitSubmission::where('dinas_id', $item->id)->count();
            
            // Count active submissions (SUBMITTED, VERIFIED, REVISION)
            $activeSubmissions = PermitSubmission::where('dinas_id', $item->id)
                ->whereIn('status', ['SUBMITTED', 'VERIFIED', 'REVISION'])
                ->count();
            
            return [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'description' => $item->description,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
                'verifikator_count' => $verifikatorCount,
                'total_submissions' => $totalSubmissions,
                'active_submissions' => $activeSubmissions,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $dinas
        ]);
    }

    /**
     * Get single dinas with details
     */
    public function show($id)
    {
        $dinas = Dinas::findOrFail($id);
        
        // Get verifikators
        $verifikators = User::where('dinas_id', $id)
            ->where('role', 'VERIFIKATOR')
            ->select('id', 'name', 'email', 'created_at')
            ->get();
        
        // Get submission statistics
        $submissionStats = [
            'total' => PermitSubmission::where('dinas_id', $id)->count(),
            'draft' => PermitSubmission::where('dinas_id', $id)->where('status', 'DRAFT')->count(),
            'submitted' => PermitSubmission::where('dinas_id', $id)->where('status', 'SUBMITTED')->count(),
            'verified' => PermitSubmission::where('dinas_id', $id)->where('status', 'VERIFIED')->count(),
            'approved' => PermitSubmission::where('dinas_id', $id)->where('status', 'APPROVED')->count(),
            'rejected' => PermitSubmission::where('dinas_id', $id)->where('status', 'REJECTED')->count(),
            'completed' => PermitSubmission::where('dinas_id', $id)->where('status', 'COMPLETED')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'dinas' => $dinas,
                'verifikators' => $verifikators,
                'submission_stats' => $submissionStats,
            ]
        ]);
    }

    /**
     * Create new dinas
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:dinas,code',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $dinas = Dinas::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Dinas berhasil ditambahkan',
            'data' => $dinas
        ], 201);
    }

    /**
     * Update dinas
     */
    public function update(Request $request, $id)
    {
        $dinas = Dinas::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:dinas,code,' . $id,
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $dinas->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Dinas berhasil diupdate',
            'data' => $dinas
        ]);
    }

    /**
     * Delete dinas
     */
    public function destroy($id)
    {
        $dinas = Dinas::findOrFail($id);

        // Check if dinas has related data
        $hasUsers = User::where('dinas_id', $id)->exists();
        $hasSubmissions = PermitSubmission::where('dinas_id', $id)->exists();

        if ($hasUsers || $hasSubmissions) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus dinas yang memiliki data terkait (user atau permohonan)'
            ], 422);
        }

        $dinas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dinas berhasil dihapus'
        ]);
    }

    /**
     * Get statistics summary
     */
    public function statistics()
    {
        $totalDinas = Dinas::count();
        $totalVerifikators = User::where('role', 'VERIFIKATOR')->count();
        $totalSubmissions = PermitSubmission::count();
        $activeSubmissions = PermitSubmission::whereIn('status', ['SUBMITTED', 'VERIFIED', 'REVISION'])->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_dinas' => $totalDinas,
                'total_verifikators' => $totalVerifikators,
                'total_submissions' => $totalSubmissions,
                'active_submissions' => $activeSubmissions,
            ]
        ]);
    }
}
