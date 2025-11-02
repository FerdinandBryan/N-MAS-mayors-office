<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceApplication;
use App\Models\ServiceApplicationAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceApplicationController extends Controller
{
    /**
     * Display a listing of applications.
     */
    public function myApplications(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);

            $applications = ServiceApplication::where('user_id', auth()->id())
                ->with('attachments')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $applications->items(),
                'pagination' => [
                    'current_page' => $applications->currentPage(),
                    'total' => $applications->total(),
                    'per_page' => $applications->perPage(),
                    'last_page' => $applications->lastPage()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch user applications: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch applications'
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $query = ServiceApplication::with('attachments')
                ->orderBy('created_at', 'desc');

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter by service
            if ($request->has('service_id')) {
                $query->where('service_id', $request->service_id);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $applications = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $applications->items(),
                'pagination' => [
                    'current_page' => $applications->currentPage(),
                    'total' => $applications->total(),
                    'per_page' => $applications->perPage(),
                    'last_page' => $applications->lastPage()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch applications: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch applications',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created application.
     */
    public function store(Request $request)
    {
        Log::info('Service Application Submission Started', [
            'user_id' => $request->user()->id,
            'service_id' => $request->service_id,
        ]);

        $validator = Validator::make($request->all(), [
            'service_id' => 'required|integer',
            'service_name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'purpose' => 'required|string',
            'status' => 'required|in:complete,pending,partial',
            'checked_count' => 'nullable|integer',
            'uploaded_count' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            Log::warning('Service Application Validation Failed', [
                'errors' => $validator->errors()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $user = $request->user();

            Log::info('Creating Service Application', [
                'user_id' => $user->id,
                'service' => $request->service_name,
            ]);

            // Create main application
            $application = ServiceApplication::create([
                'user_id' => $user->id,
                'service_id' => (int) $request->service_id,
                'service_name' => $request->service_name,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'purpose' => $request->purpose,
                'status' => $request->status,
                'checked_count' => $request->checked_count ?? 0,
                'uploaded_count' => $request->uploaded_count ?? 0,
            ]);

            Log::info('Service Application Created', [
                'application_id' => $application->id,
            ]);

            // Save attachments
            if ($request->has('attachments')) {
                $attachments = $request->input('attachments');

                Log::info('Processing Attachments', [
                    'count' => count($attachments),
                ]);

                foreach ($attachments as $index => $attachment) {
                    if (isset($attachment['file'])) {
                        $file = $attachment['file'];
                        $requirementName = $attachment['requirement_name'] ?? 'Document ' . ($index + 1);

                        $timestamp = now()->format('YmdHis');
                        $filename = $timestamp . '_' . $index . '_' . $file->getClientOriginalName();

                        $path = $file->storeAs(
                            "service_applications/{$application->id}",
                            $filename,
                            'public'
                        );

                        ServiceApplicationAttachment::create([
                            'service_application_id' => $application->id,
                            'file_name' => $file->getClientOriginalName(),
                            'file_path' => $path,
                            'file_type' => $file->getMimeType(),
                            'file_size' => $file->getSize(),
                            'requirement_name' => $requirementName,
                        ]);

                        Log::info('Attachment Saved', [
                            'application_id' => $application->id,
                            'filename' => $filename,
                        ]);
                    }
                }
            }

            DB::commit();

            Log::info('Service Application Submitted Successfully', [
                'application_id' => $application->id,
            ]);

            $application->load('attachments');

            return response()->json([
                'success' => true,
                'message' => 'Service application submitted successfully',
                'data' => $application,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Service Application Submission Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit application',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified application.
     */
    public function show($id)
    {
        $application = ServiceApplication::with('attachments')->find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    /**
     * Update the specified application status.
     * âœ… FIXED: This method now properly handles status updates
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            Log::info('Status update request received', [
                'application_id' => $id,
                'request_data' => $request->all(),
                'user_id' => auth()->id()
            ]);

            // Validate request
            $validator = Validator::make($request->all(), [
                'status' => 'required|string|in:pending,approved,rejected,complete,partial',
                'rejection_reason' => 'nullable|string|max:1000',
                'notify_user' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                Log::warning('Validation failed', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Find the application
            $application = ServiceApplication::find($id);

            if (!$application) {
                Log::warning('Application not found', ['id' => $id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found'
                ], 404);
            }

            // Store old status for logging
            $oldStatus = $application->status;

            // Normalize status value (handle both 'complete' and 'approved')
            $newStatus = $request->status;
            if ($newStatus === 'complete') {
                $newStatus = 'approved';
            }

            // Update the application
            $application->status = $newStatus;
            
            // Add rejection reason if provided
            if ($newStatus === 'rejected' && $request->has('rejection_reason')) {
                $application->rejection_reason = $request->rejection_reason;
            }

            $application->save();

            Log::info('Application status updated successfully', [
                'application_id' => $id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'rejection_reason' => $application->rejection_reason ?? null
            ]);

            // Send notification to user if requested
            if ($request->get('notify_user', true)) {
                try {
                    $this->sendStatusNotification($application, $request->rejection_reason);
                    Log::info('User notification sent', ['application_id' => $id]);
                } catch (\Exception $e) {
                    Log::error('Failed to send user notification', [
                        'application_id' => $id,
                        'error' => $e->getMessage()
                    ]);
                    
                }
            }

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'Application status updated successfully',
                'data' => [
                    'id' => $application->id,
                    'status' => $application->status,
                    'rejection_reason' => $application->rejection_reason,
                    'updated_at' => $application->updated_at
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error updating application status', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update application status',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Legacy update method - kept for compatibility
     */
    public function update(Request $request, $id)
    {
        $application = ServiceApplication::find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'sometimes|in:complete,partial,processing,approved,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $application->update($request->only(['status']));

        return response()->json([
            'success' => true,
            'message' => 'Application updated successfully',
            'data' => $application
        ]);
    }

    /**
     * Remove the specified application.
     */
    public function destroy($id)
    {
        $application = ServiceApplication::find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }

        try {
            DB::beginTransaction();

            // Delete associated files
            foreach ($application->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            // Delete attachments records
            $application->attachments()->delete();

            // Delete the application
            $application->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Application deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get application statistics for current user.
     */
    public function statistics()
    {
        try {
            $userId = auth()->id();

            $total = ServiceApplication::where('user_id', $userId)->count();
            
            // Count approved (both 'complete' and 'approved' status)
            $approved = ServiceApplication::where('user_id', $userId)
                ->whereIn('status', ['complete', 'approved'])
                ->count();
            
            // Count pending/partial
            $pending = ServiceApplication::where('user_id', $userId)
                ->whereIn('status', ['partial', 'pending'])
                ->count();
            
            // Count rejected
            $rejected = ServiceApplication::where('user_id', $userId)
                ->where('status', 'rejected')
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'approved' => $approved,
                    'pending' => $pending,
                    'rejected' => $rejected,
                    // Legacy support
                    'complete' => $approved,
                    'partial' => $pending,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch statistics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics'
            ], 500);
        }
    }

    /**
     * Send notification to user about application status change
     */
    public function sendNotification(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|string|in:application_approved,application_rejected',
                'title' => 'required|string|max:255',
                'message' => 'required|string|max:1000',
                'data' => 'nullable|array'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $application = ServiceApplication::findOrFail($id);

            // Create notification in database
            $notificationData = [
                'type' => $request->type,
                'title' => $request->title,
                'message' => $request->message,
                'data' => array_merge($request->data ?? [], [
                    'application_id' => $application->id,
                    'service_name' => $application->service_name,
                    'created_at' => now()->toISOString()
                ])
            ];

            DB::table('notifications')->insert([
                'id' => \Str::uuid(),
                'type' => $request->type,
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $application->user_id,
                'data' => json_encode($notificationData),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Notification sent to user', [
                'user_id' => $application->user_id,
                'application_id' => $application->id,
                'type' => $request->type
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to send notification', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Private method to send status notification to user
     */
    private function sendStatusNotification($application, $reason = null)
    {
        try {
            $type = in_array($application->status, ['complete', 'approved']) 
                ? 'application_approved' 
                : 'application_rejected';
            
            $title = in_array($application->status, ['complete', 'approved'])
                ? 'Application Approved' 
                : 'Application Rejected';

            $message = in_array($application->status, ['complete', 'approved'])
                ? "Your application for \"{$application->service_name}\" has been approved!"
                : "Your application for \"{$application->service_name}\" has been rejected.";

            $data = [
                'application_id' => $application->id,
                'service_name' => $application->service_name,
                'status' => $application->status,
                'updated_at' => $application->updated_at->toISOString()
            ];

            if ($reason) {
                $data['reason'] = $reason;
            }

            // Create notification in database
            DB::table('notifications')->insert([
                'id' => \Str::uuid(),
                'type' => $type,
                'notifiable_type' => 'App\\Models\\User',
                'notifiable_id' => $application->user_id,
                'data' => json_encode([
                    'type' => $type,
                    'title' => $title,
                    'message' => $message,
                    'data' => $data
                ]),
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Status notification created', [
                'user_id' => $application->user_id,
                'application_id' => $application->id,
                'type' => $type
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create status notification', [
                'application_id' => $application->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
}