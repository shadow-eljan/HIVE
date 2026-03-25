@extends('layouts.admin')

@section('title', 'Books Returned - HMS Platform')

@section('content')
    <div class="flex flex-col h-full bg-theme-bg overflow-hidden relative">
        <!-- Background Overlay -->
        <div class="fixed inset-0 pointer-events-none z-0" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                        background-repeat: repeat; 
                        background-size: 750px; 
                        opacity: 0.085;"></div>

        <div
            class="flex-1 overflow-y-auto px-8 py-8 lg:px-10 lg:py-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
            <div class="w-full">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
                    <div>
                        <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Active
                            Returns</h1>
                        <p class="text-sm text-theme-text-muted">Scan the physical book barcode to confirm return and manage
                            late fines.</p>
                    </div>
                </div>

                <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden mb-10">
                    <div class="hidden xl:block overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-theme-bg/50 border-b border-theme-border">
                                <tr>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Member Details</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Book Title</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Due Date</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Calculated Fine</th>
                                    <th
                                        class="px-8 py-5 text-right text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @forelse($bookings as $booking)
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group"
                                        x-data="{ removed: false }" x-show="!removed"
                                        x-transition:leave="transition ease-in duration-300"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-95"
                                        x-on:booking-processed.window="if($event.detail.id == {{ $booking->id }}) removed = true">
                                        <td class="px-8 py-6">
                                            <div class="font-semibold text-theme-text-secondary text-sm leading-tight transition-colors group-hover:text-amber">
                                                {{ $booking->user->name }}
                                            </div>
                                            <div
                                                class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider mt-1 whitespace-nowrap">
                                                UID: {{ $booking->user->id }}</div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm font-semibold text-theme-text-secondary transition-colors group-hover:text-amber leading-tight">
                                                {{ $booking->bookable->title ?? 'DELETED BOOK' }}
                                            </div>
                                            <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">
                                                by {{ $booking->bookable->author ?? 'Unknown Author' }}
                                            </div>
                                            @if($booking->bookable?->isbn)
                                                <div class="text-[10px] font-medium text-theme-text-muted/60 mt-0.5 whitespace-nowrap">ISBN:
                                                    {{ $booking->bookable->isbn }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6">
                                            @if($booking->start_time && $booking->end_time)
                                                <div class="text-xs font-semibold text-theme-text-secondary">
                                                    {{ $booking->start_time->format('M d') }} -
                                                    {{ $booking->end_time->format('M d, Y') }}
                                                </div>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span
                                                        class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-widest whitespace-nowrap">
                                                        {{ (int) $booking->start_time->diffInDays($booking->end_time) }} DAYS
                                                    </span>
                                                    @if($booking->extension_status === 'approved')
                                                        <span
                                                            class="px-2 py-0.5 bg-amber/10 text-amber text-[8px] font-semibold rounded-md border border-amber/20 uppercase tracking-wider">EXTENDED</span>
                                                    @endif
                                                    @if($booking->end_time->isPast())
                                                        <span
                                                            class="px-2 py-0.5 bg-crimson/10 text-crimson text-[8px] font-semibold rounded-md border border-crimson/20 uppercase tracking-wider">OVERDUE</span>
                                                    @endif
                                                </div>
                                            @else
                                                <span
                                                    class="text-theme-text-muted/40 italic font-bold text-[10px] uppercase tracking-widest">Schedule
                                                    Not Set</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6">
                                            @php $fine = $booking->calculateFine(); @endphp
                                            @if($fine > 0)
                                                <span
                                                    class="inline-flex items-center px-3 py-1 bg-crimson/10 text-crimson border border-crimson/20 text-[10px] font-semibold uppercase rounded-full tracking-wider">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-crimson mr-2 animate-pulse"></span>
                                                    NPR {{ $fine }} FINE
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3 py-1 bg-green-500/10 text-green-600 border border-green-200 text-[10px] font-semibold uppercase rounded-full tracking-wider">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span>
                                                    CLEAR
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <div
                                                class="flex justify-end gap-3 transition-all duration-300">
                                                @if($booking->extension_requested && $booking->extension_status === 'pending')
                                                    <button type="button" @click="window.submitAjax({
                                                                                url: '{{ route('admin.extension.approve', $booking) }}',
                                                                                confirmTitle: 'Approve Extension?',
                                                                                confirmText: 'Are you sure you want to grant this member an extension for their return?',
                                                                                onSuccess: (res) => { removed = true; }
                                                                            })" title="Approve Extension"
                                                        class="p-2.5 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-charcoal hover:shadow-lg hover:shadow-amber/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </button>
                                                    <button type="button" @click="window.submitAjax({
                                                                                url: '{{ route('admin.extension.reject', $booking) }}',
                                                                                confirmTitle: 'Reject Extension?',
                                                                                confirmText: 'Are you sure you want to deny this extension request?',
                                                                                confirmType: 'danger',
                                                                                onSuccess: () => removed = true
                                                                            })" title="Reject Extension"
                                                        class="p-2.5 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl hover:bg-crimson hover:text-white hover:shadow-lg hover:shadow-crimson/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn">
                                                        <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                @endif

                                                {{-- Scan-to-return button --}}
                                                <button type="button" onclick="openReturnModal({
                                                                    bookingId: {{ $booking->id }},
                                                                    userName: '{{ addslashes($booking->user->name) }}',
                                                                    bookTitle: '{{ addslashes($booking->bookable?->title ?? 'Unknown') }}',
                                                                    expectedIsbn: '{{ $booking->bookable?->isbn ?? '' }}',
                                                                    fine: {{ $booking->calculateFine() }},
                                                                    returnUrl: '{{ route('admin.bookings.return', $booking) }}'
                                                                })"
                                                    class="px-5 py-2.5 bg-accent-gradient text-white rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-300 active:scale-95 inline-flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                                        </path>
                                                    </svg>
                                                    Scan & Return
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-20 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div
                                                    class="w-20 h-20 bg-theme-accent-subtle border border-theme-border rounded-3xl flex items-center justify-center text-theme-text-muted/30 mb-6 font-sans text-4xl font-bold italic">
                                                    H
                                                </div>
                                                <h4 class="text-2xl font-bold text-theme-text-primary tracking-tight mb-2">No
                                                    active holdings</h4>
                                                <p class="text-[0.9375rem] text-theme-text-muted">All borrowed assets have been
                                                    successfully returned.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Show card list on mobile, hide on xl --}}
                <div class="xl:hidden space-y-3 mb-10">
                    @forelse($bookings as $booking)
                        <div class="bg-theme-surface border border-theme-border rounded-2xl p-5 space-y-4"
                             x-data="{ removed: false }" x-show="!removed"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             x-on:booking-processed.window="if($event.detail.id == {{ $booking->id }}) removed = true">
                            
                            {{-- Member --}}
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-semibold text-theme-text-secondary text-sm">{{ $booking->user->name }}</div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase tracking-wider mt-0.5">UID: {{ $booking->user->id }}</div>
                                </div>
                            </div>

                            {{-- Book Title --}}
                            <div class="flex items-start gap-2">
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-theme-text-secondary leading-tight">{{ $booking->bookable->title ?? 'DELETED BOOK' }}</div>
                                    <div class="text-[10px] font-semibold text-theme-text-muted uppercase mt-1 tracking-wider">by {{ $booking->bookable->author ?? 'Unknown Author' }}</div>
                                </div>
                            </div>

                            {{-- Due Date & Fine Badge --}}
                            <div class="flex items-center justify-between gap-2 border-t border-theme-border/50 pt-3">
                                <div class="text-xs font-semibold text-theme-text-secondary">
                                    @if($booking->start_time && $booking->end_time)
                                        Due: {{ $booking->end_time->format('M d, Y') }}
                                        @if($booking->end_time->isPast())
                                            <span class="text-crimson ml-1">(OVERDUE)</span>
                                        @endif
                                    @else
                                        Not Set
                                    @endif
                                </div>
                                <div>
                                    @php $fine = $booking->calculateFine(); @endphp
                                    @if($fine > 0)
                                        <span class="inline-flex items-center px-3 py-1 bg-crimson/10 text-crimson border border-crimson/20 text-[10px] font-semibold uppercase rounded-full tracking-wider">
                                            NPR {{ $fine }} FINE
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 bg-green-500/10 text-green-600 border border-green-200 text-[10px] font-semibold uppercase rounded-full tracking-wider">
                                            CLEAR
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-2 pt-2">
                                @if($booking->extension_requested && $booking->extension_status === 'pending')
                                <button type="button" @click="window.submitAjax({ 
                                    url: '{{ route('admin.extension.approve', $booking) }}', 
                                    confirmTitle: 'Approve Extension?',
                                    confirmText: 'Are you sure you want to approve this extension?',
                                    onSuccess: (res) => { removed = true; } 
                                })"
                                        class="flex-1 py-3 bg-amber/10 text-amber border border-amber/20 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-amber hover:text-charcoal transition-all duration-300 active:scale-95 flex items-center justify-center">
                                    Approve Ext.
                                </button>
                                <button type="button" @click="window.submitAjax({ 
                                    url: '{{ route('admin.extension.reject', $booking) }}', 
                                    confirmTitle: 'Reject Extension?',
                                    confirmText: 'Are you sure you want to deny this extension?',
                                    confirmType: 'danger',
                                    onSuccess: () => removed = true 
                                })"
                                        class="flex-1 py-3 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl text-[10px] font-bold uppercase tracking-widest hover:bg-crimson hover:text-white transition-all duration-300 active:scale-95 flex items-center justify-center">
                                    Reject Ext.
                                </button>
                                @endif
                                
                                <button type="button" onclick="openReturnModal({
                                            bookingId: {{ $booking->id }},
                                            userName: '{{ addslashes($booking->user->name) }}',
                                            bookTitle: '{{ addslashes($booking->bookable?->title ?? 'Unknown') }}',
                                            expectedIsbn: '{{ $booking->bookable?->isbn ?? '' }}',
                                            fine: {{ $booking->calculateFine() }},
                                            returnUrl: '{{ route('admin.bookings.return', $booking) }}'
                                        })"
                                    class="flex-1 py-3 bg-accent-gradient text-white rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover transition-all duration-300 flex items-center justify-center gap-2 active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    Scan & Return
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="bg-theme-surface border border-theme-border rounded-2xl p-8 text-center flex flex-col items-center">
                            <h4 class="text-xl font-bold text-theme-text-primary mb-2">No active holdings</h4>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $bookings->links('vendor.pagination.tailwind-custom') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    {{-- BARCODE SCAN MODAL – Return --}}
    <div id="returnModal" class="fixed inset-0 z-9999 hidden items-center justify-center p-4" role="dialog" aria-modal="true"
        aria-labelledby="returnModalTitle">
        <div class="absolute inset-0 bg-charcoal/40 backdrop-blur-md" onclick="closeReturnModal()"></div>

        <div
            class="relative bg-theme-surface rounded-3xl shadow-2xl border border-theme-border w-full max-w-lg p-8 animate-scale-in">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 id="returnModalTitle" class="text-2xl font-bold text-theme-text-primary tracking-tight">Scan to
                        Return</h2>
                    <p class="text-sm text-theme-text-muted mt-1">Scan the physical book's barcode to confirm return</p>
                </div>
                <button onclick="closeReturnModal()"
                    class="w-9 h-9 flex items-center justify-center rounded-xl hover:bg-theme-bg text-theme-text-muted transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            {{-- Booking Info Card --}}
            <div class="bg-theme-bg rounded-2xl p-5 mb-6 border border-theme-border">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-amber/10 border border-amber/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-amber" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div id="rm-book-title" class="font-bold text-theme-text-primary text-sm truncate">�</div>
                        <div class="text-[11px] font-semibold text-theme-text-muted mt-0.5">Member: <span
                                id="rm-user-name">�</span></div>
                        <div class="text-[11px] font-mono text-theme-text-muted mt-0.5">Expected ISBN: <span
                                id="rm-expected-isbn" class="font-bold text-theme-text-primary">�</span></div>
                        <div id="rm-fine-badge" class="hidden mt-1.5"></div>
                    </div>
                </div>
            </div>

            {{-- Scanner Input --}}
            <div class="mb-5">
                <label class="block text-xs font-bold text-theme-text-muted uppercase tracking-widest mb-2">Scan Barcode /
                    Enter ISBN</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-theme-text-muted">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                    <input id="returnIsbnInput" type="text" inputmode="numeric"
                        placeholder="Point scanner at barcode or type ISBN..." autocomplete="off"
                        class="w-full pl-12 pr-4 py-4 bg-theme-surface border-2 border-theme-border rounded-2xl focus:ring-0 focus:border-amber focus:outline-none text-theme-text-primary font-mono font-bold text-sm placeholder:font-sans placeholder:font-normal placeholder:text-theme-text-muted/50 transition-all"
                        onkeydown="if(event.key === 'Enter') submitReturnScan()">
                </div>
            </div>

            {{-- Feedback area --}}
            <div id="returnFeedback" class="hidden mb-5 px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-3">
            </div>

            {{-- Actions --}}
            <div class="flex gap-3">
                <button onclick="closeReturnModal()"
                    class="flex-1 px-6 py-3.5 bg-theme-bg text-theme-text-muted border border-theme-border rounded-2xl text-xs font-bold uppercase tracking-widest hover:border-crimson hover:text-crimson transition-all active:scale-95">
                    Cancel
                </button>
                <button id="returnSubmitBtn" onclick="submitReturnScan()"
                    class="flex-1 px-6 py-3.5 bg-accent-gradient text-white rounded-2xl text-xs font-black uppercase tracking-widest shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3 3L22 4"></path>
                    </svg>
                    Confirm Return
                </button>
            </div>
        </div>
    </div>

    <style>
        @keyframes scale-in {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(8px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .animate-scale-in {
            animation: scale-in 0.2s ease forwards;
        }
    </style>

    <script>
        let _returnState = {};

        function openReturnModal({ bookingId, userName, bookTitle, expectedIsbn, fine, returnUrl }) {
            _returnState = { bookingId, expectedIsbn, returnUrl };

            document.getElementById('rm-book-title').textContent = bookTitle;
            document.getElementById('rm-user-name').textContent = userName;
            document.getElementById('rm-expected-isbn').textContent = expectedIsbn || 'N/A (no ISBN on file)';

            const fineBadge = document.getElementById('rm-fine-badge');
            if (fine > 0) {
                fineBadge.innerHTML = `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-crimson/10 text-crimson border border-crimson/20 rounded-full text-[10px] font-black uppercase"><span class="w-1.5 h-1.5 rounded-full bg-crimson animate-pulse"></span>Late Fine: NPR ${fine}</span>`;
                fineBadge.classList.remove('hidden');
            } else {
                fineBadge.classList.add('hidden');
            }

            const input = document.getElementById('returnIsbnInput');
            input.value = '';
            input.classList.remove('border-green-400', 'border-red-400');
            input.classList.add('border-theme-border');

            document.getElementById('returnFeedback').classList.add('hidden');
            const btn = document.getElementById('returnSubmitBtn');
            btn.disabled = false;
            btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3 3L22 4"></path></svg> Confirm Return';

            const modal = document.getElementById('returnModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => input.focus(), 100);
        }

        function closeReturnModal() {
            const modal = document.getElementById('returnModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function submitReturnScan() {
            const scannedIsbn = document.getElementById('returnIsbnInput').value.trim();
            if (!scannedIsbn) {
                showReturnFeedback('error', 'Please scan or enter the ISBN first.');
                return;
            }

            const btn = document.getElementById('returnSubmitBtn');
            btn.disabled = true;
            btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Verifying...';

            try {
                const res = await fetch(_returnState.returnUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ scanned_isbn: scannedIsbn }),
                });

                const data = await res.json();

                if (data.status === 'success') {
                    showReturnFeedback('success', data.message);
                    document.getElementById('returnIsbnInput').classList.remove('border-theme-border');
                    document.getElementById('returnIsbnInput').classList.add('border-green-400');
                    setTimeout(() => {
                        window.dispatchEvent(new CustomEvent('booking-processed', { detail: { id: _returnState.bookingId } }));
                        closeReturnModal();
                    }, 1800);
                } else {
                    showReturnFeedback('error', data.message || 'Validation failed.');
                    document.getElementById('returnIsbnInput').classList.remove('border-theme-border');
                    document.getElementById('returnIsbnInput').classList.add('border-red-400');
                    btn.disabled = false;
                    btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3 3L22 4"></path></svg> Confirm Return';
                }
            } catch (err) {
                showReturnFeedback('error', 'Network error � please try again.');
                btn.disabled = false;
                btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3 3L22 4"></path></svg> Confirm Return';
            }
        }

        function showReturnFeedback(type, message) {
            const el = document.getElementById('returnFeedback');
            el.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200',
                'bg-red-50', 'text-crimson', 'border-red-200', 'border');
            if (type === 'success') {
                el.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                el.innerHTML = `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>${message}</span>`;
            } else {
                el.classList.add('bg-red-50', 'text-crimson', 'border', 'border-red-200');
                el.innerHTML = `<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>${message}</span>`;
            }
            el.classList.remove('hidden');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeReturnModal();
        });
    </script>
@endpush