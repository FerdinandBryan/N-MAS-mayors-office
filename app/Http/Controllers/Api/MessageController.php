<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    /**
     * Get all messages for the authenticated user
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Get all messages where user is sender or receiver
            $messages = Message::forUser($user->id)
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark received messages as read
            Message::forUser($user->id)
                ->where('receiver_id', $user->id)
                ->where('receiver_type', 'user')
                ->unread()
                ->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Messages retrieved successfully',
                'data' => $messages
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve messages',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send a new message
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'message' => 'required|string|max:5000',
                'receiver_type' => 'required|in:admin,user',
                'receiver_id' => 'nullable|integer|exists:users,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = $request->user();

            // Create the message
            $message = Message::create([
                'sender_id' => $user->id,
                'sender_type' => 'user',
                'receiver_id' => $request->receiver_id ?: \DB::table('users')->where('is_admin', true)->value('id'),
                'receiver_type' => $request->receiver_type,
                'message' => $request->message,
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => $message
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get unread message count for authenticated user
     */
    public function unreadCount(Request $request)
    {
        try {
            $user = $request->user();

            $count = Message::where('receiver_id', $user->id)
                ->where('receiver_type', 'user')
                ->unread()
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Unread count retrieved',
                'data' => [
                    'count' => $count
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark a specific message as read
     */
    public function markAsRead(Request $request, $id)
    {
        try {
            $user = $request->user();

            $message = Message::where('id', $id)
                ->where('receiver_id', $user->id)
                ->where('receiver_type', 'user')
                ->firstOrFail();

            $message->markAsRead();

            return response()->json([
                'success' => true,
                'message' => 'Message marked as read',
                'data' => $message
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark message as read',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Delete a message
     */
    public function destroy(Request $request, $id)
    {
        try {
            $user = $request->user();

            $message = Message::where('id', $id)
                ->where(function ($query) use ($user) {
                    $query->where('sender_id', $user->id)
                        ->where('sender_type', 'user');
                })
                ->firstOrFail();

            $message->delete();

            return response()->json([
                'success' => true,
                'message' => 'Message deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete message',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}