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
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-green-500 hover:text-white transition group-hover:shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                    </button>
                                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-gray-100 z-50 p-4 text-left whitespace-normal">
                                        <p class="text-[10px] font-black uppercase text-gray-400 mb-4 tracking-widest">Toggle Permissions</p>
                                        <div class="space-y-2">
                                            @foreach(['can_manage_members', 'can_view_member_history'] as $p)
                                            <form action="{{ $admin->hasPermission($p) ? route('admin.members.revoke-permission', $admin) : route('admin.members.grant-permission', $admin) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="permission" value="{{ $p }}">
                                                <button type="submit" class="w-full text-left px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-colors {{ $admin->hasPermission($p) ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-green-50 text-green-600 hover:bg-green-100' }}">
                                                    {{ $admin->hasPermission($p) ? 'Revoke' : 'Grant' }} {{ str_replace('_', ' ', $p) }}
                                                </button>
                                            </form>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('admin.members.demote', $admin) }}" method="POST">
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
                                <form action="{{ route('admin.members.promote', $member) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-3 bg-jack-grey rounded-xl text-amber hover:bg-amber hover:text-charcoal transition group-hover:shadow-md" title="Promote to Admin">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    </button>
                                </form>
                                <form action="{{ route('admin.members.destroy', $member) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this member?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3 bg-jack-grey rounded-xl text-crimson hover:bg-crimson hover:text-white transition group-hover:shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('admin.members.history', $member) }}" class="p-3 bg-jack-grey rounded-xl text-charcoal hover:bg-amber transition group-hover:shadow-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
