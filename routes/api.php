<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeploymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Api\UserController as ApiUserController;
use App\Http\Controllers\Api\UserStatisticsController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\DinasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\DashboardController as ApiDashboardController;
use App\Http\Controllers\Api\CmsController;
use App\Http\Controllers\Api\CmsHeroController;
use App\Http\Controllers\Api\CmsNewsController;
use App\Http\Controllers\Api\CmsContactMessageController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\CmsGenericController;
use App\Http\Controllers\Api\CmsGalleryController;
use App\Http\Controllers\Api\CmsServiceController;
use App\Http\Controllers\Api\CmsAnnouncementController;
use App\Http\Controllers\Api\CmsSearchController;
use App\Http\Controllers\Api\CmsUploadController;
use App\Http\Controllers\Api\CmsStatisticsController;
use App\Http\Controllers\Api\PermitTemplateController;
use App\Http\Controllers\Api\Admin\PermitTemplateController as AdminPermitTemplateController;
use App\Http\Controllers\Api\PermitSubmissionController;
use App\Http\Controllers\Api\PermitDocumentController;
use App\Http\Controllers\Api\PermitWorkflowController;
use App\Http\Controllers\Api\PermitPdfController;
use App\Http\Controllers\Api\LandingPageController;
use App\Models\{
    CmsHero, CmsFeature, CmsService, CmsStat, CmsTestimonial, CmsAchievement,
    CmsAnnouncement, CmsGallery, CmsFacility, CmsOrganizationStructure,
    CmsNewsCategory, CmsContactInfo, CmsContact, CmsSupportService,
    CmsSocialMedia, CmsServiceStat, CmsAboutVisionMission, CmsServiceDetail,
    CmsServiceCategory, CmsOfficeLocation, CmsAward
};

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Deployment routes (protected by key)
Route::prefix('deploy')->group(function () {
    Route::get('/optimize-clear', [DeploymentController::class, 'optimizeClear']);
    Route::get('/storage-link', [DeploymentController::class, 'storageLink']);
    Route::get('/optimize', [DeploymentController::class, 'optimize']);
    Route::get('/migrate', [DeploymentController::class, 'migrate']);
    Route::get('/composer-install', [DeploymentController::class, 'composerInstall']);
    Route::get('/full', [DeploymentController::class, 'fullDeploy']);
    Route::get('/status', [DeploymentController::class, 'status']);
});

// Email verification routes
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])->name('verification.verify');
Route::post('/email/resend', [AuthController::class, 'resendVerificationEmail']);

