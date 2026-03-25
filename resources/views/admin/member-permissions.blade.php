@extends('layouts.admin')

@section('title', 'Manage Permissions - HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10">
    <div class="w-full">
        <!-- Header -->
        <div class="mb-12 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.members') }}" class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest flex items-center hover:text-theme-text-secondary transition mb-4">
                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                    Back to Member Management
                </a>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Manage Permissions</h1>
                <p class="text-sm text-theme-text-muted">Configuring administrative access for <span class="text-theme-text-secondary font-semibold">{{ $user->name }}</span> ({{ $user->email }})</p>
            </div>
            <div class="hidden md:block">
                <div class="px-6 py-4 bg-theme-surface rounded-2xl shadow-sm border border-theme-border">
                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest mb-1">Current Role</div>
                    <div class="text-xs font-semibold text-crimson uppercase tracking-wider flex items-center">
                        <span class="w-2 h-2 bg-crimson rounded-full mr-2"></span>
                        Administrator
                    </div>
                </div>
            </div>
        </div>

        {{-- AJAX Toast --}}
        <div id="permissionsToast" class="hidden mb-8 p-6 rounded-3xl items-center text-sm font-semibold uppercase tracking-wider">
            <div id="permissionsToastIcon" class="w-10 h-10 rounded-xl flex items-center justify-center text-white mr-4 shadow-sm shrink-0"></div>
            <p id="permissionsToastMsg"></p>
        </div>

        <form id="permissionsForm" action="{{ route('admin.members.permissions.update', $user) }}" method="POST">
            @csrf

            <div class="bg-theme-surface rounded-[2.5rem] shadow-xl border border-theme-border overflow-hidden">
                <div class="p-10 border-b border-theme-border bg-theme-bg/30">
                    <h2 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight flex items-center">
                        <svg class="w-6 h-6 mr-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Administrative Capabilities
                    </h2>
                    <p class="text-theme-text-muted text-[10px] font-semibold uppercase tracking-widest mt-2">Toggle specific permissions to grant or restrict access.</p>
                </div>

                <div class="p-10 space-y-4">
                    @php
                        $defaults = ['can_manage_inventory', 'can_manage_tables', 'can_approve_bookings'];
                        $currentPermissions = (is_null($user->permissions) || empty($user->permissions)) ? $defaults : $user->permissions;
                    @endphp
                    @foreach($availablePermissions as $permission => $label)
                        <label class="group flex items-center justify-between p-6 bg-theme-bg/50 border-2 border-transparent rounded-3xl cursor-pointer hover:border-amber hover:bg-theme-surface transition-all duration-300">
                            <div class="flex items-center gap-6">
                                <div class="w-12 h-12 rounded-2xl bg-theme-surface shadow-sm border border-theme-border flex items-center justify-center text-theme-text-muted group-hover:text-amber transition-colors">
                                    @if($permission === 'can_manage_members')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    @elseif($permission === 'can_view_member_history')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @elseif($permission === 'can_manage_inventory')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    @elseif($permission === 'can_manage_tables')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                                    @elseif($permission === 'can_approve_bookings')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-theme-text-secondary tracking-tight group-hover:text-amber transition-colors">{{ $label }}</div>
                                    <div class="text-[10px] uppercase font-semibold tracking-widest text-theme-text-muted mt-1 opacity-60">System Authority</div>
                                </div>
                            </div>

                            <div class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                       {{ in_array($permission, $currentPermissions) ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="w-14 h-8 bg-gray-200 border-2 border-transparent rounded-full peer peer-focus:ring-4 peer-focus:ring-amber/30 peer-checked:after:translate-x-[24px] after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all duration-300 peer-checked:bg-amber after:shadow-md"></div>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="p-10 bg-theme-bg/10 border-t border-theme-border flex justify-end gap-4">
                    <a href="{{ route('admin.members') }}" class="px-8 py-5 bg-theme-surface border-2 border-theme-border text-theme-text-muted text-[10px] font-bold uppercase tracking-widest rounded-2xl hover:border-theme-border/80 hover:-translate-y-0.5 transition-all active:scale-95">
                        Discard Changes
                    </a>
                    <button type="submit" id="permissionsSaveBtn" class="px-10 py-4 bg-accent-gradient text-white text-sm font-semibold rounded-xl hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-300 shadow-btn-primary active:scale-95"    >
                        Save Changes
                    </button>

                    <!-- <button type="submit" class="px-10 py-4 bg-accent-gradient text-white text-sm font-semibold rounded-xl hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-300 shadow-btn-primary active:scale-95">
                                Save Settings
                            </button> -->
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('permissionsForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        const form      = e.target;
        const btn       = document.getElementById('permissionsSaveBtn');
        const toast     = document.getElementById('permissionsToast');
        const toastMsg  = document.getElementById('permissionsToastMsg');
        const toastIcon = document.getElementById('permissionsToastIcon');

        // Loading state
        btn.disabled = true;
        btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Saving...`;

        try {
            const res  = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            });

            const data = await res.json();

            // Reset toast classes
            toast.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-100', 'bg-red-50', 'text-crimson', 'border-red-100', 'border-2');

            if (data.status === 'success') {
                toast.classList.add('bg-green-50', 'text-green-700', 'border-2', 'border-green-100');
                toastIcon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-white mr-4 shadow-sm shrink-0 bg-green-500';
                toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>`;
            } else {
                toast.classList.add('bg-red-50', 'text-crimson', 'border-2', 'border-red-100');
                toastIcon.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-white mr-4 shadow-sm shrink-0 bg-crimson';
                toastIcon.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>`;
            }

            toastMsg.textContent = data.message;
            toast.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // Auto-hide after 4 seconds
            setTimeout(() => toast.classList.add('hidden'), 4000);

        } catch (err) {
            console.error(err);
        } finally {
            btn.disabled = false;
            btn.innerHTML = 'Save Changes';
        }
    });
</script>
@endsection
