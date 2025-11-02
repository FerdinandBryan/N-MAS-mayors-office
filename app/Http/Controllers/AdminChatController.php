<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminChatController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')
            ->withCount(['messages as unread_count' => function($query) {
                $query->where('is_read', false)->where('sender_type', 'user');
            }])
            ->get();
        
        return view('admin.chat.index', compact('users'));
    }

    public function getConversations()
    {
        $adminId = Auth::id();
        
        $users = User::where('role', 'user')
            ->select('id', 'first_name', 'last_name', 'email', 'created_at')
            ->get()
            ->map(function($user) use ($adminId) {
                // Get last message for this user (both directions)
                $lastMessage = Message::where(function($query) use ($user, $adminId) {
                    // Messages from user to admin
                    $query->where('sender_id', $user->id)
                          ->where('receiver_id', $adminId);
                })->orWhere(function($query) use ($user, $adminId) {
                    // Messages from admin to user
                    $query->where('sender_id', $adminId)
                          ->where('receiver_id', $user->id);
                })->latest()->first();
                
                // Get unread count (only messages FROM user TO admin)
                $unreadCount = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $adminId)
                    ->where('is_read', false)
                    ->count();
                
                return [
                    'user_id' => $user->id,
                    'user_name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: 'Unknown User',
                    'user_email' => $user->email ?? '',
                    'last_message' => $lastMessage ? $lastMessage->message : '',
                    'last_message_time' => $lastMessage ? $lastMessage->created_at : null,
                    'unread_count' => $unreadCount
                ];
            });

        return response()->json([
            'success' => true,
            'conversations' => $users
        ]);
    }

    public function getConversation($userId)
    {
        $adminId = Auth::id();
        
        // Get ALL messages between admin and user (both directions)
        $messages = Message::where(function($query) use ($userId, $adminId) {
            // Messages FROM user TO admin
            $query->where('sender_id', $userId)
                  ->where('receiver_id', $adminId);
        })->orWhere(function($query) use ($userId, $adminId) {
            // Messages FROM admin TO user
            $query->where('sender_id', $adminId)
                  ->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')->get();

        // Add helpful fields for frontend
        $messages = $messages->map(function($message) use ($adminId) {
            $message->is_admin = ($message->sender_id == $adminId);
            $message->sender_type = ($message->sender_id == $adminId) ? 'admin' : 'user';
            return $message;
        });

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    public function fetchMessages($userId)
    {
        return $this->getConversation($userId);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000'
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'sender_type' => 'admin',
            'receiver_id' => $request->receiver_id,
            'receiver_type' => 'user',
            'message' => $request->message,
            'is_read' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => $message
        ], 201);
    }

    public function getUnreadCount()
    {
        $adminId = Auth::id();
        
        // Count unread messages FROM users TO admin
        $count = Message::where('receiver_id', $adminId)
            ->where('is_read', false)
            ->whereHas('sender', function($query) {
                $query->where('role', 'user');
            })
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    public function markConversationAsRead($userId)
    {
        $adminId = Auth::id();
        
        // Mark messages FROM user TO admin as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $adminId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Conversation marked as read'
        ]);
    }

    public function deleteMessage($messageId)
    {
        $message = Message::findOrFail($messageId);
        
        if ($message->sender_id !== Auth::id() && $message->receiver_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this message'
            ], 403);
        }

        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully'
        ]);
    }

    public function getAllMessages()
    {
        $messages = Message::with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
}