// Public Dinas routes (accessible without authentication)
Route::get('/dinas', [DinasController::class, 'index']);
Route::get('/dinas/{dinas}', [DinasController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Activity Logs
    Route::prefix('activity-logs')->group(function () {
        Route::get('/', [ActivityLogController::class, 'index']); // Admin only - all logs
        Route::get('/my-logs', [ActivityLogController::class, 'myLogs']);
        Route::get('/suspicious', [ActivityLogController::class, 'suspicious']); // Admin only
        Route::get('/stats', [ActivityLogController::class, 'stats']); // Admin only
    });
    
    // Dashboard stats (for admin dashboard with permit data)
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/permit-stats', [ApiDashboardController::class, 'stats']);
    Route::get('/dashboard/detailed-stats', [ApiDashboardController::class, 'detailedStats']);
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar']);
    
    // User management routes (admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        Route::post('/users/{user}/toggle-verification', [UserController::class, 'toggleEmailVerification']);
        Route::post('/users/{user}/resend-verification', [UserController::class, 'resendVerification']);
    });

    // API User management routes (SUPERADMIN & ADMIN)
    Route::middleware('role:SUPERADMIN,ADMIN')->prefix('manage')->group(function () {
        Route::get('/users', [ApiUserController::class, 'index']);
        Route::get('/users/all-details', [ApiUserController::class, 'allWithDetails']);
        Route::get('/users/unverified', [ApiUserController::class, 'unverified']);
        Route::get('/users/blocked', [ApiUserController::class, 'blocked']);
        Route::post('/users', [ApiUserController::class, 'store']);
        Route::get('/users/{user}', [ApiUserController::class, 'show']);
        Route::put('/users/{user}', [ApiUserController::class, 'update']);
        Route::delete('/users/{user}', [ApiUserController::class, 'destroy']);
        Route::post('/users/{user}/verify-manually', [ApiUserController::class, 'verifyManually']);
        Route::post('/users/{user}/send-reminder', [ApiUserController::class, 'sendReminder']);
        Route::post('/users/send-bulk-reminder', [ApiUserController::class, 'sendBulkReminder']);
        Route::post('/users/{user}/block', [ApiUserController::class, 'blockUser']);
        Route::post('/users/{user}/unblock', [ApiUserController::class, 'unblockUser']);
    });

    // User Statistics routes (SUPERADMIN & ADMIN)
    Route::middleware('role:SUPERADMIN,ADMIN')->prefix('users')->group(function () {
        Route::get('/statistics', [UserStatisticsController::class, 'index']);
        Route::get('/statistics/growth', [UserStatisticsController::class, 'growth']);
        Route::get('/statistics/weekly-activity', [UserStatisticsController::class, 'weeklyActivity']);
        Route::get('/statistics/quick-stats', [UserStatisticsController::class, 'quickStats']);
        Route::get('/statistics/monthly-growth-by-role', [UserStatisticsController::class, 'monthlyGrowthByRole']);
        Route::get('/statistics/monthly-summary', [UserStatisticsController::class, 'monthlySummary']);
        Route::get('/statistics/detailed-weekly-activity', [UserStatisticsController::class, 'detailedWeeklyActivity']);
        Route::get('/statistics/hourly-activity', [UserStatisticsController::class, 'hourlyActivity']);
        Route::get('/statistics/performance-metrics', [UserStatisticsController::class, 'performanceMetrics']);
    });

    // User-specific routes for dynamic forms
    Route::prefix('user')->group(function () {
        Route::get('/dynamic-forms', [PermitTemplateController::class, 'userForms']);
        Route::get('/dynamic-forms/{permitTemplate}', [PermitTemplateController::class, 'userFormDetail']);
        Route::get('/dynamic-forms/{permitTemplate}/templates', [PermitTemplateController::class, 'formTemplates']);
        Route::post('/dynamic-submissions', [PermitSubmissionController::class, 'userSubmit']);
        Route::put('/dynamic-submissions/{permitSubmission}', [PermitSubmissionController::class, 'userUpdate']);
    });

    // File upload for authenticated users
    Route::post('/upload', [PermitDocumentController::class, 'upload']);

    // Permit System Routes
    Route::prefix('permits')->group(function () {
        // Templates (SUPERADMIN only for write operations)
        Route::get('/templates', [PermitTemplateController::class, 'index']);
        Route::get('/templates/{permitTemplate}', [PermitTemplateController::class, 'show']);
        
        Route::middleware('role:SUPERADMIN')->group(function () {
            Route::post('/templates', [PermitTemplateController::class, 'store']);
            Route::put('/templates/{permitTemplate}', [PermitTemplateController::class, 'update']);
            Route::delete('/templates/{permitTemplate}', [PermitTemplateController::class, 'destroy']);
        });

        // Submissions (All authenticated users)
        Route::apiResource('submissions', PermitSubmissionController::class)->parameters([
            'submissions' => 'permitSubmission'
        ]);

        // Documents
        Route::get('/submissions/{submissionId}/documents', [PermitDocumentController::class, 'index']);
        Route::post('/documents', [PermitDocumentController::class, 'store']);
        Route::get('/documents/{permitDocument}', [PermitDocumentController::class, 'show']);
        Route::delete('/documents/{permitDocument}', [PermitDocumentController::class, 'destroy']);
        
        // Document verification (Verifikator & Admin)
        Route::middleware('role:VERIFIKATOR,ADMIN,SUPERADMIN')->group(function () {
            Route::post('/documents/{permitDocument}/verify', [PermitDocumentController::class, 'verify']);
        });

        // Workflow actions with notifications
        Route::post('/submissions/{permitSubmission}/submit', [PermitSubmissionController::class, 'submit']);
        Route::post('/submissions/{permitSubmission}/resubmit', [PermitSubmissionController::class, 'resubmit']);
        
        // Verifikator & Admin actions
        Route::middleware('role:VERIFIKATOR,ADMIN,SUPERADMIN')->group(function () {
            Route::post('/submissions/{permitSubmission}/verify', [PermitSubmissionController::class, 'verify']);
        });
        
        // Admin only actions
        Route::middleware('role:ADMIN,SUPERADMIN')->group(function () {
            Route::post('/submissions/{permitSubmission}/approve', [PermitSubmissionController::class, 'approve']);
            
            // PDF Generation (Admin only)
            Route::post('/submissions/{submission}/generate-pdf', [PermitPdfController::class, 'generate']);
            Route::post('/submissions/{submission}/regenerate-pdf', [PermitPdfController::class, 'regenerate']);
        });

        // Notifications
        Route::get('/notifications', [PermitSubmissionController::class, 'getNotifications']);
        Route::post('/notifications/{notificationId}/read', [PermitSubmissionController::class, 'markNotificationAsRead']);
        Route::post('/notifications/read-all', [PermitSubmissionController::class, 'markAllNotificationsAsRead']);

        // My Submissions (User)
        Route::get('/my-submissions', [PermitSubmissionController::class, 'mySubmissions']);

        // PDF Operations (accessible by owner and admin)
        Route::get('/submissions/{submission}/download-pdf', [PermitPdfController::class, 'download']);
        Route::get('/submissions/{submission}/preview-pdf', [PermitPdfController::class, 'preview']);
        
        // User can generate their own PDF
        Route::get('/submissions/{permitSubmission}/pdf', [PermitSubmissionController::class, 'generatePdf']);
    });
});

