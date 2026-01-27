<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'member')->get();
        $admins = User::where('role', 'admin')->get();

        return view('admin.members', compact('members', 'admins'));
    }

    public function promote(User $user)
    {
        $user->update(['role' => 'admin']);
        return back()->with('success', 'User promoted to Admin successfully.');
    }
}
