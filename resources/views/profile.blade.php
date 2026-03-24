@extends($layout)

@section('title', 'My Profile – HMS Platform')

@section('content')
<div class="px-8 py-8 lg:px-10 lg:py-10 w-full relative h-full overflow-y-auto" x-data="profileData()">
    <div class="w-full relative z-10">
    
    <!-- Page Header -->
    <div class="mb-10">
        <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">
            My Profile
        </h1>
        <p class="text-sm font-medium text-theme-text-secondary">
            Manage your account information and preferences
        </p>
    </div>

    <!-- Notifications for Success/Error (handled by Alpine, but keeping basic session checks as fallback) -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-8 items-start">
        <!-- Left Column: Profile Card -->
        <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-10 text-center lg:sticky lg:top-6">
            <div class="relative inline-block mb-6">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-[120px] h-[120px] rounded-full object-cover border-4 border-theme-border shadow-[0_8px_16px_rgba(255,193,7,0.3)]">
                @else
                    <div class="w-[120px] h-[120px] bg-accent-gradient text-theme-text-primary rounded-full flex items-center justify-center text-[2.5rem] font-bold tracking-wide shadow-[0_8px_16px_rgba(255,193,7,0.3)]">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                @endif
                <div class="absolute bottom-2 right-2 w-5 h-5 bg-{{ $user->status === 'active' ? 'green' : 'gray' }}-500 border-[3px] border-theme-surface rounded-full"></div>
            </div>
            
            <h2 class="font-sans text-[1.75rem] font-bold text-theme-text-primary mb-2 tracking-tight">{{ $user->name }}</h2>
            <p class="text-[0.9375rem] text-theme-text-muted mb-6">{{ $user->email }}</p>
            
            <div class="inline-flex items-center gap-2 px-5 py-2 bg-theme-accent-bg text-theme-accent-text rounded-full text-sm font-semibold mb-8">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $user->role ?? 'Member' }}
            </div>
            
            <div class="border-t border-theme-border pt-6">
                <div class="flex justify-between items-center py-4 border-b border-theme-border">
                    <span class="text-[0.9375rem] text-theme-text-muted font-medium">Status</span>
                    <span class="text-[0.9375rem] font-bold text-green-600 uppercase">{{ $user->status }}</span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-[0.9375rem] text-theme-text-muted font-medium">Member Since</span>
                    <span class="text-[0.9375rem] font-bold text-theme-text-secondary">{{ $user->created_at->format('M Y') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Information Sections -->
        <div class="space-y-6">
            <!-- Personal Information -->
            <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
                <div class="flex items-center gap-3.5 mb-8 pb-4 border-b border-theme-border">
                    <svg class="w-6 h-6 text-theme-accent-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight">Personal Information</h3>
                </div>
                
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-7" @submit.prevent="saveProfile">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-[0.9375rem] font-semibold text-theme-text-secondary mb-2.5">Full Name</label>
                        <div class="flex gap-3">
                            <input type="text" 
                                   name="name"
                                   x-model="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="flex-1 px-4 py-3.5 border border-theme-border rounded-xl text-[0.9375rem] text-theme-text-primary bg-theme-surface focus:outline-none focus:border-amber focus:ring-4 focus:ring-amber/10 transition-all duration-200"
                                   required>
                            <button type="submit" 
                                    :disabled="saving"
                                    class="px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95 whitespace-nowrap min-w-[80px] flex items-center justify-center">
                                <span x-show="!saving">Save</span>
                                <span x-show="saving" x-cloak>...</span>
                            </button>
                        </div>
                        @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-[0.9375rem] font-semibold text-theme-text-secondary mb-2.5">Phone Number</label>
                        <div class="flex gap-3">
                            <input type="tel" 
                                   name="phone"
                                   x-model="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Enter your phone number"
                                   class="flex-1 px-4 py-3.5 border border-theme-border rounded-xl text-[0.9375rem] text-theme-text-primary bg-theme-surface focus:outline-none focus:border-amber focus:ring-4 focus:ring-amber/10 transition-all duration-200">
                            <button type="submit" 
                                    :disabled="saving"
                                    class="px-6 py-2.5 bg-accent-gradient text-white rounded-lg text-sm font-semibold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 disabled:bg-theme-text-muted/20 disabled:cursor-not-allowed disabled:shadow-none active:scale-95 whitespace-nowrap min-w-[80px] flex items-center justify-center">
                                <span x-show="!saving">Save</span>
                                <span x-show="saving" x-cloak>...</span>
                            </button>
                        </div>
                        @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-[0.9375rem] font-semibold text-theme-text-secondary mb-2.5">Email Address</label>
                        <input type="email" 
                               value="{{ $user->email }}"
                               disabled
                               class="w-full px-4 py-3.5 border border-theme-border rounded-xl text-[0.9375rem] text-theme-text-muted bg-theme-accent-subtle cursor-not-allowed">
                        <p class="mt-2 text-sm text-theme-text-muted italic">Email cannot be changed</p>
                    </div>
                </form>
            </div>
            
            <!-- Preferences (Members Only) -->
            @if(!$user->isAdmin() && !$user->isSuperAdmin())
            <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
                 <div class="flex items-center gap-3.5 mb-8 pb-4 border-b border-theme-border">
                    <svg class="w-6 h-6 text-theme-accent-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight">Preferences</h3>
                </div>
                
                <form method="POST" action="{{ route('profile.settings') }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex justify-between items-center py-5 border-b border-theme-border">
                        <div class="flex-1">
                            <div class="text-[0.9375rem] font-semibold text-theme-text-primary mb-1">Booking Status Updates</div>
                            <div class="text-sm text-theme-text-muted">Emails when your booking is approved or rejected</div>
                        </div>
                        <label class="relative inline-block w-12 h-[26px] cursor-pointer">
                            <input type="hidden" name="email_notifications" value="0">
                            <input type="checkbox" 
                                   name="email_notifications" 
                                   value="1"
                                   {{ $user->email_notifications ? 'checked' : '' }}
                                   @change="toggleSetting('email_notifications', $event)"
                                   :disabled="saving"
                                   class="opacity-0 w-0 h-0 peer">
                            <span class="absolute top-0 left-0 right-0 bottom-0 bg-gray-300 rounded-[34px] transition-all duration-300 peer-checked:bg-accent-gradient before:content-[''] before:absolute before:h-5 before:w-5 before:left-[3px] before:bottom-[3px] before:bg-white before:rounded-full before:transition-all before:duration-300 peer-checked:before:translate-x-[22px]"></span>
                        </label>
                    </div>
                    
                    <div class="flex justify-between items-center py-5">
                        <div class="flex-1">
                            <div class="text-[0.9375rem] font-semibold text-theme-text-primary mb-1">Book Return Reminders</div>
                            <div class="text-sm text-theme-text-muted">Reminders when your borrowed books are due</div>
                        </div>
                        <label class="relative inline-block w-12 h-[26px] cursor-pointer">
                            <input type="hidden" name="email_bk_reminders" value="0">
                            <input type="checkbox" 
                                   name="email_bk_reminders"
                                   value="1"
                                   {{ $user->email_bk_reminders ? 'checked' : '' }}
                                   @change="toggleSetting('email_bk_reminders', $event)"
                                   :disabled="saving"
                                   class="opacity-0 w-0 h-0 peer">
                            <span class="absolute top-0 left-0 right-0 bottom-0 bg-gray-300 rounded-[34px] transition-all duration-300 peer-checked:bg-accent-gradient before:content-[''] before:absolute before:h-5 before:w-5 before:left-[3px] before:bottom-[3px] before:bg-white before:rounded-full before:transition-all before:duration-300 peer-checked:before:translate-x-[22px]"></span>
                        </label>
                    </div>
                </form>
            </div>
            @endif

            <!-- Admin Preferences -->
            @if($user->isAdmin() || $user->isSuperAdmin())
            <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
                 <div class="flex items-center gap-3.5 mb-8 pb-4 border-b border-theme-border">
                    <svg class="w-6 h-6 text-theme-accent-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight">Preferences</h3>
                </div>
                
                <form method="POST" action="{{ route('profile.settings') }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    
                    <div class="flex justify-between items-center py-5">
                        <div class="flex-1">
                            <div class="text-[0.9375rem] font-semibold text-theme-text-primary mb-1">New Booking Request Emails</div>
                            <div class="text-sm text-theme-text-muted">Emails when a member submits a seat, table, or book borrow request</div>
                        </div>
                        <label class="relative inline-block w-12 h-[26px] cursor-pointer">
                            <input type="hidden" name="notify_on_booking_request" value="0">
                            <input type="checkbox" 
                                   name="notify_on_booking_request" 
                                   value="1"
                                   {{ $user->notify_on_booking_request ? 'checked' : '' }}
                                   @change="toggleSetting('notify_on_booking_request', $event)"
                                   :disabled="saving"
                                   class="opacity-0 w-0 h-0 peer">
                            <span class="absolute top-0 left-0 right-0 bottom-0 bg-gray-300 rounded-[34px] transition-all duration-300 peer-checked:bg-accent-gradient before:content-[''] before:absolute before:h-5 before:w-5 before:left-[3px] before:bottom-[3px] before:bg-white before:rounded-full before:transition-all before:duration-300 peer-checked:before:translate-x-[22px]"></span>
                        </label>
                    </div>
                </form>
            </div>
            @endif

            <!-- Booking Statistics (Members Only) -->
            @if(!$user->isAdmin() && !$user->isSuperAdmin())
            <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
                <div class="mb-8">
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight mb-2">Booking Statistics</h3>
                    <p class="text-sm text-theme-text-muted">Overview of your activity</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Booking Type Chart -->
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-theme-text-muted mb-4 text-center">By Type</p>
                        <div id="typeChart" class="flex justify-center min-h-[250px] items-center"></div>
                    </div>

                    <!-- Approval Status Chart -->
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-theme-text-muted mb-4 text-center">By Status</p>
                        <div id="statusChart" class="flex justify-center min-h-[250px] items-center"></div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Permissions (Admin/Super Admin only) -->
            @if($user->isAdmin())
            <div class="bg-theme-surface border border-theme-border rounded-[1.25rem] p-8">
                <div class="flex items-center gap-3.5 mb-8 pb-4 border-b border-theme-border">
                    <svg class="w-6 h-6 text-theme-accent-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <h3 class="font-sans text-2xl font-bold text-theme-text-primary tracking-tight">Your Permissions</h3>
                </div>

                @if($user->isSuperAdmin())
                    <div class="bg-gradient-to-r from-theme-accent-bg to-theme-accent-subtle rounded-2xl p-6 border border-theme-border">
                        <div class="flex flex-col items-center text-center">
                            <div class="w-12 h-12 bg-accent-gradient rounded-full flex items-center justify-center text-white mb-4 shadow-lg shadow-amber/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <h4 class="font-bold text-theme-text-primary text-lg mb-2">Full System Access</h4>
                            <p class="text-sm text-theme-text-muted">As a Super Admin, you have unrestricted access to all features, settings, and member data.</p>
                        </div>
                    </div>
                @else
                    <div class="grid gap-4">
                        @php
                            $permissionLabels = [
                                'can_view_member_history' => ['label' => 'View Member History', 'desc' => 'Access booking history of all members'],
                                'can_manage_members' => ['label' => 'Manage Members', 'desc' => 'Add, remove, and manage platform members'],
                            ];
                            $userPermissions = $user->permissions ?? [];
                        @endphp

                        @if(empty($userPermissions))
                            <div class="bg-theme-bg rounded-2xl p-6 text-center border dashed border-theme-border">
                                <p class="text-theme-text-muted font-medium">No additional permissions granted</p>
                            </div>
                        @else
                            @foreach($userPermissions as $permission)
                                @if(isset($permissionLabels[$permission]))
                                    <div class="flex items-start gap-4 p-5 bg-theme-accent-subtle rounded-2xl border border-theme-border">
                                        <div class="w-8 h-8 rounded-full bg-theme-accent-bg flex items-center justify-center text-theme-accent-text shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-theme-text-primary">{{ $permissionLabels[$permission]['label'] }}</p>
                                            <p class="text-xs text-theme-text-muted mt-1">{{ $permissionLabels[$permission]['desc'] }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                @endif
            </div>
            @endif

        </div>
    </div>
    </div>
</div>

@push('scripts')
    @if(!$user->isAdmin() && !$user->isSuperAdmin())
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
                    fontFamily: 'inherit',
                    height: 250,
                    sparkline: { enabled: false }
                },
                dataLabels: { enabled: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                name: { show: true, fontSize: '10px', fontFamily: 'inherit', fontWeight: 600, color: '#8B7355', offsetY: -10 },
                                value: { show: true, fontSize: '24px', fontFamily: 'inherit', fontWeight: 700, color: '#1a1a1a', offsetY: 16 },
                                total: { show: true, showAlways: true, label: 'Total', fontSize: '10px', fontFamily: 'inherit', fontWeight: 600, color: '#8B7355' }
                            }
                        }
                    }
                },
                stroke: { show: false },
                legend: { position: 'bottom', fontFamily: 'inherit', fontSize: '12px', markers: { radius: 12 } },
                tooltip: { 
                    theme: 'light',
                    style: { fontSize: '12px', fontFamily: 'inherit' }
                }
            };

            // Render Type Chart
            if (Object.keys(typeData).length > 0) {
                new ApexCharts(document.querySelector("#typeChart"), {
                    ...commonOptions,
                    series: Object.values(typeData),
                    labels: Object.keys(typeData),
                    colors: ['#FFC107', '#D97706', '#5C4A1F', '#1a1a1a'], // Palette derived from theme
                }).render();
            } else {
                let typeChartEl = document.querySelector("#typeChart");
                if (typeChartEl) typeChartEl.innerHTML = '<div class="flex flex-col items-center justify-center h-full w-full text-center text-theme-text-muted opacity-50"><svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg><span class="text-xs uppercase tracking-wider font-bold">No Data Available</span></div>';
            }

            // Render Status Chart
            if (Object.keys(approvalData).length > 0) {
                new ApexCharts(document.querySelector("#statusChart"), {
                    ...commonOptions,
                    series: Object.values(approvalData),
                    labels: Object.keys(approvalData),
                    colors: ['#22C55E', '#DC143C'], // Green, Crimson
                }).render();
            } else {
                let statusChartEl = document.querySelector("#statusChart");
                if (statusChartEl) statusChartEl.innerHTML = '<div class="flex flex-col items-center justify-center h-full w-full text-center text-theme-text-muted opacity-50"><svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.618 5.984A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg><span class="text-xs uppercase tracking-wider font-bold">No Data Available</span></div>';
            }
        });
    </script>
    @endif

    <script>
        // Profile page Alpine.js component
        function profileData() {
            return {
                name: '{{ $user->name }}',
                phone: '{{ $user->phone ?? '' }}',
                saving: false,
                toggleSetting(fieldName, e) {
                    if (this.saving) return;
                    this.saving = true;
                    
                    let formData = new FormData(e.target.form);
                    
                    fetch('{{ route('profile.settings') }}', {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            let message = data.message || 'Failed to update settings';
                            if (data.errors) {
                                message = Object.values(data.errors).flat().join(' ');
                            }
                            throw new Error(message);
                        }
                        return data;
                    })
                    .then(data => {
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: data.message, type: 'success' } 
                        }));
                    })
                    .catch(error => {
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: error.message || 'Failed to update settings', type: 'error' } 
                        }));
                        e.target.checked = !e.target.checked;
                    })
                    .finally(() => {
                        this.saving = false;
                    });
                },
                saveProfile(e) {
                    if (this.saving) return;
                    this.saving = true;
                    
                    let form = e.target;
                    let formData = new FormData(form);
                    
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();
                        if (!response.ok) {
                            let message = data.message || 'Failed to update profile';
                            if (data.errors) {
                                message = Object.values(data.errors).flat().join(' ');
                            }
                            throw new Error(message);
                        }
                        return data;
                    })
                    .then(data => {
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: data.message, type: 'success' } 
                        }));
                    })
                    .catch(error => {
                        console.error(error);
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: error.message || 'Failed to update profile', type: 'error' } 
                        }));
                    })
                    .finally(() => {
                        this.saving = false;
                    });
                }
            }
        }
    </script>
@endpush
@endsection
