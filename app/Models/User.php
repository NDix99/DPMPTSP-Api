<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'dinas_id',
        'is_blocked',
        'blocked_at',
        'blocked_by',
        'block_reason',
        'failed_login_attempts',
        'last_failed_login_at',
        'frontend_origin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
            'blocked_at' => 'datetime',
            'last_failed_login_at' => 'datetime',
        ];
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['ADMIN', 'SUPERADMIN']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'SUPERADMIN';
    }

    public function isVerifikator(): bool
    {
        return $this->role === 'VERIFIKATOR';
    }

    public function isUser(): bool
    {
        return $this->role === 'USER';
    }

    /**
     * Get the dinas that the user belongs to.
     */
    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    /**
     * Get the permit submissions created by the user.
     */
    public function permitSubmissions()
    {
        return $this->hasMany(PermitSubmission::class);
    }

    /**
     * Get the permit submissions verified by the user.
     */
    public function verifiedSubmissions()
    {
        return $this->hasMany(PermitSubmission::class, 'verified_by');
    }

    /**
     * Get the permit submissions approved by the user.
     */
    public function approvedSubmissions()
    {
        return $this->hasMany(PermitSubmission::class, 'approved_by');
    }

    /**
     * Get the permit histories created by the user.
     */
    public function permitHistories()
    {
        return $this->hasMany(PermitHistory::class);
    }

    /**
     * Get the activity logs for the user.
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Get the admin who blocked this user.
     */
    public function blockedByUser()
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token, $this->email));
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification());
    }
}
