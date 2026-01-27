@extends('layouts.admin')

@section('title', 'User Management - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">User Management</h1>
                <p class="text-gray-500 font-medium">Manage platform access, roles, and administrative promotions.</p>
            </div>
        </div>

        <!-- Admins Section -->
        <div class="mb-12">
            <h2 class="text-lg font-black text-charcoal mb-4 flex items-center">
                <span class="w-2 h-6 bg-amber mr-3 rounded-full"></span>
                Administrator Team
            </h2>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Administrator</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Email Address</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Role Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($admins as $admin)
                        <tr class="hover:bg-jack-grey/30 transition">
                            <td class="px-8 py-5">
                                <div class="font-black text-charcoal">{{ $admin->name }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-sm font-bold text-gray-500">{{ $admin->email }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-charcoal text-white text-[10px] font-black uppercase rounded-full tracking-widest">SUPER ADMIN</span>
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
                <span class="w-2 h-6 bg-crimson mr-3 rounded-full"></span>
                Active Members
            </h2>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-jack-grey/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Member Name</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Email Address</th>
                            <th class="px-8 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($members as $member)
                        <tr class="hover:bg-jack-grey/30 transition">
                            <td class="px-8 py-5">
                                <div class="font-black text-charcoal">{{ $member->name }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-sm font-bold text-gray-500">{{ $member->email }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <form action="{{ route('admin.members.promote', $member) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-amber text-charcoal text-[10px] font-black uppercase rounded-xl hover:bg-charcoal hover:text-white transition shadow-sm active:scale-95">
                                        PROMOTE TO ADMIN
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        @if($members->isEmpty())
                        <tr>
                            <td colspan="3" class="px-8 py-10 text-center text-gray-400 font-bold uppercase italic text-xs">No regular members found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
