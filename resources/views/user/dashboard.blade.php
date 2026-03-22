@extends('layouts.user')

@section('title', 'Dashboard – HMS Platform')

@section('content')
{{-- Scrollable Content Wrapper --}}
<div class="min-h-full bg-theme-bg px-8 py-8 lg:px-10 lg:py-10 w-full relative">
    {{-- Hexagon Pattern Overlay --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>
    
    <div class="w-full relative z-10">
        
        {{-- Welcome Header --}}
        <section class="mb-10">
            <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
            <p class="text-sm font-medium text-theme-text-muted">
                {{ now()->format('l, F j, Y') }}
            </p>
        </section>
        
        {{-- Quick Actions --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            
            {{-- Action: Reserve --}}
            <div onclick="window.location='{{ route('user.bookings') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                
                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-theme-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Reserve a Table</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Book your workspace for focused study sessions</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-semibold text-theme-text-muted">{{ number_format($availableSeatsCount) }} available</span>
                    <span class="text-sm text-theme-text-secondary font-semibold flex items-center gap-1 group-hover:gap-2 transition-all">
                        Book now <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>
            
            {{-- Action: Browse --}}
            <div onclick="window.location='{{ route('user.library') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                
                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6 text-theme-text-secondary">
                     <svg class="w-6 h-6 text-theme-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Browse Library</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Explore digital resources and physical collections</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-semibold text-theme-text-muted">{{ number_format($totalLibraryItems) }} items</span>
                    <span class="text-sm font-semibold text-theme-text-secondary flex items-center gap-1 group-hover:gap-2 transition-all">
                        Explore <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>
            
            {{-- Action: Activity --}}
            <div onclick="window.location='{{ route('user.requests') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group relative overflow-hidden flex flex-col">
                <div class="absolute right-0 top-0 w-32 h-32 bg-theme-bg rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                
                <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center mb-6 text-theme-text-secondary">
                    <svg class="w-6 h-6 text-theme-text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3 class="text-lg font-bold text-theme-text-primary mb-1">Your Activity</h3>
                <p class="text-theme-text-muted text-sm leading-relaxed mb-6">Track your usage history and patterns</p>
                
                <div class="flex items-center justify-between pt-4 border-t border-theme-border mt-auto">
                    <span class="text-xs font-semibold text-theme-text-muted">{{ number_format($totalUserSessions) }} {{ str('session')->plural($totalUserSessions) }}</span>
                    <span class="text-sm font-semibold text-theme-text-secondary flex items-center gap-1 group-hover:gap-2 transition-all">
                        View stats <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </div>
            </div>
        </section>
        
        {{-- Content Grid --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            {{-- Left Column (2/3) --}}
            <div class="xl:col-span-2 space-y-8">
                
                {{-- Reservations --}}
                 <div>
                     <div class="flex items-center justify-between mb-4">
                         <h2 class="text-lg font-bold text-theme-text-primary">Upcoming Reservations</h2>
                         <a href="{{ route('user.requests') }}" class="text-xs font-semibold text-theme-text-muted hover:text-crimson/80 flex items-center gap-1 transition-colors">
                             View all <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                         </a>
                     </div>
                     <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                         @forelse($spaceBookings->take(2) as $booking)
                         <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                             <div class="flex items-center gap-4">
                                 <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-primary shrink-0">
                                     <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
                                 </div>
                                 <div class="flex-1">
                                     <div class="text-xs font-semibold text-theme-text-muted uppercase mb-0.5">
                                         @if($booking->bookable_type === \App\Models\Seat::class)
                                            Table {{ $booking->bookable->table->table_number }}, Seat {{ $booking->bookable->seat_number }}
                                         @else
                                            Table {{ $booking->bookable->table_number }}
                                         @endif
                                     </div>
                                     <div class="text-sm font-semibold text-theme-text-secondary">{{ $booking->start_time->format('D, M j, g:i A') }}</div>
                                 </div>
                                 <div @class([
                                     'px-3 py-1 rounded-full text-[0.65rem] font-bold uppercase',
                                     'bg-green-50 text-green-600' => $booking->status === 'approved',
                                     'bg-yellow-50 text-yellow-600' => $booking->status === 'pending',
                                     'bg-red-50 text-red-600' => $booking->status === 'rejected',
                                 ])>
                                     {{ ucfirst($booking->status) }}
                                 </div>
                             </div>
                         </div>
                         @empty
                         <div class="sm:col-span-2 bg-theme-surface rounded-2xl p-8 border border-dashed border-theme-border text-center">
                             <p class="text-sm font-medium text-theme-text-muted mb-4">No upcoming reservations found.</p>
                             <a href="{{ route('user.bookings') }}" class="inline-flex items-center gap-2 text-xs font-bold text-amber hover:text-amber-dark transition-colors uppercase tracking-widest">
                                 Book a table <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                             </a>
                         </div>
                         @endforelse
                     </div>
                 </div>
                
                {{-- Borrowings --}}
                 <div>
                     <div class="flex items-center justify-between mb-4">
                         <h2 class="text-lg font-bold text-theme-text-primary">Active Borrowings</h2>
                         <a href="{{ route('user.books') }}" class="text-xs font-semibold text-theme-text-muted hover:text-crimson/80 flex items-center gap-1 transition-colors">
                             View collection <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                         </a>
                     </div>
                     <div class="space-y-4">
                         @forelse($libraryBookings->take(3) as $booking)
                         <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex items-center gap-6">
                             <div class="w-14 aspect-[2/3] rounded-lg overflow-hidden shrink-0 shadow-sm">
                                 <img src="{{ $booking->bookable->cover_image_url }}" class="w-full h-full object-cover" alt="Book" onerror="handleImageError(this)">
                             </div>
                             <div class="flex-1">
                                 <div class="text-[0.65rem] font-semibold text-theme-text-muted uppercase tracking-wider mb-0.5">{{ $booking->bookable->author }}</div>
                                 <div class="text-sm font-semibold text-theme-text-secondary mb-2">{{ $booking->bookable->title }}</div>
                                 <div class="flex items-center gap-4">
                                     <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted">
                                         @if($booking->end_time->isPast())
                                            <svg class="w-3.5 h-3.5 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            Overdue
                                         @else
                                            <svg class="w-3.5 h-3.5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            Due in {{ $booking->end_time->diffForHumans(null, true) }}
                                         @endif
                                     </div>
                                     <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted uppercase">
                                         <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                         {{ $booking->bookable->genre ?? 'General' }}
                                     </div>
                                 </div>
                             </div>
                             @if($booking->bookable->file_path)
                                <a href="{{ route('user.library.read', $booking->bookable->id) }}" class="px-5 py-2.5 bg-accent-gradient hover:shadow-btn-primary hover:scale-105 text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-btn-primary">Read</a>
                             @else
                                <a href="{{ route('user.books') }}" class="px-5 py-2.5 bg-theme-bg hover:bg-amber hover:text-white text-theme-text-muted border border-theme-border rounded-xl text-xs font-bold transition-all active:scale-95 shadow-sm hover:shadow-btn-primary flex items-center justify-center">Manage</a>
                             @endif
                         </div>
                         @empty
                         <div class="bg-theme-surface rounded-2xl p-8 border border-dashed border-theme-border text-center">
                             <p class="text-sm font-medium text-theme-text-muted mb-4">No active borrowings found.</p>
                             <a href="{{ route('user.library') }}" class="inline-flex items-center gap-2 text-xs font-bold text-amber hover:text-amber-dark transition-colors uppercase tracking-widest">
                                 Explore Library <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                             </a>
                         </div>
                         @endforelse
                     </div>
                 </div>
            </div>
            
            {{-- Right Column (1/3) --}}
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-theme-text-primary">Recommended</h2>
                    <a href="#" class="text-xs font-semibold text-theme-text-muted hover:text-amber flex items-center gap-1">
                        Discover more <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>
                
                <div class="space-y-4">
                     @foreach($recommendedBooks as $book)
                     <div onclick="window.location='{{ route('user.library') }}'" class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                         <div class="flex items-start gap-4">
                             <div class="w-12 aspect-[2/3] rounded overflow-hidden shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-300">
                                 <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover" alt="Book" onerror="handleImageError(this)">
                             </div>
                             <div class="flex-1">
                                 <div class="text-[0.6rem] font-semibold text-theme-text-muted uppercase tracking-widest mb-1">{{ $book->author }}</div>
                                 <h3 class="text-sm font-semibold text-theme-text-secondary mb-2 leading-tight group-hover:text-amber transition-colors">{{ $book->title }}</h3>
                                 <div class="flex items-center justify-between">
                                     <div class="text-[0.65rem] font-semibold text-theme-text-muted bg-theme-accent-bg px-2 py-0.5 rounded uppercase tracking-wider">{{ $book->type ?? 'Resource' }}</div>
                                     <svg class="w-4 h-4 text-theme-text-muted group-hover:text-amber group-hover:translate-x-1 transition-all" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                 </div>
                             </div>
                         </div>
                     </div>
                     @endforeach
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
function handleImageError(img) {
    if (!img.dataset.retryCount) {
        img.dataset.retryCount = 0;
    }
    if (img.dataset.retryCount < 3) {
        img.dataset.retryCount++;
        img.src = "{{ asset('images/books_placeholder.png') }}";
    } else {
        // Fallback to transparent pixel after 3 tries to prevent infinite loop
        img.src = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
        img.onerror = null; 
    }
}
</script>
@endsection