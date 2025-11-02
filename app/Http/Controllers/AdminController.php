<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\User;

class AdminController extends Controller
{
    public function statistics()
    {
        try {
            $stats = [
                'total_applications' => Application::count(),
                'pending_applications' => Application::where('status', 'pending')->count(),
                'approved_applications' => Application::where('status', 'approved')->count(),
                'rejected_applications' => Application::where('status', 'rejected')->count(),
                'total_users' => User::count(),
            ];
            
            return response()->json(['success' => true, 'data' => $stats]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch statistics'], 500);
        }
    }

    public function applications()
    {
        try {
            $applications = Application::with('user')->latest()->get();
            return response()->json(['success' => true, 'data' => $applications]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch applications'], 500);
        }
    }

    public function users()
    {
        try {
            $users = User::latest()->get();
            return response()->json(['success' => true, 'data' => $users]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch users'], 500);
        }
    }
}