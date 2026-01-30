<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index()
    {
        // Only super admins or admins with permission can access
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->hasPermission('can_manage_members')) {
            abort(403, 'Unauthorized');
        }

        $members = User::where('role', 'member')->get();
        $admins = User::where('role', 'admin')->get();
        $superAdmins = User::where('role', 'super_admin')->get();

        return view('admin.members', compact('members', 'admins', 'superAdmins'));
    }

    public function promote(User $user)
    {
        // Only super admins can promote users
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can promote users');
        }

        $user->update(['role' => 'admin']);
        return back()->with('success', 'User promoted to Admin successfully.');
    }

    public function demote(User $user)
    {
        // Only super admins can demote users
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can demote users');
        }

        // Prevent demoting super admins
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Cannot demote a super admin');
        }

        $user->update(['role' => 'member', 'permissions' => null]);
        return back()->with('success', 'User demoted to Member successfully.');
    }

    public function destroy(User $user)
    {
        // Only super admins or admins with permission can delete
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->hasPermission('can_manage_members')) {
            abort(403, 'Unauthorized');
        }

        // Prevent deleting super admins
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Cannot delete a super admin');
        }

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function grantPermission(User $user, Request $request)
    {
        // Only super admins can grant permissions
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can grant permissions');
        }

        // Only grant to admins
        if (!$user->isAdmin() || $user->isSuperAdmin()) {
            return back()->with('error', 'Can only grant permissions to regular admins');
        }

        $permission = $request->input('permission');
        $user->grantPermission($permission);
        
        return back()->with('success', 'Permission granted successfully.');
    }

    public function revokePermission(User $user, Request $request)
    {
        // Only super admins can revoke permissions
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Only super admins can revoke permissions');
        }

        $permission = $request->input('permission');
        $user->revokePermission($permission);
        
        return back()->with('success', 'Permission revoked successfully.');
    }

    public function viewHistory(User $user)
    {
        // Check permissions
        if (!Auth::user()->isSuperAdmin() && !Auth::user()->hasPermission('can_view_member_history')) {
            abort(403, 'Unauthorized');
        }

        $bookings = $user->bookings()->with('bookable')->latest()->paginate(20);
        
        return view('admin.user-history', compact('user', 'bookings'));
    }
}