// Public CMS Routes
Route::prefix('cms')->group(function () {
    // Landing Page API
    Route::get('/landing', [LandingPageController::class, 'index']);
    Route::get('/landing/stats', [LandingPageController::class, 'stats']);
    Route::get('/landing/services', [LandingPageController::class, 'services']);
    Route::get('/landing/news', [LandingPageController::class, 'news']);
    Route::get('/landing/contact', [LandingPageController::class, 'contact']);
    
    // Homepage aggregated data
    Route::get('/homepage', [CmsController::class, 'homepage']);
    Route::get('/about', [CmsController::class, 'about']);
    Route::get('/contact', [CmsController::class, 'contact']);
    
    // News
    Route::get('/news', [CmsNewsController::class, 'index']);
    Route::get('/news/{slug}', [CmsNewsController::class, 'show']);
    
    // Services
    Route::get('/service-categories-list', [CmsServiceController::class, 'categories']);
    Route::get('/service-category/{slug}', [CmsServiceController::class, 'categoryDetails']);
    Route::get('/service/{slug}', [CmsServiceController::class, 'serviceDetail']);
    
    // Gallery
    Route::get('/gallery-list', [CmsGalleryController::class, 'index']);
    Route::get('/gallery/categories', [CmsGalleryController::class, 'categories']);
    
    // Announcements
    Route::get('/announcements/active', [CmsAnnouncementController::class, 'active']);
    
    // Search
    Route::get('/search', [CmsSearchController::class, 'search']);
    Route::get('/search/news', [CmsSearchController::class, 'searchNews']);
    
    // Contact Messages (public can submit)
    Route::post('/contact-messages', [ContactMessageController::class, 'store']);
    
    // Public read-only endpoints
    Route::get('/heroes', fn() => (new CmsGenericController(CmsHero::class))->index());
    Route::get('/features', fn() => (new CmsGenericController(CmsFeature::class))->index());
    Route::get('/services', fn() => (new CmsGenericController(CmsService::class))->index());
    Route::get('/stats', fn() => (new CmsGenericController(CmsStat::class))->index());
    Route::get('/testimonials', fn() => (new CmsGenericController(CmsTestimonial::class))->index());
    Route::get('/achievements', fn() => (new CmsGenericController(CmsAchievement::class))->index());
    Route::get('/announcements', fn() => (new CmsGenericController(CmsAnnouncement::class))->index());
    Route::get('/gallery', fn() => (new CmsGenericController(CmsGallery::class))->index());
    Route::get('/facilities', fn() => (new CmsGenericController(CmsFacility::class))->index());
    Route::get('/organization', fn() => (new CmsGenericController(CmsOrganizationStructure::class))->index());
    Route::get('/news-categories', fn() => (new CmsGenericController(CmsNewsCategory::class))->index());
    Route::get('/contact-info', fn() => (new CmsGenericController(CmsContactInfo::class))->index());
    Route::get('/contacts', fn() => (new CmsGenericController(CmsContact::class))->index());
    Route::get('/support-services', fn() => (new CmsGenericController(CmsSupportService::class))->index());
    Route::get('/social-media', fn() => (new CmsGenericController(CmsSocialMedia::class))->index());
    Route::get('/service-stats', fn() => (new CmsGenericController(CmsServiceStat::class))->index());
    Route::get('/about-vision-mission', fn() => (new CmsGenericController(CmsAboutVisionMission::class))->index());
    Route::get('/service-details', fn() => (new CmsGenericController(CmsServiceDetail::class))->index());
    Route::get('/service-categories', fn() => (new CmsGenericController(CmsServiceCategory::class))->index());
    Route::get('/office-locations', fn() => (new CmsGenericController(CmsOfficeLocation::class))->index());
    Route::get('/awards', fn() => (new CmsGenericController(CmsAward::class))->index());
});

