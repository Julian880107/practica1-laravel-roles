<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Audit;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPosts = Post::count();
        $totalUsers = User::count();
        $totalComments = Comment::count();
        $totalAudits = Audit::count();

        $recentPosts = Post::with('author', 'category')
            ->latest()
            ->take(5)
            ->get();

        $recentAudits = Audit::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'totalUsers',
            'totalComments',
            'totalAudits',
            'recentPosts',
            'recentAudits'
        ));
    }

    public function audits()
    {
        $audits = Audit::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.audits', compact('audits'));
    }
}