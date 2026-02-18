@extends('layouts.app')

@section('title', 'Dashboard – HMS Platform')

@section('content')

{{-- 
    Alpine Data Scope 
    expanded: controls sidebar width (desktop only)
--}}
 <div class="flex flex-col md:flex-row h-screen bg-theme-bg overflow-hidden" 
      x-data="{ 
          expanded: true,
expanded: true,
      }">
    
    {{-- ═══════════════════════════════════════════
         SIDEBAR (Desktop: Left Rail, Mobile: Bottom Nav)
         ═══════════════════════════════════════════ --}}
    @include('components.sidebar-user')
    
    {{-- ═══════════════════════════════════════════
         MAIN CONTENT AREA
         ═══════════════════════════════════════════ --}}
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative mb-16 md:mb-0">
        
        @include('components.navbar')
        
        {{-- Scrollable Content --}}
        {{-- Removed max-w constraint, using w-full and px responsiveness --}}
        <div class="flex-1 overflow-y-auto bg-theme-bg p-6 lg:p-10 w-full relative">
            {{-- Hexagon Pattern Overlay --}}
            <div class="fixed inset-0 pointer-events-none z-0" 
                 style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                        background-repeat: repeat; 
                        background-size: 750px; 
                        opacity: 0.085;"></div>
            
            <div class="w-full relative z-10">
                
                {{-- Welcome Header --}}
                <section class="mb-10">
                    <h1 class="font-display text-4xl font-semibold text-theme-text-primary tracking-tight mb-2">
                        Welcome back, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-sm font-medium text-theme-text-secondary">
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
                            <span class="text-xs font-bold text-theme-text-muted">12 available</span>
                            <span class="text-sm text-theme-text-muted font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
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
                            <span class="text-xs font-bold text-theme-text-muted">2,847 items</span>
                            <span class="text-sm font-bold text-theme-text-muted flex items-center gap-1 group-hover:gap-2 transition-all">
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
                            <span class="text-xs font-bold text-theme-text-muted">8 sessions</span>
                            <span class="text-sm font-bold text-theme-text-muted flex items-center gap-1 group-hover:gap-2 transition-all">
                                View stats <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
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
                                 <h2 class="text-lg font-bold text-charcoal">Upcoming Reservations</h2>
                                 <a href="#" class="text-xs font-bold text-charcoal hover:text-crimson/80 flex items-center gap-1 transition-colors">
                                     View all <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                 </a>
                             </div>
                             <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                 <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                                     <div class="flex items-center gap-4">
                                         <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-primary shrink-0">
                                             <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
                                         </div>
                                         <div class="flex-1">
                                             <div class="text-xs font-bold text-theme-text-muted uppercase mb-0.5">Table 4, Floor 2</div>
                                             <div class="text-sm font-bold text-theme-text-primary">Tomorrow, 2:00 PM</div>
                                         </div>
                                         <div class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[0.65rem] font-bold uppercase">Confirmed</div>
                                     </div>
                                 </div>
                                 <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                                     <div class="flex items-center gap-4">
                                         <div class="w-12 h-12 bg-theme-bg rounded-xl flex items-center justify-center text-theme-text-primary shrink-0">
                                             <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M6 8v8m4-8v8m4-8v8m4-8v8"/></svg>
                                         </div>
                                         <div class="flex-1">
                                             <div class="text-xs font-bold text-theme-text-muted uppercase mb-0.5">Study Room B</div>
                                             <div class="text-sm font-bold text-theme-text-primary">Friday, 10:00 AM</div>
                                         </div>
                                         <div class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-[0.65rem] font-bold uppercase">Pending</div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                        
                        {{-- Borrowings --}}
                         <div>
                             <div class="flex items-center justify-between mb-4">
                                 <h2 class="text-lg font-bold text-charcoal">Active Borrowings</h2>
                                 <a href="#" class="text-xs font-bold text-charcoal hover:text-crimson/80 flex items-center gap-1 transition-colors">
                                     View collection <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                 </a>
                             </div>
                             <div class="space-y-4">
                                 <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex items-center gap-6">
                                     <div class="w-14 aspect-[2/3] rounded-lg overflow-hidden shrink-0 shadow-sm">
                                         <img src="{{ asset('images/books/WhatsApp Image 2026-01-27 at 11.15.31 PM.jpeg') }}" class="w-full h-full object-cover" alt="Book">
                                     </div>
                                     <div class="flex-1">
                                         <div class="text-[0.65rem] font-bold text-theme-text-muted uppercase tracking-wider mb-0.5">Robert C. Martin</div>
                                         <div class="text-sm font-bold text-theme-text-primary mb-2">Clean Code: A Handbook of Agile Software Craftsmanship</div>
                                         <div class="flex items-center gap-4">
                                             <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted">
                                                 <svg class="w-3.5 h-3.5 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                 Due in 3 days
                                             </div>
                                             <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted">
                                                 <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                                 Physical Copy
                                             </div>
                                         </div>
                                     </div>
                                     <button class="px-5 py-2.5 bg-theme-bg hover:bg-amber hover:text-white text-theme-text-muted rounded-xl text-xs font-bold transition-all active:scale-95 shadow-sm hover:shadow-btn-primary">Renew</button>
                                 </div>
                                 <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex items-center gap-6">
                                     <div class="w-14 aspect-[2/3] rounded-lg overflow-hidden shrink-0 shadow-sm">
                                         <img src="{{ asset('images/books/WhatsApp Image 2026-01-27 at 11.15.33 PM.jpeg') }}" class="w-full h-full object-cover" alt="Book">
                                     </div>
                                     <div class="flex-1">
                                         <div class="text-[0.65rem] font-bold text-theme-text-muted uppercase tracking-wider mb-0.5">Marijn Haverbeke</div>
                                         <div class="text-sm font-bold text-theme-text-primary mb-2">Eloquent JavaScript: A Modern Introduction</div>
                                         <div class="flex items-center gap-4">
                                             <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted">
                                                 <svg class="w-3.5 h-3.5 text-theme-text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                 Borrowed: Jan 28
                                             </div>
                                             <div class="flex items-center gap-1.5 text-[0.65rem] font-bold text-theme-text-muted">
                                                 <svg class="w-3.5 h-3.5 text-amber" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                                 Digital PDF
                                             </div>
                                         </div>
                                     </div>
                                     <button class="px-5 py-2.5 bg-accent-gradient hover:shadow-btn-primary hover:scale-105 text-white rounded-xl text-xs font-bold transition-all active:scale-95 shadow-btn-primary">Read</button>
                                 </div>
                             </div>
                         </div>
                    </div>
                    
                    {{-- Right Column (1/3) --}}
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-lg font-bold text-charcoal">Recommended</h2>
                            <a href="#" class="text-xs font-bold text-theme-text-muted hover:text-amber flex items-center gap-1">
                                Discover more <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                        
                        <div class="space-y-4">
                             @foreach([
                                 ['title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'img' => 'WhatsApp Image 2026-01-27 at 11.15.29 PM.jpeg'],
                                 ['title' => 'The Lean Startup', 'author' => 'Eric Ries', 'img' => 'WhatsApp Image 2026-01-27 at 11.15.30 PM.jpeg'],
                                 ['title' => 'Zero to One', 'author' => 'Peter Thiel', 'img' => 'WhatsApp Image 2026-01-27 at 11.15.32 PM.jpeg']
                             ] as $book)
                             <div class="bg-theme-surface rounded-2xl p-5 border border-theme-border hover:border-amber shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                                 <div class="flex items-start gap-4">
                                     <div class="w-12 aspect-[2/3] rounded overflow-hidden shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-300">
                                         <img src="{{ asset('images/books/' . $book['img']) }}" class="w-full h-full object-cover" alt="Book">
                                     </div>
                                     <div class="flex-1">
                                         <div class="text-[0.6rem] font-bold text-theme-text-muted uppercase tracking-widest mb-1">{{ $book['author'] }}</div>
                                         <h3 class="text-sm font-bold text-theme-text-primary mb-2 leading-tight group-hover:text-amber transition-colors">{{ $book['title'] }}</h3>
                                         <div class="flex items-center justify-between">
                                             <div class="text-[0.65rem] font-bold text-theme-text-primary bg-theme-accent-bg px-2 py-0.5 rounded">Digital</div>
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
    </main>
</div>

@endsection