// Admin CMS Routes (protected)
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('cms/admin')->group(function () {
    // Heroes
    Route::apiResource('heroes', CmsHeroController::class);
    
    // News
    Route::post('/news', [CmsNewsController::class, 'store']);
    Route::put('/news/{id}', [CmsNewsController::class, 'update']);
    Route::delete('/news/{id}', [CmsNewsController::class, 'destroy']);
    
    // Services
    Route::post('/service-categories', [CmsServiceController::class, 'storeCategory']);
    Route::put('/service-categories/{id}', [CmsServiceController::class, 'updateCategory']);
    Route::post('/service-details', [CmsServiceController::class, 'storeService']);
    Route::put('/service-details/{id}', [CmsServiceController::class, 'updateService']);
    
    // Gallery
    Route::post('/gallery', [CmsGalleryController::class, 'store']);
    Route::put('/gallery/{id}', [CmsGalleryController::class, 'update']);
    Route::delete('/gallery/{id}', [CmsGalleryController::class, 'destroy']);
    
    // Announcements
    Route::get('/announcements', [CmsAnnouncementController::class, 'index']);
    Route::post('/announcements', [CmsAnnouncementController::class, 'store']);
    Route::put('/announcements/{id}', [CmsAnnouncementController::class, 'update']);
    Route::delete('/announcements/{id}', [CmsAnnouncementController::class, 'destroy']);
    
    // Contact Messages
    Route::get('/contact-messages', [ContactMessageController::class, 'index']);
    Route::get('/contact-messages/stats', [ContactMessageController::class, 'stats']);
    Route::get('/contact-messages/{id}', [ContactMessageController::class, 'show']);
    Route::post('/contact-messages/{id}/reply', [ContactMessageController::class, 'reply']);
    Route::delete('/contact-messages/{id}', [ContactMessageController::class, 'destroy']);
    
    // Generic CRUD for all CMS models - using individual routes instead of apiResource with closures
    // Features
    Route::get('/features', [CmsGenericController::class, 'index'])->defaults('model', CmsFeature::class);
    Route::post('/features', [CmsGenericController::class, 'store'])->defaults('model', CmsFeature::class);
    Route::get('/features/{id}', [CmsGenericController::class, 'show'])->defaults('model', CmsFeature::class);
    Route::put('/features/{id}', [CmsGenericController::class, 'update'])->defaults('model', CmsFeature::class);
    Route::delete('/features/{id}', [CmsGenericController::class, 'destroy'])->defaults('model', CmsFeature::class);
    
    // Services
    Route::get('/services', [CmsGenericController::class, 'index'])->defaults('model', CmsService::class);
    Route::post('/services', [CmsGenericController::class, 'store'])->defaults('model', CmsService::class);
    Route::get('/services/{id}', [CmsGenericController::class, 'show'])->defaults('model', CmsService::class);
    Route::put('/services/{id}', [CmsGenericController::class, 'update'])->defaults('model', CmsService::class);
    Route::delete('/services/{id}', [CmsGenericController::class, 'destroy'])->defaults('model', CmsService::class);
    
    // Stats
    Route::get('/stats', [CmsGenericController::class, 'index'])->defaults('model', CmsStat::class);
    Route::post('/stats', [CmsGenericController::class, 'store'])->defaults('model', CmsStat::class);
    Route::get('/stats/{id}', [CmsGenericController::class, 'show'])->defaults('model', CmsStat::class);
    Route::put('/stats/{id}', [CmsGenericController::class, 'update'])->defaults('model', CmsStat::class);
    Route::delete('/stats/{id}', [CmsGenericController::class, 'destroy'])->defaults('model', CmsStat::class);
    
    // Upload
    Route::post('/upload', [CmsUploadController::class, 'upload']);
    Route::delete('/upload', [CmsUploadController::class, 'delete']);
    
    // Statistics
    Route::get('/statistics', [CmsStatisticsController::class, 'index']);
});

