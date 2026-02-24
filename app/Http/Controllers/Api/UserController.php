<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('dinas');

        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Filter by dinas_id
        if ($request->has('dinas_id')) {
            $query->where('dinas_id', $request->dinas_id);
        }

        // Filter by status (email verification)
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'pending') {
                $query->whereNull('email_verified_at');
            }
        }

        // Search by name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $users = $query->latest()->paginate($perPage);

        return UserResource::collection($users);
    }

    /**
     * Get all users with detailed information including last login and counts
     */
    public function allWithDetails(Request $request)
    {
        $query = User::with(['dinas']);

        // Filter by role
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', strtoupper($request->role));
        }

        // Filter by status (email verification)
        if ($request->has('status') && $request->status !== 'all') {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'pending') {
                $query->whereNull('email_verified_at');
            } elseif ($request->status === 'inactive') {
                $query->whereNull('email_verified_at');
            }
        }

        // Search by name, email, or department
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('dinas', function ($dinasQuery) use ($search) {
                      $dinasQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Get users with counts
        $users = $query->latest()->get()->map(function ($user) {
            // Get last login from activity logs
            $lastLogin = \App\Models\ActivityLog::where('user_id', $user->id)
                ->where('type', 'login')
                ->latest()
                ->first();

            // Get application count for USER role
            $applicationCount = null;
            if ($user->role === 'USER') {
                $applicationCount = \App\Models\PermitSubmission::where('user_id', $user->id)->count();
            }

            // Get verified count for VERIFIKATOR role
            $verifiedCount = null;
            if ($user->role === 'VERIFIKATOR') {
                $verifiedCount = \App\Models\PermitSubmission::where('verified_by', $user->id)->count();
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->email_verified_at ? 'active' : 'pending',
                'department' => $user->dinas ? $user->dinas->name : null,
                'dinas_id' => $user->dinas_id,
                'application_count' => $applicationCount,
                'verified_count' => $verifiedCount,
                'created_at' => $user->created_at->toISOString(),
                'last_login' => $lastLogin ? $lastLogin->created_at->toISOString() : $user->created_at->toISOString(),
                'email_verified_at' => $user->email_verified_at,
            ];
        });

        return response()->json([
            'data' => $users,
            'total' => $users->count(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'dinas_id' => $request->dinas_id,
        ]);

        $user->load('dinas');

        return new UserResource($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('dinas');
        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->only(['name', 'email', 'role', 'dinas_id']);

        // Only update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->load('dinas');

        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting own account
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Tidak dapat menghapus akun sendiri.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.'
        ]);
    }

    /**
     * Get unverified users with pending days calculation
     */
    public function unverified(Request $request)
    {
        $query = User::whereNull('email_verified_at');

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->get()->map(function ($user) {
            // Calculate days pending
            $daysPending = now()->diffInDays($user->created_at);
            
            // Get reminder count (assuming we track this in a notifications table or metadata)
            // For now, we'll use a placeholder
            $reminderSent = 0;
            
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'registered_at' => $user->created_at->toISOString(),
                'days_pending' => $daysPending,
                'reminder_sent' => $reminderSent,
            ];
        });

        // Calculate stats
        $total = $users->count();
        $critical = $users->filter(fn($u) => $u['days_pending'] > 7)->count();
        $warning = $users->filter(fn($u) => $u['days_pending'] >= 3 && $u['days_pending'] <= 7)->count();

        return response()->json([
            'data' => $users->values(),
            'stats' => [
                'total' => $total,
                'critical' => $critical,
                'warning' => $warning,
            ],
        ]);
    }

    /**
     * Manually verify a user's email
     */
    public function verifyManually(User $user)
    {
        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email sudah terverifikasi.'
            ], 400);
        }

        $user->markEmailAsVerified();
        $user->save();

        return response()->json([
            'message' => 'Email berhasil diverifikasi secara manual.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
            ],
        ]);
    }

    /**
     * Send verification reminder to a user
     */
    public function sendReminder(User $user)
    {
        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email sudah terverifikasi.'
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Email reminder berhasil dikirim.',
        ]);
    }

    /**
     * Send verification reminder to all unverified users
     */
    public function sendBulkReminder()
    {
        $unverifiedUsers = User::whereNull('email_verified_at')->get();
        
        $count = 0;
        foreach ($unverifiedUsers as $user) {
            try {
                $user->sendEmailVerificationNotification();
                $count++;
            } catch (\Exception $e) {
                // Log error but continue
                \Log::error("Failed to send reminder to {$user->email}: " . $e->getMessage());
            }
        }

        return response()->json([
            'message' => "Email reminder berhasil dikirim ke {$count} pengguna.",
            'count' => $count,
        ]);
    }

    /**
     * Get blocked users
     */
    public function blocked(Request $request)
    {
        $query = User::where('is_blocked', true)->with('blockedByUser:id,name');

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest('blocked_at')->get()->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'blocked_at' => $user->blocked_at->toISOString(),
                'blocked_by' => $user->blocked_by ? $user->blockedByUser->name : 'System Auto',
                'block_reason' => $user->block_reason,
                'failed_login_attempts' => $user->failed_login_attempts,
            ];
        });

        // Calculate stats
        $total = $users->count();
        $autoBlocked = $users->filter(fn($u) => $u['blocked_by'] === 'System Auto')->count();
        $manualBlocked = $users->filter(fn($u) => $u['blocked_by'] !== 'System Auto')->count();

        return response()->json([
            'data' => $users->values(),
            'stats' => [
                'total' => $total,
                'auto_blocked' => $autoBlocked,
                'manual_blocked' => $manualBlocked,
            ],
        ]);
    }

    /**
     * Block a user manually
     */
    public function blockUser(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        if ($user->is_blocked) {
            return response()->json([
                'message' => 'User sudah diblokir.'
            ], 400);
        }

        // Prevent blocking own account
        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'Tidak dapat memblokir akun sendiri.'
            ], 403);
        }

        // Prevent blocking superadmin
        if ($user->role === 'SUPERADMIN') {
            return response()->json([
                'message' => 'Tidak dapat memblokir akun Superadmin.'
            ], 403);
        }

        $user->update([
            'is_blocked' => true,
            'blocked_at' => now(),
            'blocked_by' => auth()->id(),
            'block_reason' => $request->reason,
        ]);

        // Revoke all tokens
        $user->tokens()->delete();

        return response()->json([
            'message' => 'User berhasil diblokir.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_blocked' => $user->is_blocked,
            ],
        ]);
    }

    /**
     * Unblock a user
     */
    public function unblockUser(User $user)
    {
        if (!$user->is_blocked) {
            return response()->json([
                'message' => 'User tidak dalam status diblokir.'
            ], 400);
        }

        $user->update([
            'is_blocked' => false,
            'blocked_at' => null,
            'blocked_by' => null,
            'block_reason' => null,
            'failed_login_attempts' => 0,
            'last_failed_login_at' => null,
        ]);

        return response()->json([
            'message' => 'User berhasil dibuka blokirnya.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_blocked' => $user->is_blocked,
            ],
        ]);
    }
}
