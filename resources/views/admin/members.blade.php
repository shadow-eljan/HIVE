@extends('layouts.admin')

@section('title', 'User Management - HMS Platform')

@section('content')
<div class="flex flex-col h-full bg-theme-bg overflow-hidden relative">
    <!-- Background Overlay -->
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="flex-1 overflow-y-auto px-8 py-8 lg:px-10 lg:py-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
        <div class="w-full">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">User Management</h1>
                    <p class="text-sm text-theme-text-muted">Manage platform access, roles, and administrative permissions.</p>
                </div>
            </div>

            @if(auth()->user()->isSuperAdmin())
            <!-- Super Admins (Only visible to Super Admins) -->
            <div class="mb-10">
                <h2 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight">Platform Members</h2>
                <p class="text-sm text-theme-text-muted">Registry of library members and administrative staff</p>
            </div>
                <div class="mb-5">
                    {{ $superAdmins->appends(['members_page' => $members->currentPage(), 'admins_page' => $admins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
                </div>
                <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-theme-bg/50 border-b border-theme-border">
                                <tr>
                                    <th class="px-8 py-5 text-left font-semibold text-theme-text-muted uppercase tracking-widest text-[10px]">Name</th>
                                    <th class="px-8 py-5 text-left font-semibold text-theme-text-muted uppercase tracking-widest text-[10px]">Email Address</th>
                                    <th class="px-8 py-5 text-right font-semibold text-theme-text-muted uppercase tracking-widest text-[10px]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border whitespace-nowrap">
                                @foreach($superAdmins as $sa)
                                <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group">
                                    <td class="px-8 py-6 font-semibold text-theme-text-secondary text-sm leading-tight">{{ $sa->name }}</td>
                                    <td class="px-8 py-6 text-theme-text-muted text-[10px] font-semibold tracking-wider">{{ $sa->email }}</td>
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex justify-end gap-3 transition-all duration-300">
                                            <a href="{{ route('admin.members.history', $sa) }}" class="p-3 bg-theme-bg border border-theme-border rounded-xl text-theme-text-muted hover:bg-amber hover:text-white transition shadow-sm" title="View History">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Administrators -->
            <div class="mb-10 pt-8">
                <h2 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-6 flex items-center">
                    <span class="w-2 h-6 bg-theme-text-muted/40 mr-3 rounded-full shadow-sm"></span>
                    Administrators
                </h2>
                <div class="mb-5">
                    {{ $admins->appends(['members_page' => $members->currentPage(), 'super_admins_page' => $superAdmins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
                </div>
                <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                        <thead class="bg-theme-bg/50 border-b border-theme-border">
                            <tr>
                                <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Name & Contact</th>
                                <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">User ID</th>
                                <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Current Permissions</th>
                                <th class="px-8 py-5 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Manage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-theme-border">
                            @foreach($admins as $admin)
                            <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group">
                                <td class="px-8 py-6">
                                    <div class="font-semibold text-theme-text-secondary text-sm leading-tight group-hover:text-amber transition-colors">{{ $admin->name }}</div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">{{ $admin->email }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider">UID: {{ $admin->id }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($admin->permissions ?? [] as $perm)
                                        <span class="px-3 py-1 bg-theme-accent-subtle/50 text-theme-text-secondary text-[10px] font-semibold uppercase rounded-lg tracking-widest">
                                            {{ str_replace('can_', '', $perm) }}
                                        </span>
                                        @endforeach
                                        @if(empty($admin->permissions))
                                        <span class="text-xs font-medium text-theme-text-muted/50 italic">Base Access Only</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-end gap-3 transition-all duration-300">
                                        @if(auth()->user()->isSuperAdmin())
                                        <a href="{{ route('admin.members.permissions', $admin) }}" class="p-3 bg-theme-bg border border-theme-border rounded-xl text-theme-text-muted hover:bg-green-500 hover:text-white transition shadow-sm" title="Manage Permissions">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.members.demote', $admin) }}" method="POST"
                                              x-data="{ removed: false }" x-show="!removed"
                                              @submit.prevent="window.submitAjax({ 
                                                  url: $el.action,
                                                  confirmTitle: 'Revoke Admin Access?',
                                                  confirmText: 'Are you sure you want to strip this user of all administrative privileges?', 
                                                  confirmType: 'danger',
                                                  onSuccess: () => window.location.reload()
                                              })">
                                            @csrf
                                            <button type="submit" class="p-3 bg-crimson/5 border border-crimson/10 text-crimson rounded-xl hover:bg-crimson hover:text-white transition shadow-sm" title="Demote to Member">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                            </button>
                                        </form>
                                        @endif
                                        <a href="{{ route('admin.members.history', $admin) }}" class="p-3 bg-theme-bg border border-theme-border rounded-xl text-theme-text-muted hover:bg-amber hover:text-white transition shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Members Section -->
            <div class="mb-10 pt-8">
                <h2 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-6 flex items-center">
                    <span class="w-2 h-6 bg-theme-text-muted/40 mr-3 rounded-full shadow-sm"></span>
                    Library Members
                </h2>
                <div class="mb-5">
                    {{ $members->appends(['admins_page' => $admins->currentPage(), 'super_admins_page' => $superAdmins->currentPage()])->links('vendor.pagination.tailwind-custom') }}
                </div>
                <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                        <thead class="bg-theme-bg/50 border-b border-theme-border">
                            <tr>
                                <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Name & Contact</th>
                                <th class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">User ID</th>
                                <th class="px-8 py-5 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">Manage</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-theme-border">
                            @foreach($members as $member)
                            <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group">
                                <td class="px-8 py-6">
                                    <div class="font-semibold text-theme-text-secondary text-sm leading-tight group-hover:text-amber transition-colors">{{ $member->name }}</div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">{{ $member->email }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider">UID: {{ $member->id }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-end gap-3 transition-all duration-300">
                                        @if(auth()->user()->isSuperAdmin())
                                         <form action="{{ route('admin.members.promote', $member) }}" method="POST"
                                              @submit.prevent="window.submitAjax({ 
                                                  url: $el.action,
                                                  confirmTitle: 'Promote to Admin?',
                                                  confirmText: 'Grant this member full administrative access to the platform tools?', 
                                                  onSuccess: () => window.location.reload()
                                              })">
                                            @csrf
                                            <button type="submit" class="p-3 bg-amber/10 border border-amber/20 text-amber rounded-xl hover:bg-amber hover:text-white transition shadow-sm" title="Promote to Admin">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                            </button>
                                        </form>
                                         <form action="{{ route('admin.members.destroy', $member) }}" method="POST" 
                                              x-data="{ removed: false }" x-show="!removed"
                                              @submit.prevent="window.submitAjax({ 
                                                  url: $el.action,
                                                  method: 'DELETE',
                                                  confirmTitle: 'Permanently Delete Member?',
                                                  confirmText: 'Warning: This action will permanently remove this member account and all associated history. Proceed with caution?', 
                                                  confirmType: 'danger',
                                                  onSuccess: () => { removed = true; }
                                              })">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-3 bg-crimson/5 border border-crimson/10 text-crimson rounded-xl hover:bg-crimson hover:text-white transition shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                        @endif
                                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('can_view_profiles'))
                                        <a href="{{ route('admin.members.show', $member) }}" class="p-3 bg-theme-bg border border-theme-border rounded-xl text-theme-text-muted hover:bg-amber hover:text-white transition shadow-sm" title="View Profile">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </a>
                                        @endif
                                        <a href="{{ route('admin.members.history', $member) }}" class="p-3 bg-theme-bg border border-theme-border rounded-xl text-theme-text-muted hover:bg-amber hover:text-white transition shadow-sm" title="View History">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- System Settings (Super Admin Only) -->
            @if(auth()->user()->isSuperAdmin())
            <div class="mt-20 pt-16 border-t border-theme-border">
                <h2 class="font-sans text-2xl font-semibold text-theme-text-primary mb-10 tracking-tight">
                    Platform Control Center
                </h2>

                <div class="bg-theme-surface rounded-[2.5rem] p-10 shadow-sm border border-theme-border relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-amber/5 rounded-bl-full -mr-10 -mt-10 transition-all duration-500 group-hover:scale-150 group-hover:bg-amber/10"></div>
                    
                    <form action="{{ route('admin.settings.save') }}" method="POST" class="relative z-10"
                          @submit.prevent="window.submitAjax({
                              url: $el.action,
                              confirmTitle: 'Update Platform Settings?',
                              confirmText: 'This will update the financial and notification rules for the whole platform. Continue?',
                              data: new FormData($el),
                              onSuccess: () => {}
                          })">
                        @csrf
                        <div>
                            <!-- Financial Settings -->
                                <h3 class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mb-8 border-b border-theme-border pb-4">Financial & Fine Regulations</h3>
                                <div class="max-w-md">
                                    <label class="block text-sm font-semibold text-theme-text-secondary mb-3">Default Fine Amount (NPR per day late)</label>
                                    <div class="relative group/input">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-theme-text-muted font-bold text-sm">NPR</span>
                                        </div>
                                        <input type="number" name="default_fine_per_day" 
                                               value="{{ \App\Models\PlatformSetting::get('default_fine_per_day', 15) }}"
                                               class="w-full bg-theme-bg border border-theme-border rounded-xl pl-14 pr-4 py-4 text-theme-text-primary font-bold focus:ring-amber focus:border-amber transition shadow-sm group-hover/input:border-amber/50">
                                    </div>
                                    <p class="mt-3 text-[11px] text-theme-text-muted font-medium italic">This amount will be used to calculate fines for all late book returns automatically.</p>
                                </div>
                            </div>

                            <h3 class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mb-8 border-b border-theme-border pb-4">Admin Dashboard Notification Rules</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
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
                                <label class="flex items-center p-5 bg-theme-bg border border-theme-border rounded-2xl cursor-pointer hover:border-amber hover:bg-theme-accent-subtle transition-all duration-300 group/label shadow-sm hover:shadow-md">
                                    <div class="relative">
                                        <input type="checkbox" name="admin_notification_visibility[]" value="{{ $type }}" 
                                               class="w-5 h-5 rounded-md border-theme-border text-amber focus:ring-amber focus:ring-offset-0 transition"
                                               {{ in_array($type, $visibility) ? 'checked' : '' }}>
                                    </div>
                                    <span class="ml-4 text-sm font-semibold text-theme-text-primary group-hover/label:text-theme-accent-text transition-colors">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-12 flex justify-end">
                            <button type="submit" class="px-10 py-4 bg-accent-gradient text-white text-sm font-semibold rounded-xl hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-300 shadow-btn-primary active:scale-95">
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
