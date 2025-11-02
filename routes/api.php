<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\ServiceApplicationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\ServiceController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Test route (public)
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working!',
        'timestamp' => now()->toDateTimeString()
    ]);
});

// ========================================
// PUBLIC ROUTES (No Authentication)
// ========================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Password Reset Routes
Route::post('/password/request-reset', [AuthController::class, 'requestReset']);
Route::post('/password/verify-code', [AuthController::class, 'verifyResetCode']);
Route::post('/password/reset', [AuthController::class, 'reset']);

// ========== SERVICES (Public) ==========
Route::get('/services', [ServiceController::class, 'index']);

// ========================================
// PROTECTED ROUTES (Require Authentication)
// ========================================

Route::middleware('auth:sanctum')->group(function () {

    // ========== USER INFO & AUTH ==========
    Route::get('/user', function (Request $request) {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    // ========== USER PROFILE MANAGEMENT ==========
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::put('/user/contact', [AuthController::class, 'updateContact']);
    Route::put('/user/password', [AuthController::class, 'updatePassword']);

    // ========== USERS MANAGEMENT (Admin) ==========
    Route::get('/users', function (Request $request) {
        try {
            $users = User::select([
                'id',
                'first_name',
                'last_name',
                'email',
                'phone_number',
                'role',
                'is_admin',
                'email_verified_at',
                'created_at',
                'updated_at'
            ])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $users,
                'count' => $users->count(),
                'message' => 'Users retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage()
            ], 500);
        }
    });

    Route::delete('/users/{id}', function (Request $request, $id) {
        try {
            $currentUser = $request->user();

            if ($currentUser->id == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account'
                ], 400);
            }

            $user = User::findOrFail($id);

            if ($user->is_admin || $user->role === 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete admin users'
                ], 400);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // ========== APPOINTMENTS ==========
    Route::apiResource('appointments', AppointmentController::class);
    Route::get('/appointments/{appointment}/attachments', [AppointmentController::class, 'getAttachments']);
    Route::get('/appointments/{appointment}/attachments/{attachment}/download', [AppointmentController::class, 'downloadAttachment']);
    Route::get('/appointments/{appointment}/status-history', [AppointmentController::class, 'getStatusHistory']);
    Route::get('/available-slots', [AppointmentController::class, 'getAvailableSlots']);
    Route::post('/appointments/bulk-cancel', [AppointmentController::class, 'bulkCancel']);
    Route::get('/appointments-statistics', [AppointmentController::class, 'getStatistics']);

    // ========== SERVICE APPLICATIONS ==========
    Route::get('/my-service-applications', [ServiceApplicationController::class, 'myApplications']);
    Route::get('/service-applications', [ServiceApplicationController::class, 'index']);
    Route::post('/service-applications', [ServiceApplicationController::class, 'store']);
    Route::get('/service-applications/{id}', [ServiceApplicationController::class, 'show']);
    Route::put('/service-applications/{id}', [ServiceApplicationController::class, 'update']);
    Route::delete('/service-applications/{id}', [ServiceApplicationController::class, 'destroy']);
    Route::get('/service-applications-statistics', [ServiceApplicationController::class, 'statistics']);
    Route::put('/service-applications/{id}/status', [ServiceApplicationController::class, 'updateStatus']);
    Route::post('/service-applications/{id}/notify', [ServiceApplicationController::class, 'sendNotification']);

    // ========== USER MESSAGES ==========
    Route::get('/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);
    Route::post('/messages/{id}/read', [MessageController::class, 'markAsRead']);
    Route::delete('/messages/{id}', [MessageController::class, 'destroy']);

    // ========== NOTIFICATIONS ==========
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
});

// ========================================
// ADMIN-ONLY ROUTES
// ========================================

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // ========== ADMIN STATISTICS & DATA ==========
    Route::get('/applications/statistics', [AdminController::class, 'statistics']);
    Route::get('/applications', [AdminController::class, 'applications']);
    Route::get('/users', [AdminController::class, 'users']);

    // ========== ADMIN MESSAGING SYSTEM ==========
    // CHANGED: All references to AdminMessageController -> AdminChatController
    Route::get('/messages', [AdminChatController::class, 'getConversations']);
    Route::get('/messages/{userId}', [AdminChatController::class, 'getConversation']);
    Route::post('/messages/send', [AdminChatController::class, 'sendMessage']);
    Route::get('/messages/unread-count', [AdminChatController::class, 'getUnreadCount']);
    Route::post('/messages/{userId}/mark-read', [AdminChatController::class, 'markConversationAsRead']);
    Route::delete('/messages/{messageId}', [AdminChatController::class, 'deleteMessage']);
    Route::get('/messages/all', [AdminChatController::class, 'getAllMessages']);
});