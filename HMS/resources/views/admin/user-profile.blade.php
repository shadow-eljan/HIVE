@extends('layouts.admin')

@section('title', 'Member Profile - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8 flex items-center gap-4">
            <a href="{{ route('admin.members') }}" class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center text-charcoal hover:bg-amber transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-4xl font-extrabold text-charcoal tracking-tighter">Member Profile</h1>
                <p class="text-gray-500 font-medium tracking-tight">Viewing details for <span class="text-charcoal font-bold">{{ $user->name }}</span></p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-12 shadow-xl shadow-gray-200/50 border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-br from-charcoal to-black"></div>
            
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="mb-6 relative">
                    <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random' }}" 
                         alt="{{ $user->name }}" 
                         class="w-40 h-40 rounded-full border-[6px] border-white shadow-2xl object-cover">
                    
                    <div class="absolute bottom-2 right-2">
                        <span class="px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-widest border-2 border-white shadow-md
                            {{ $user->isAdmin() ? 'bg-amber text-charcoal' : 'bg-charcoal text-white' }}">
                            {{ str_replace('_', ' ', $user->role) }}
                        </span>
                    </div>
                </div>

                <h2 class="text-3xl font-extrabold text-charcoal tracking-tight mb-2">{{ $user->name }}</h2>
                <div class="text-gray-500 font-medium text-lg mb-10">{{ $user->email }}</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-2xl">
                    <div class="p-6 bg-jack-grey rounded-2xl flex flex-col items-center justify-center">
                        <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2">Phone Number</span>
                        <span class="text-xl font-bold text-charcoal">{{ $user->phone ?? 'Not Set' }}</span>
                    </div>
                    
                    <div class="p-6 bg-jack-grey rounded-2xl flex flex-col items-center justify-center">
                        <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2">Account Status</span>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full {{ $user->status !== 'inactive' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            <span class="text-xl font-bold text-charcoal capitalize">{{ $user->status ?? 'Active' }}</span>
                        </div>
                    </div>

                    <div class="p-6 bg-jack-grey rounded-2xl flex flex-col items-center justify-center">
                        <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2">Google ID</span>
                        <span class="text-sm font-bold text-charcoal font-mono">{{ $user->google_id ?? 'N/A' }}</span>
                    </div>

                    <div class="p-6 bg-jack-grey rounded-2xl flex flex-col items-center justify-center">
                        <span class="text-[10px] font-extrabold text-gray-400 uppercase tracking-widest mb-2">Member Since</span>
                        <span class="text-xl font-bold text-charcoal">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
            
            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('can_view_member_history'))
            <div class="mt-12 text-center">
                <a href="{{ route('admin.members.history', $user) }}" class="inline-flex items-center px-6 py-3 bg-charcoal text-white rounded-xl font-bold hover:bg-amber hover:text-charcoal transition shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    View Activity History
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
