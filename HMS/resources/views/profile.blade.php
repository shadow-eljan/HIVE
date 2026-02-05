@extends($layout)

@section('title', 'My Profile - HMS Platform')

@section('content')
<div class="p-8" x-data="profileData()">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">My Profile</h1>
            <p class="text-gray-500 font-medium italic">Manage your account information and preferences</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <!-- Avatar -->
                    <div class="flex justify-center mb-6">
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}" 
                                 alt="{{ $user->name }}" 
                                 class="w-32 h-32 rounded-full border-4 border-jack-grey shadow-lg">
                            <div class="absolute bottom-0 right-0 w-8 h-8 bg-{{ $user->status === 'active' ? 'green' : 'gray' }}-500 rounded-full border-4 border-white"></div>
                        </div>
                    </div>

                    <!-- Name -->
                    <h2 class="text-2xl font-black text-center text-charcoal mb-2">{{ $user->name }}</h2>
                    <p class="text-center text-gray-500 text-sm mb-4">{{ $user->email }}</p>

                    <!-- Role Badge -->
                    <div class="flex justify-center mb-6">
                        @if($user->isSuperAdmin())
                            <span class="px-4 py-2 bg-gradient-to-r from-amber to-crimson text-white text-xs font-black uppercase tracking-widest rounded-full shadow-lg flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.921-.755 1.688-1.54 1.118l-3.976-2.888a1 1 0 00-1.175 0l-3.976 2.888c-.784.57-1.838-.197-1.539-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                Super Admin
                            </span>
                        @elseif($user->isAdmin())
                            <span class="px-4 py-2 bg-crimson text-white text-xs font-black uppercase tracking-widest rounded-full shadow-lg flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Admin
                            </span>
                        @else
                            <span class="px-4 py-2 bg-charcoal text-white text-xs font-black uppercase tracking-widest rounded-full shadow-lg flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Member
                            </span>
                        @endif
                    </div>

                    <!-- Account Info -->
                    <div class="space-y-3 pt-6 border-t border-gray-100">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500 font-medium">Status</span>
                            <span class="font-black text-{{ $user->status === 'active' ? 'green' : 'gray' }}-600 uppercase">
                                {{ $user->status }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-500 font-medium">Member Since</span>
                            <span class="font-bold text-charcoal">{{ $user->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Settings -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-black text-charcoal mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Personal Information
                    </h3>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6" @submit.prevent="saveProfile">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div>
                            <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Full Name</label>
                            <div class="flex gap-3">
                                <input type="text" 
                                       name="name" 
                                       x-model="name"
                                       value="{{ $user->name }}"
                                       class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson focus:ring-0 font-medium transition"
                                       required>
                                <button type="submit" 
                                        :disabled="saving"
                                        class="px-6 py-3 bg-crimson text-white rounded-xl font-black uppercase tracking-wider hover:bg-crimson/90 transition shadow-sm disabled:opacity-50 min-w-[100px]">
                                    <span x-show="!saving">Save</span>
                                    <span x-show="saving" x-cloak>Saving...</span>
                                </button>
                            </div>
                        </div>

                        <!-- Phone Field -->
                        <div>
                            <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Phone Number</label>
                            <div class="flex gap-3">
                                <input type="tel" 
                                       name="phone" 
                                       x-model="phone"
                                       value="{{ $user->phone }}"
                                       placeholder="Enter your phone number"
                                       class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-crimson focus:ring-0 font-medium transition">
                                <button type="submit" 
                                        :disabled="saving"
                                        class="px-6 py-3 bg-crimson text-white rounded-xl font-black uppercase tracking-wider hover:bg-crimson/90 transition shadow-sm disabled:opacity-50 min-w-[100px]">
                                    <span x-show="!saving">Save</span>
                                    <span x-show="saving" x-cloak>Saving...</span>
                                </button>
                            </div>
                        </div>

                        <!-- Email (Read-only) -->
                        <div>
                            <label class="block text-sm font-black text-gray-700 mb-2 uppercase tracking-wider">Email Address</label>
                            <input type="email" 
                                   value="{{ $user->email }}"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 font-medium cursor-not-allowed"
                                   disabled>
                            <p class="text-xs text-gray-500 mt-2 italic">Email cannot be changed</p>
                        </div>
                    </form>
                </div>

                <!-- Permissions (Admin/Super Admin only) -->
                @if($user->isAdmin())
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-black text-charcoal mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Your Permissions
                    </h3>

                    @if($user->isSuperAdmin())
                        <div class="bg-gradient-to-r from-amber/10 to-crimson/10 rounded-2xl p-6 border-2 border-amber/20">
                            <p class="text-center font-black text-charcoal text-lg mb-2 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-3 text-amber" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                Full System Access
                            </p>
                            <p class="text-center text-gray-600 text-sm">As a Super Admin, you have unrestricted access to all features and settings.</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @php
                                $permissionLabels = [
                                    'can_view_member_history' => ['label' => 'View Member History', 'icon' => '<svg class="w-5 h-5 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>', 'desc' => 'Access booking history of all members'],
                                    'can_manage_members' => ['label' => 'Manage Members', 'icon' => '<svg class="w-5 h-5 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>', 'desc' => 'Add, remove, and manage platform members'],
                                ];
                                $userPermissions = $user->permissions ?? [];
                            @endphp

                            @if(empty($userPermissions))
                                <div class="bg-gray-50 rounded-2xl p-6 text-center">
                                    <p class="text-gray-500 font-medium">No additional permissions granted</p>
                                    <p class="text-gray-400 text-sm mt-2">Contact a Super Admin to request permissions</p>
                                </div>
                            @else
                                @foreach($userPermissions as $permission)
                                    @if(isset($permissionLabels[$permission]))
                                        <div class="flex items-start gap-4 p-4 bg-green-50 rounded-2xl border-2 border-green-200">
                                            <span class="mt-1">{!! $permissionLabels[$permission]['icon'] !!}</span>
                                            <div class="flex-1">
                                                <p class="font-black text-charcoal">{{ $permissionLabels[$permission]['label'] }}</p>
                                                <p class="text-sm text-gray-600">{{ $permissionLabels[$permission]['desc'] }}</p>
                                            </div>
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    @endif
                </div>
                @endif

                <!-- Booking Statistics (Members Only) -->
                @if(!$user->isAdmin() && !$user->isSuperAdmin())
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-black text-charcoal mb-6">Booking Statistics</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Booking Type Chart -->
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 text-center">By Type</p>
                            <div id="typeChart" class="flex justify-center"></div>
                        </div>

                        <!-- Approval Status Chart -->
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 text-center">By Status</p>
                            <div id="statusChart" class="flex justify-center"></div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Notification Settings -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-black text-charcoal mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-3 text-crimson" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Preferences
                    </h3>

                    <form method="POST" action="{{ route('profile.settings') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Booking Status Updates -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                            <div class="flex-1">
                                <p class="font-black text-charcoal">Booking Status Updates</p>
                                <p class="text-sm text-gray-600">Emails when your booking is approved or rejected</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="email_notifications" value="0">
                                <input type="checkbox" 
                                       name="email_notifications" 
                                       value="1"
                                       {{ $user->email_notifications ? 'checked' : '' }}
                                       @change="toggleSetting('email_notifications', $event)"
                                       :disabled="saving"
                                       class="sr-only peer">
                                <div class="w-14 h-8 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-crimson/20 rounded-full peer peer-checked:after:translate-x-6 peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-crimson"></div>
                            </label>
                        </div>

                        <!-- Book Return Reminders -->
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                            <div class="flex-1">
                                <p class="font-black text-charcoal">Book Return Reminders</p>
                                <p class="text-sm text-gray-600">Reminders when your borrowed books are due</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="email_bk_reminders" value="0">
                                <input type="checkbox" 
                                       name="email_bk_reminders" 
                                       value="1"
                                       {{ $user->email_bk_reminders ? 'checked' : '' }}
                                       @change="toggleSetting('email_bk_reminders', $event)"
                                       :disabled="saving"
                                       class="sr-only peer">
                                <div class="w-14 h-8 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-crimson/20 rounded-full peer peer-checked:after:translate-x-6 peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-crimson"></div>
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if(!$user->isAdmin() && !$user->isSuperAdmin())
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
                fontFamily: 'inherit',
                height: 250,
                sparkline: { enabled: false }
            },
            dataLabels: { enabled: false },
            plotOptions: {
                pie: {
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            name: { show: true, fontSize: '10px', fontFamily: 'inherit', fontWeight: 900, color: '#9ca3af', offsetY: -10 },
                            value: { show: true, fontSize: '24px', fontFamily: 'inherit', fontWeight: 900, color: '#111827', offsetY: 16 },
                            total: { show: true, showAlways: true, label: 'Total', fontSize: '10px', fontFamily: 'inherit', fontWeight: 900, color: '#9ca3af' }
                        }
                    }
                }
            },
            stroke: { show: false },
            legend: { position: 'bottom', fontFamily: 'inherit', fontSize: '12px' }
        };

        // Render Type Chart
        if (Object.keys(typeData).length > 0) {
            new ApexCharts(document.querySelector("#typeChart"), {
                ...commonOptions,
                series: Object.values(typeData),
                labels: Object.keys(typeData),
                colors: ['#FFC107', '#374151', '#9CA3AF'], // Amber, Charcoal, Gray
            }).render();
        } else {
            document.querySelector("#typeChart").innerHTML = '<p class="text-xs text-center text-gray-400 italic">No bookings found</p>';
        }

        // Render Status Chart
        if (Object.keys(approvalData).length > 0) {
            new ApexCharts(document.querySelector("#statusChart"), {
                ...commonOptions,
                series: Object.values(approvalData),
                labels: Object.keys(approvalData),
                colors: ['#10B981', '#EF4444'], // Green, Red
            }).render();
        } else {
            document.querySelector("#statusChart").innerHTML = '<p class="text-xs text-center text-gray-400 italic">No data available</p>';
        }
    });

    // Profile page Alpine.js component
    function profileData() {
        return {
            editingName: false, 
            editingPhone: false,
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
                .then(response => response.json())
                .then(data => {
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: data.message, type: 'success' } 
                    }));
                })
                .catch(error => {
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: 'Failed to update settings', type: 'error' } 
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
                .then(response => response.json())
                .then(data => {
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: data.message, type: 'success' } 
                    }));
                    this.editingName = false;
                    this.editingPhone = false;
                })
                .catch(error => {
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: 'Failed to update profile', type: 'error' } 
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
@endif