// Admin Permit Template Management Routes (SUPERADMIN only)
Route::middleware(['auth:sanctum', 'role:SUPERADMIN'])->prefix('admin/permit-templates')->group(function () {
    Route::get('/', [AdminPermitTemplateController::class, 'index']);
    Route::get('/{id}', [AdminPermitTemplateController::class, 'show']);
    Route::put('/{id}', [AdminPermitTemplateController::class, 'update']);
    
    // Form Fields Management
    Route::get('/{id}/form-fields', [AdminPermitTemplateController::class, 'getFormFields']);
    Route::put('/{id}/form-fields', [AdminPermitTemplateController::class, 'updateFormFields']);
    Route::post('/{id}/form-fields/validate', [AdminPermitTemplateController::class, 'validateFormFields']);
    
    // Preview & Testing
    Route::post('/{id}/preview', [AdminPermitTemplateController::class, 'preview']);
    Route::post('/{id}/test-pdf', [AdminPermitTemplateController::class, 'testPdf']);
    
    // Seeder Management
    Route::post('/{id}/reseed', [AdminPermitTemplateController::class, 'reseed']);
    
    // Statistics
    Route::get('/{id}/statistics', [AdminPermitTemplateController::class, 'statistics']);
});

// Admin Submissions Management Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN,VERIFIKATOR'])->prefix('admin/submissions')->group(function () {
    Route::get('/statistics', [\App\Http\Controllers\Api\Admin\SubmissionController::class, 'statistics']);
    Route::get('/monthly-trend', [\App\Http\Controllers\Api\Admin\SubmissionController::class, 'monthlyTrend']);
    Route::get('/', [\App\Http\Controllers\Api\Admin\SubmissionController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\Api\Admin\SubmissionController::class, 'show']);
    Route::put('/{id}/form-data', [\App\Http\Controllers\Api\Admin\SubmissionController::class, 'updateFormData']);
});

// Admin Dinas Management Routes (SUPERADMIN only)
Route::middleware(['auth:sanctum', 'role:SUPERADMIN'])->prefix('admin/dinas')->group(function () {
    Route::get('/statistics', [\App\Http\Controllers\Api\Admin\DinasController::class, 'statistics']);
    Route::get('/', [\App\Http\Controllers\Api\Admin\DinasController::class, 'index']);
    Route::get('/{id}', [\App\Http\Controllers\Api\Admin\DinasController::class, 'show']);
    Route::post('/', [\App\Http\Controllers\Api\Admin\DinasController::class, 'store']);
    Route::put('/{id}', [\App\Http\Controllers\Api\Admin\DinasController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\Api\Admin\DinasController::class, 'destroy']);
});

// Dashboard Reports Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN,VERIFIKATOR'])->prefix('reports')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\ReportController::class, 'dashboard']);
    Route::get('/export/submissions', [\App\Http\Controllers\ReportController::class, 'exportSubmissions']);
    Route::get('/export/performance', [\App\Http\Controllers\ReportController::class, 'exportPerformance']);
    Route::get('/export/users', [\App\Http\Controllers\ReportController::class, 'exportUsers']);
    Route::get('/export/complete', [\App\Http\Controllers\ReportController::class, 'exportComplete']);
});

// Admin Reports Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('admin/reports')->group(function () {
    Route::get('/statistics', [\App\Http\Controllers\Api\Admin\ReportController::class, 'statistics']);
    Route::get('/by-dinas', [\App\Http\Controllers\Api\Admin\ReportController::class, 'byDinas']);
    Route::get('/detailed', [\App\Http\Controllers\Api\Admin\ReportController::class, 'detailedReport']);
    Route::post('/export-pdf', [\App\Http\Controllers\Api\Admin\ReportController::class, 'exportPdf']);
    Route::post('/export-excel', [\App\Http\Controllers\Api\Admin\ReportController::class, 'exportExcel']);
});

// User Reports Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('reports/users')->group(function () {
    Route::get('/user-summary', [\App\Http\Controllers\Api\UserReportController::class, 'userSummary']);
    Route::get('/activity-log', [\App\Http\Controllers\Api\UserReportController::class, 'activityLog']);
    Route::get('/user-growth', [\App\Http\Controllers\Api\UserReportController::class, 'userGrowth']);
    Route::get('/verification-status', [\App\Http\Controllers\Api\UserReportController::class, 'verificationStatus']);
});

