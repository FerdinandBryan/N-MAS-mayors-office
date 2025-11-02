<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserChatController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('user.chat.index', compact('admins'));
    }

    public function fetchMessages()
    {
        $userId = Auth::id();
        
        $messages = Message::where(function($query) use ($userId) {
            $query->where('sender_id', $userId)->where('sender_type', 'user');
        })->orWhere(function($query) use ($userId) {
            $query->where('receiver_id', $userId)->where('receiver_type', 'user');
        })->orderBy('created_at', 'asc')->get();

        Message::where('receiver_id', $userId)
            ->where('receiver_type', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'receiver_id' => 'required|exists:users,id'
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'sender_type' => 'user',
            'receiver_id' => $request->receiver_id,
            'receiver_type' => 'admin',
            'message' => $request->message,
            'is_read' => false
        ]);

        return response()->json($message);
    }

    public function getUnreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('receiver_type', 'user')
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
