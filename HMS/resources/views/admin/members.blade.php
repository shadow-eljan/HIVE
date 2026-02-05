@extends('layouts.admin')

@section('title', 'User Management - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">User Management</h1>
                <p class="text-gray-500 font-medium">Manage platform access, roles, and administrative permissions.</p>
            </div>
        </div>

        @if(auth()->user()->isSuperAdmin())
        <!-- Super Admins (Only visible to Super Admins) -->
        <div class="mb-12">
            <h2 class="text-lg font-black text-charcoal mb-4 flex items-center">
                <span class="w-2 h-6 bg-amber mr-3 rounded-full"></span>
                Super Administrators
            </h2>
            <div class="mb-4">
                {{ $superAdmins->appends(['members_page' => $members->currentPage(), 'admins_page' => $admins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
            </div>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left font-black text-gray-400 uppercase tracking-widest text-[10px]">Name</th>
                            <th class="px-8 py-4 text-left font-black text-gray-400 uppercase tracking-widest text-[10px]">Email</th>
                            <th class="px-8 py-4 text-right font-black text-gray-400 uppercase tracking-widest text-[10px]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 whitespace-nowrap">
                        @foreach($superAdmins as $sa)
                        <tr class="hover:bg-jack-grey/30 transition group">
                            <td class="px-8 py-5 font-black text-charcoal">{{ $sa->name }}</td>
                            <td class="px-8 py-5 text-gray-500 font-bold">{{ $sa->email }}</td>
                            <td class="px-8 py-5 text-right">
                                <a href="{{ route('admin.members.history', $sa) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-amber transition-colors inline-flex items-center group-hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Administrators -->
        <div class="mb-12">
            <h2 class="text-lg font-black text-charcoal mb-4 flex items-center">
                <span class="w-2 h-6 bg-crimson mr-3 rounded-full"></span>
                Administrator Team
            </h2>
            <div class="mb-4">
                {{ $admins->appends(['members_page' => $members->currentPage(), 'super_admins_page' => $superAdmins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
            </div>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left font-black text-gray-400 uppercase tracking-widest text-[10px]">Administrator</th>
                            <th class="px-8 py-4 text-left font-black text-gray-400 uppercase tracking-widest text-[10px]">Permissions</th>
                            <th class="px-8 py-4 text-right font-black text-gray-400 uppercase tracking-widest text-[10px]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($admins as $admin)
                        <tr class="hover:bg-jack-grey/30 transition group">
                            <td class="px-8 py-5">
                                <div class="font-black text-charcoal">{{ $admin->name }}</div>
                                <div class="text-[10px] text-gray-400 font-bold">{{ $admin->email }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($admin->permissions ?? [] as $perm)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-[9px] font-black rounded-lg uppercase border border-green-200">
                                        {{ str_replace('can_', '', $perm) }}
                                    </span>
                                    @endforeach
                                    @if(empty($admin->permissions))
                                    <span class="text-[10px] font-bold text-gray-400 italic">No extra perms</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-5 text-right flex justify-end gap-2">
                                @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.members.permissions', $admin) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-green-500 hover:text-white transition group-hover:shadow-md" title="Manage Permissions">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                </a>
                                 <form action="{{ route('admin.members.demote', $admin) }}" method="POST"
                                      @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
                                          detail: { 
                                              title: 'Demote Administrator', 
                                              message: 'Are you sure you want to strip this user of all administrative privileges?', 
                                              confirmText: 'Demote Now',
                                              type: 'danger',
                                              onConfirm: () => $el.submit() 
                                          } 
                                      }))">
                                    @csrf
                                    <button type="submit" class="p-3 bg-jack-grey rounded-xl text-crimson hover:bg-crimson hover:text-white transition group-hover:shadow-md" title="Demote to Member">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('admin.members.history', $admin) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-amber transition group-hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Members Section -->
        <div>
            <h2 class="text-lg font-black text-charcoal mb-4 flex items-center">
                <span class="w-2 h-6 bg-charcoal mr-3 rounded-full"></span>
                Active Members
            </h2>
            <div class="mb-4">
                {{ $members->appends(['admins_page' => $admins->currentPage(), 'super_admins_page' => $superAdmins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
            </div>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left font-black text-gray-400 uppercase tracking-widest text-[10px]">Member</th>
                            <th class="px-8 py-4 text-right font-black text-gray-400 uppercase tracking-widest text-[10px]">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($members as $member)
                        <tr class="hover:bg-jack-grey/30 transition group">
                            <td class="px-8 py-5">
                                <div class="font-black text-charcoal">{{ $member->name }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase">{{ $member->email }}</div>
                            </td>
                            <td class="px-8 py-5 text-right flex justify-end gap-2">
                                @if(auth()->user()->isSuperAdmin())
                                 <form action="{{ route('admin.members.promote', $member) }}" method="POST"
                                      @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
                                          detail: { 
                                              title: 'Promote to Admin', 
                                              message: 'Grant this member full administrative access to the platform tools?', 
                                              confirmText: 'Promote Member',
                                              type: 'confirm',
                                              onConfirm: () => $el.submit() 
                                          } 
                                      }))">
                                    @csrf
                                    <button type="submit" class="p-3 bg-jack-grey rounded-xl text-amber hover:bg-amber hover:text-charcoal transition group-hover:shadow-md" title="Promote to Admin">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    </button>
                                </form>
                                 <form action="{{ route('admin.members.destroy', $member) }}" method="POST" 
                                      @submit.prevent="window.dispatchEvent(new CustomEvent('confirm', { 
                                          detail: { 
                                              title: 'Delete Member', 
                                              message: 'Warning: This action will permanently remove this member account and all associated history. Proceed with caution?', 
                                              confirmText: 'Delete Permanently',
                                              type: 'danger',
                                              onConfirm: () => $el.submit() 
                                          } 
                                      }))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3 bg-jack-grey rounded-xl text-crimson hover:bg-crimson hover:text-white transition group-hover:shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                                @endif
                                @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('can_view_profiles'))
                                <a href="{{ route('admin.members.show', $member) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-amber transition group-hover:shadow-md mr-1" title="View Profile">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </a>
                                @endif
                                <a href="{{ route('admin.members.history', $member) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-amber transition group-hover:shadow-md" title="View History">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- System Settings (Super Admin Only) -->
        @if(auth()->user()->isSuperAdmin())
        <div class="mt-16 pt-12 border-t border-gray-200">
            <h2 class="text-2xl font-black text-charcoal mb-8 flex items-center tracking-tighter">
                <svg class="w-6 h-6 mr-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Platform Controls
            </h2>

            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <form action="{{ route('admin.settings.save') }}" method="POST">
                    @csrf
                    <div>
                        <h3 class="text-sm font-black text-charcoal uppercase tracking-widest mb-6">Dashboard Notification Visibility (for Admins)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @php
                                $visibility = \App\Models\PlatformSetting::get('admin_notification_visibility', ['booking_request', 'booking_approval', 'booking_rejection']);
                                $types = [
                                    'booking_request' => 'New Booking Requests',
                                    'booking_approval' => 'Booking Approvals',
                                    'booking_rejection' => 'Booking Rejections',
                                    'booking_handover' => 'Resource Handovers',
                                    'login' => 'User Logins',
                                    'logout' => 'User Logouts',
                                    'promotion' => 'User Promotions',
                                    'demotion' => 'User Demotions',
                                    'permission_change' => 'Permission Updates'
                                ];
                            @endphp

                            @foreach($types as $type => $label)
                            <label class="flex items-center p-4 bg-jack-grey rounded-2xl cursor-pointer hover:bg-amber/10 transition group">
                                <input type="checkbox" name="admin_notification_visibility[]" value="{{ $type }}" 
                                       class="w-5 h-5 rounded-lg border-gray-300 text-charcoal focus:ring-amber focus:ring-offset-0"
                                       {{ in_array($type, $visibility) ? 'checked' : '' }}>
                                <span class="ml-4 text-xs font-bold text-gray-500 uppercase tracking-tight group-hover:text-charcoal">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-10 flex justify-end">
                        <button type="submit" class="px-8 py-4 bg-charcoal text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-amber hover:text-charcoal transition-all shadow-xl active:scale-95">
                            Update Platform Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