// Backup Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('backups')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\BackupController::class, 'index']);
    Route::get('/statistics', [\App\Http\Controllers\Api\BackupController::class, 'statistics']);
    Route::post('/create', [\App\Http\Controllers\Api\BackupController::class, 'create']);
    Route::get('/download/{filename}', [\App\Http\Controllers\Api\BackupController::class, 'download']);
    Route::delete('/{filename}', [\App\Http\Controllers\Api\BackupController::class, 'destroy']);
    Route::post('/restore/{filename}', [\App\Http\Controllers\Api\BackupController::class, 'restore']);
});

// Admin Verification Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN,VERIFIKATOR'])->prefix('admin/verification')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'index']);
    Route::get('/statistics', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'statistics']);
    Route::get('/{submission}', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'show']);
    Route::post('/{submission}/verify', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'verify']);
    Route::post('/{submission}/revision', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'requestRevision']);
    Route::post('/bulk-verify', [\App\Http\Controllers\Api\Admin\VerificationController::class, 'bulkVerify']);
});

// Admin Approval Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('admin/approval')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'index']);
    Route::get('/statistics', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'statistics']);
    Route::get('/{submission}', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'show']);
    Route::post('/{submission}/approve', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'approve']);
    Route::post('/{submission}/reject', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'reject']);
    Route::post('/bulk-approve', [\App\Http\Controllers\Api\Admin\ApprovalController::class, 'bulkApprove']);
});

// Admin Analytics Routes
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('admin/analytics')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Admin\AnalyticsController::class, 'index']);
    Route::get('/activity-stats', [\App\Http\Controllers\Api\Admin\AnalyticsController::class, 'activityStats']);
    Route::get('/export', [\App\Http\Controllers\Api\Admin\AnalyticsController::class, 'export']);
});

// Admin CMS Routes (moved outside permit-templates group)
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])->prefix('admin/cms')->group(function () {
    Route::post('/contact-messages/{id}/read', [CmsContactMessageController::class, 'markAsRead']);
    Route::post('/contact-messages/{id}/reply', [CmsContactMessageController::class, 'reply']);
    
    // Upload
    Route::post('/upload/image', [CmsUploadController::class, 'uploadImage']);
    Route::post('/upload/multiple', [CmsUploadController::class, 'uploadMultiple']);
    Route::delete('/upload/image', [CmsUploadController::class, 'deleteImage']);
    
    // Statistics
    Route::get('/statistics/dashboard', [CmsStatisticsController::class, 'dashboard']);
    Route::get('/statistics/news', [CmsStatisticsController::class, 'newsStats']);
    
    // Generic CRUD for all CMS models
    $cmsModels = [
        'features' => CmsFeature::class,
        'services' => CmsService::class,
        'stats' => CmsStat::class,
        'testimonials' => CmsTestimonial::class,
        'achievements' => CmsAchievement::class,
        'announcements' => CmsAnnouncement::class,
        'gallery' => CmsGallery::class,
        'facilities' => CmsFacility::class,
        'organization' => CmsOrganizationStructure::class,
        'news-categories' => CmsNewsCategory::class,
        'contact-info' => CmsContactInfo::class,
        'contacts' => CmsContact::class,
        'support-services' => CmsSupportService::class,
        'social-media' => CmsSocialMedia::class,
        'service-stats' => CmsServiceStat::class,
        'about-vision-mission' => CmsAboutVisionMission::class,
        'service-details' => CmsServiceDetail::class,
        'service-categories' => CmsServiceCategory::class,
        'office-locations' => CmsOfficeLocation::class,
        'awards' => CmsAward::class
    ];
    
    foreach ($cmsModels as $route => $model) {
        Route::get("/{$route}", fn() => (new CmsGenericController($model))->all());
        Route::post("/{$route}", fn(Request $request) => (new CmsGenericController($model))->store($request));
        Route::get("/{$route}/{id}", fn($id) => (new CmsGenericController($model))->show($id));
        Route::put("/{$route}/{id}", fn(Request $request, $id) => (new CmsGenericController($model))->update($request, $id));
        Route::delete("/{$route}/{id}", fn($id) => (new CmsGenericController($model))->destroy($id));
    }
});