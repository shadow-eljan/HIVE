@extends('layouts.admin')

@section('title', 'Member Profile - HMS Platform')

@section('content')
<div class="px-6 py-6 lg:px-10 lg:py-10 max-w-5xl mx-auto w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.05;"></div>

    <div class="relative z-10">
        <!-- Page Header -->
        <div class="mb-10 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="{{ route('admin.members') }}" class="w-11 h-11 bg-theme-surface border border-theme-border rounded-xl shadow-sm flex items-center justify-center text-theme-text-primary hover:bg-theme-accent-bg hover:text-theme-accent-text transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div>
                    <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-1" style="letter-spacing: -0.03em; line-height: 1.1">Member Profile</h1>
                    <p class="text-sm text-theme-text-muted">Viewing details for <span class="text-theme-text-primary font-bold">{{ $user->name }}</span></p>
                </div>
            </div>
            
            @if(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('can_view_member_history'))
                <a href="{{ route('admin.members.history', $user) }}" class="inline-flex items-center px-6 py-2.5 bg-theme-surface border border-theme-border text-theme-text-primary rounded-xl font-bold text-sm hover:bg-theme-accent-bg hover:text-theme-accent-text transition-all shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Activity History
                </a>
            @endif
        </div>

        <!-- Profile Card -->
        <div class="bg-theme-surface rounded-[2.5rem] p-1 shadow-sm border border-theme-border overflow-hidden mb-8">
            <div class="bg-gradient-to-br from-charcoal via-charcoal/90 to-black h-40 w-full relative">
                <div class="absolute inset-0 opacity-10" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); background-size: 200px;"></div>
            </div>
            
            <div class="px-12 pb-12 -mt-20 relative z-10 flex flex-col items-center">
                <div class="mb-6 relative">
                    <div class="p-1 bg-white rounded-full shadow-2xl">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=D97706&color=fff' }}" 
                             alt="{{ $user->name }}" 
                             class="w-44 h-44 rounded-full border-4 border-theme-surface object-cover">
                    </div>
                    
                    <div class="absolute bottom-4 right-4 translate-x-1/4 translate-y-1/4">
                        <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] border-2 border-theme-surface shadow-xl
                            {{ $user->isAdmin() ? 'bg-amber text-charcoal' : 'bg-charcoal text-white' }}">
                            {{ str_replace('_', ' ', $user->role) }}
                        </span>
                    </div>
                </div>

                <h2 class="font-display text-4xl font-bold text-theme-text-primary tracking-tight mb-2">{{ $user->name }}</h2>
                <div class="text-theme-text-muted font-medium text-lg mb-12">{{ $user->email }}</div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
                    <div class="p-6 bg-theme-accent-subtle rounded-3xl border border-theme-border/50 flex flex-col items-center text-center">
                        <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-3">Phone Number</span>
                        <span class="text-base font-bold text-theme-text-primary">{{ $user->phone ?? 'Not Registered' }}</span>
                    </div>
                    
                    <div class="p-6 bg-theme-accent-subtle rounded-3xl border border-theme-border/50 flex flex-col items-center text-center">
                        <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-3">Account Status</span>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $user->status !== 'inactive' ? 'bg-green-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]' }}"></span>
                            <span class="text-base font-bold text-theme-text-primary capitalize">{{ $user->status ?? 'Active' }}</span>
                        </div>
                    </div>

                    <div class="p-6 bg-theme-accent-subtle rounded-3xl border border-theme-border/50 flex flex-col items-center text-center">
                        <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-3">Community ID</span>
                        <span class="text-sm font-bold text-theme-text-primary font-mono tracking-tighter">{{ $user->google_id ? substr($user->google_id, 0, 12).'...' : 'Local Account' }}</span>
                    </div>

                    <div class="p-6 bg-theme-accent-subtle rounded-3xl border border-theme-border/50 flex flex-col items-center text-center">
                        <span class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-3">Member Since</span>
                        <span class="text-base font-bold text-theme-text-primary">{{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Statistics -->
        <div class="bg-theme-surface rounded-[2.5rem] border border-theme-border p-10 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <svg class="w-32 h-32 text-theme-accent-text" fill="currentColor" viewBox="0 0 24 24"><path d="M13 13v8h8v-8h-8zM3 21h8v-8H3v8zM3 3v8h8V3H3zm13.66 2L13 11h7.32L17 5z"></path></svg>
            </div>
            
            <div class="relative z-10">
                <div class="mb-10 text-center">
                    <h3 class="font-display text-2xl font-bold text-theme-text-primary tracking-tight">Booking Analytics</h3>
                    <p class="text-xs font-bold text-theme-text-muted uppercase tracking-[0.2em] mt-2">Member Utilization Records</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Booking Type -->
                    <div class="flex flex-col items-center">
                        <h4 class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-8 text-center ring-1 ring-theme-border px-4 py-2 rounded-full bg-theme-accent-subtle">Asset Distribution</h4>
                        <div id="typeChart" class="w-full max-w-[280px]"></div>
                    </div>

                    <!-- Approval Status -->
                    <div class="flex flex-col items-center">
                        <h4 class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest mb-8 text-center ring-1 ring-theme-border px-4 py-2 rounded-full bg-theme-accent-subtle">Outcome Summary</h4>
                        <div id="statusChart" class="w-full max-w-[280px]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Data from Controller
        const typeData = @json($typeStats);
        const approvalData = @json($approvalStats);

        // Common Chart Options
        const commonOptions = {
            chart: {
                type: 'donut',
                fontFamily: 'DM Sans, sans-serif',
                height: 300,
                sparkline: { enabled: false },
                background: 'transparent'
            },
            stroke: { 
                show: true, 
                width: 2, 
                colors: ['#fff'] 
            },
            dataLabels: { enabled: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '82%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '10px', fontFamily: 'DM Sans', fontWeight: 900, color: '#8B7355', offsetY: -10 },
                            value: { show: true, fontSize: '28px', fontFamily: 'DM Sans', fontWeight: 900, color: '#1a1a1a', offsetY: 16 },
                            total: { 
                                show: true, 
                                showAlways: true, 
                                label: 'TOTAL', 
                                fontSize: '10px', 
                                fontFamily: 'DM Sans', 
                                fontWeight: 900, 
                                color: '#8B7355' 
                            }
                        }
                    }
                }
            },
            legend: { 
                position: 'bottom', 
                fontFamily: 'DM Sans', 
                fontSize: '11px', 
                fontWeight: 700,
                labels: { colors: '#5C4A1F' },
                markers: { radius: 6, width: 8, height: 8 }
            }
        };

        // Render Type Chart
        if (Object.keys(typeData).length > 0) {
            new ApexCharts(document.querySelector("#typeChart"), {
                ...commonOptions,
                series: Object.values(typeData),
                labels: Object.keys(typeData),
                colors: ['#FFC107', '#1a1a1a', '#DC143C'], // Amber, Charcoal, Crimson
            }).render();
        } else {
            document.querySelector("#typeChart").innerHTML = `
                <div class="h-[250px] flex items-center justify-center p-8 text-center bg-theme-accent-subtle rounded-3xl border border-dashed border-theme-border">
                    <p class="text-xs font-bold text-theme-text-muted uppercase tracking-widest">No activity found</p>
                </div>`;
        }

        // Render Status Chart
        if (Object.keys(approvalData).length > 0) {
            new ApexCharts(document.querySelector("#statusChart"), {
                ...commonOptions,
                series: Object.values(approvalData),
                labels: Object.keys(approvalData),
                colors: ['#10B981', '#DC143C'], // Green, Crimson
            }).render();
        } else {
            document.querySelector("#statusChart").innerHTML = `
                <div class="h-[250px] flex items-center justify-center p-8 text-center bg-theme-accent-subtle rounded-3xl border border-dashed border-theme-border">
                    <p class="text-xs font-bold text-theme-text-muted uppercase tracking-widest">Awaiting interaction</p>
                </div>`;
        }
    });
</script>
@endpush
