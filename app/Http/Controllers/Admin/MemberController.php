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
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only super admins or admins with permission can access
        if (!$user->isSuperAdmin() && !$user->hasPermission('can_manage_members')) {
            abort(403, 'Unauthorized');
        }

        $members = User::where('role', 'member')->paginate(10, ['*'], 'members_page');
        $admins = User::where('role', 'admin')->paginate(10, ['*'], 'admins_page');
        $superAdmins = User::where('role', 'super_admin')->paginate(10, ['*'], 'super_admins_page');

        return view('admin.members', compact('members', 'admins', 'superAdmins'));
    }

    public function promote(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can promote users
        if (!$authUser->isSuperAdmin()) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Only super admins can promote users'], 403);
            }
            abort(403, 'Only super admins can promote users');
        }

        $user->update([
            'role' => 'admin',
            'permissions' => ['can_approve_bookings', 'can_manage_inventory', 'can_manage_tables']
        ]);

        \App\Models\ActivityLog::log('promotion', 'User promoted to Admin status', [
            'target_user_id' => $user->id,
            'target_user_name' => $user->name
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'User promoted to Admin successfully.']);
        }

        return back()->with('success', 'User promoted to Admin with default permissions successfully.');
    }

    public function demote(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can demote users
        if (!$authUser->isSuperAdmin()) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Only super admins can demote users'], 403);
            }
            abort(403, 'Only super admins can demote users');
        }

        // Prevent demoting super admins
        if ($user->isSuperAdmin()) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Cannot demote a super admin'], 422);
            }
            return back()->with('error', 'Cannot demote a super admin');
        }

        $user->update(['role' => 'member', 'permissions' => null]);

        \App\Models\ActivityLog::log('demotion', 'User demoted to Member status', [
            'target_user_id' => $user->id,
            'target_user_name' => $user->name
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'User demoted to Member successfully.']);
        }

        return back()->with('success', 'User demoted to Member successfully.');
    }

    public function destroy(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins or admins with permission can delete
        if (!$authUser->isSuperAdmin() && !$authUser->hasPermission('can_manage_members')) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
            abort(403, 'Unauthorized');
        }

        // Prevent deleting super admins
        if ($user->isSuperAdmin()) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Cannot delete a super admin'], 422);
            }
            return back()->with('error', 'Cannot delete a super admin');
        }

        // Prevent self-deletion
        if ($user->id === $authUser->id) {
            if (request()->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Cannot delete your own account'], 422);
            }
            return back()->with('error', 'Cannot delete your own account');
        }

        $user->delete();

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'User deleted successfully.']);
        }

        return back()->with('success', 'User deleted successfully.');
    }

    public function grantPermission(User $user, Request $request)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can grant permissions
        if (!$authUser->isSuperAdmin()) {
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
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can revoke permissions
        if (!$authUser->isSuperAdmin()) {
            abort(403, 'Only super admins can revoke permissions');
        }

        $permission = $request->input('permission');
        $user->revokePermission($permission);
        
        return back()->with('success', 'Permission revoked successfully.');
    }

    public function editPermissions(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can manage permissions
        if (!$authUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Only manage for admins
        if (!$user->isAdmin() || $user->isSuperAdmin()) {
            return redirect()->route('admin.members')->with('error', 'Can only manage permissions for regular admins');
        }

        $availablePermissions = [
            'can_manage_members' => 'Manage Members (Add/Delete/Promote)',
            'can_view_member_history' => 'View Member History',
            'can_manage_inventory' => 'Manage Library Inventory',
            'can_manage_tables' => 'Manage Coworking Tables',
            'can_approve_bookings' => 'Approve/Reject Bookings',
            'can_view_profiles' => 'View Member Profiles',
        ];

        return view('admin.member-permissions', compact('user', 'availablePermissions'));
    }

    public function updatePermissions(User $user, Request $request)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Only super admins can manage permissions
        if (!$authUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }

        $permissions = $request->input('permissions', []);
        $user->update(['permissions' => $permissions]);

        \App\Models\ActivityLog::log('permission_change', 'Admin permissions updated', [
            'target_user_id' => $user->id,
            'target_user_name' => $user->name,
            'new_permissions' => $permissions
        ]);

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Permissions updated successfully.']);
        }

        return redirect()->route('admin.members')->with('success', 'Permissions updated successfully.');
    }

    public function show(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Check permissions
        if (!$authUser->isSuperAdmin() && !$authUser->hasPermission('can_view_profiles')) {
            abort(403, 'Unauthorized');
        }

        // Booking Type Stats
        $typeStats = $user->bookings()
            ->select('bookable_type', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('bookable_type')
            ->get()
            ->mapWithKeys(function ($item) {
                $type = class_basename($item->bookable_type);
                $label = match($type) {
                    'Seat' => 'Seat',
                    'CoworkingTable' => 'Table',
                    'Book' => 'Book',
                    default => $type
                };
                return [$label => $item->total];
            });

        // Approval Stats (Approved/Rejected only)
        $approvalStats = $user->bookings()
            ->whereIn('status', ['approved', 'rejected'])
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [ucfirst($item->status) => $item->total];
            });

        return view('admin.user-profile', compact('user', 'typeStats', 'approvalStats'));
    }

    public function viewHistory(User $user)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        // Check permissions
        if (!$authUser->isSuperAdmin() && !$authUser->hasPermission('can_view_member_history')) {
            abort(403, 'Unauthorized');
        }

        $bookings = $user->bookings()->with('bookable')->latest()->paginate(20);
        
        return view('admin.user-history', compact('user', 'bookings'));
    }

    public function saveSettings(Request $request)
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();

        if (!$authUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }

        if ($request->has('admin_notification_visibility')) {
            \App\Models\PlatformSetting::set('admin_notification_visibility', $request->input('admin_notification_visibility'));
        }

        if ($request->has('default_fine_per_day')) {
            \App\Models\PlatformSetting::set('default_fine_per_day', (int) $request->input('default_fine_per_day'));
        }

        if (request()->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Platform settings updated successfully.']);
        }

        return back()->with('success', 'Platform settings updated successfully.');
    }
}
