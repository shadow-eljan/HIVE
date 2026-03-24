@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
    <div class="flex flex-col h-full bg-theme-bg overflow-hidden relative" x-data="createBookManager()">
        <!-- Background Overlay -->
        <div class="fixed inset-0 pointer-events-none z-0" style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                                                                            background-repeat: repeat; 
                                                                            background-size: 750px; 
                                                                            opacity: 0.085;"></div>

        <div
            class="flex-1 overflow-y-auto p-8 lg:p-10 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
                    <div>
                        <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2"
                            style="letter-spacing: -0.03em; line-height: 1.1">Library
                            Inventory</h1>
                        <p class="text-base text-theme-text-muted">Manage book library and track physical holdings.</p>
                    </div>
                    <div class="flex flex-wrap gap-4 items-center">
                        <button @click="openSmartCatalog()"
                            class="px-6 py-3 bg-theme-surface border border-theme-border text-theme-text-primary font-bold rounded-xl hover:bg-theme-accent-subtle transition-all duration-300 flex items-center gap-2 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                            <svg class="w-4 h-4 text-theme-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v-3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 17h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                </path>
                            </svg>
                            Smart Catalog
                        </button>
                        <button @click="openCreate()"
                            class="px-7 py-3 bg-accent-gradient text-white rounded-xl text-sm font-bold shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 transition-all duration-200 active:scale-95">
                            + Add Book
                        </button>
                    </div>
                </div>


                <div class="mb-6">
                    {{ $books->links('vendor.pagination.tailwind-custom') }}
                </div>

                <div class="bg-theme-surface rounded-3xl shadow-sm border border-theme-border overflow-hidden mb-10">
                    <!-- Advanced Filters -->
                    <div class="p-8 bg-theme-accent-subtle/30 border-b border-theme-border">
                        <div class="flex flex-col md:flex-row gap-6 items-center justify-between">
                            <div class="flex-1 w-full max-w-xl relative group">
                                <div
                                    class="absolute left-6 top-1/2 -translate-y-1/2 text-theme-text-muted group-focus-within:text-amber transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" x-model="search" placeholder="Search by title, author, or asset ID..."
                                    class="w-full pl-16 pr-8 py-4 bg-theme-surface border border-theme-border rounded-2xl focus:ring-2 focus:ring-amber focus:border-amber font-bold text-theme-text-primary placeholder:text-theme-text-muted/50 transition-all text-sm">
                            </div>
                            <div class="flex gap-4 w-full md:w-auto">
                                <a href="{{ request('show_deleted') ? route('admin.books') : route('admin.books', ['show_deleted' => 1]) }}"
                                    class="flex-1 md:flex-none px-6 py-4 border-theme-border bg-theme-surface rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm min-w-[140px] text-theme-text-primary flex items-center justify-center gap-2 hover:bg-theme-accent-subtle transition">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request('show_deleted') ? 'bg-crimson' : 'bg-gray-400' }}"></span>
                                    {{ request('show_deleted') ? 'BACK TO ACTIVE' : 'SHOW DELETED' }}
                                </a>
                                <select x-model="typeFilter"
                                    class="flex-1 md:flex-none px-6 py-4 border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm min-w-[140px] text-theme-text-primary">
                                    <option value="ALL">TYPE: ALL</option>
                                    <option value="Physical">PHYSICAL</option>
                                    <option value="Virtual">VIRTUAL</option>
                                </select>
                                <select x-model="statusFilter"
                                    class="flex-1 md:flex-none px-6 py-4 border-none bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm min-w-[140px] text-theme-text-primary">
                                    <option value="ALL">STATUS: ALL</option>
                                    <option value="AVAILABLE">AVAILABLE</option>
                                    <option value="OUT_OF_STOCK">OUT OF STOCK</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-theme-bg/50">
                                <tr>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                        Asset Details</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                        Asset Type</th>
                                    <th
                                        class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                        Inventory Status</th>
                                    <th
                                        class="px-8 py-5 text-right text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-theme-border">
                                @foreach($books as $book)
                                    <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group"
                                        x-show="matchesSearch('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ $book->type }}', {{ ($book->type === 'Virtual' || ($book->remaining_stock ?? $book->stock) > 0) ? 'true' : 'false' }})"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div
                                                    class="w-12 aspect-[2/3] bg-theme-bg border border-theme-border rounded-xl overflow-hidden shrink-0 shadow-sm transition-transform group-hover:scale-105 relative">
                                                    @if($book->is_deleted)
                                                        <div class="absolute inset-0 bg-crimson/80 flex items-center justify-center z-10 backdrop-blur-[1px]">
                                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </div>
                                                    @endif
                                                    <template x-if="{{ $book->cover_image_url ? 'true' : 'false' }}">
                                                        <img src="{{ $book->cover_image_url }}"
                                                            class="w-full h-full object-cover">
                                                    </template>
                                                    <template x-if="{{ !$book->cover_image_url ? 'true' : 'false' }}">
                                                        <div
                                                            class="w-full h-full flex items-center justify-center text-theme-text-muted/30">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.5"
                                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                    </template>
                                                </div>
                                                <div>
                                                    <div
                                                        class="font-bold text-theme-text-primary group-hover:text-amber transition-colors leading-tight text-lg">
                                                        {{ $book->title }}
                                                    </div>
                                                    <div
                                                        class="text-xs font-semibold text-theme-text-muted mt-1 uppercase tracking-wider">
                                                        by {{ $book->author }}</div>
                                                    @if($book->isbn)
                                                        <div class="text-[10px] font-medium text-theme-text-muted/60 mt-0.5">ISBN:
                                                            {{ $book->isbn }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span
                                                class="px-3 py-1 text-[10px] font-bold rounded-full tracking-wider border {{ $book->type === 'Virtual' ? 'bg-amber/10 text-amber border-amber/20' : 'bg-theme-text-muted/10 text-theme-text-muted border-theme-text-muted/20' }}">
                                                {{ strtoupper($book->type) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6">
                                            @php
                                                $remainingStock = $book->remaining_stock ?? $book->stock;
                                                $isVirtual = $book->type === 'Virtual';
                                                $isAvailable = $isVirtual || $remainingStock > 0;
                                            @endphp
                                            <div class="flex flex-col gap-1.5">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 text-[10px] font-bold rounded-full w-fit tracking-wider
                                                                                                                                                                {{ $isAvailable ? 'bg-green-500/10 text-green-600 border border-green-200' : 'bg-crimson/10 text-crimson border border-crimson/20' }}">
                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full bg-current mr-2 {{ $isAvailable ? 'animate-pulse' : '' }}"></span>
                                                    {{ $isAvailable ? 'AVAILABLE' : 'OUT OF STOCK' }}
                                                </span>
                                                @if(!$isVirtual)
                                                    <div
                                                        class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">
                                                        {{ $remainingStock }}/{{ $book->stock ?? 1 }} IN STOCK
                                                    </div>
                                                    <div
                                                        class="text-[10px] font-bold mt-1 uppercase tracking-widest {{ $book->number_of_bookings >= $book->stock ? 'text-red-500' : 'text-blue-500' }}">
                                                        {{ $book->number_of_bookings }}/{{ $book->stock ?? 1 }} BOOKINGS
                                                    </div>
                                                @else
                                                    <div class="text-[10px] font-bold text-amber uppercase tracking-widest">
                                                        UNLIMITED DIGITAL</div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div
                                                class="flex justify-end gap-3 transition-all duration-300">
                                                    <a href="{{ route('admin.books.borrowers', $book) }}"
                                                        class="p-2.5 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-charcoal hover:shadow-lg hover:shadow-amber/20 hover:-translate-y-0.5 transition-all duration-300 shadow-sm active:scale-95 group/btn"
                                                        title="View Borrowers">
                                                        <svg class="w-4 h-4 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                    <button @click="triggerDelete({{ json_encode($book) }})"
                                                        class="p-2.5 bg-crimson/5 text-crimson border border-crimson/10 rounded-xl hover:bg-crimson hover:text-white transition shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                <!-- Empty State -->
                                <tr x-show="!Array.from($el.parentElement.children).some(tr => tr.style.display !== 'none' && !tr.classList.contains('empty-state'))"
                                    class="empty-state" x-cloak>
                                    <td colspan="4" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div
                                                class="w-20 h-20 bg-theme-accent-subtle border border-theme-border rounded-3xl flex items-center justify-center text-theme-text-muted/30 mb-6">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="text-2xl font-bold text-theme-text-primary tracking-tight mb-2">No
                                                matching assets found</h4>
                                            <p class="text-[0.9375rem] text-theme-text-muted">Try adjusting your search
                                                criteria</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Show card list on mobile, hide on xl --}}
                <div class="xl:hidden space-y-3 p-4">
                    @foreach($books as $book)
                        <div class="bg-theme-surface border border-theme-border rounded-2xl p-5 space-y-4"
                             x-show="matchesSearch('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ $book->type }}', {{ ($book->type === 'Virtual' || ($book->remaining_stock ?? $book->stock) > 0) ? 'true' : 'false' }})"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                             
                             {{-- Top Section: Cover + Title/Author + Badge --}}
                             <div class="flex gap-4">
                                 <div class="w-16 aspect-[2/3] bg-theme-bg border border-theme-border rounded-xl overflow-hidden shrink-0 shadow-sm">
                                     <template x-if="{{ $book->cover_image_url ? 'true' : 'false' }}">
                                         <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover">
                                     </template>
                                     <template x-if="{{ !$book->cover_image_url ? 'true' : 'false' }}">
                                         <div class="w-full h-full flex items-center justify-center text-theme-text-muted/30">
                                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                         </div>
                                     </template>
                                 </div>
                                 <div class="flex-1 min-w-0">
                                     <div class="flex justify-between items-start gap-2">
                                         <div class="font-semibold text-theme-text-secondary leading-tight text-sm">{{ $book->title }}</div>
                                         <span class="px-2 py-0.5 text-[8px] font-semibold rounded-full tracking-wider border shrink-0 {{ $book->type === 'Virtual' ? 'bg-amber/10 text-amber border-amber/20' : 'bg-theme-text-muted/10 text-theme-text-muted border-theme-text-muted/20' }}">
                                             {{ strtoupper($book->type) }}
                                         </span>
                                     </div>
                                     <div class="text-[10px] font-semibold text-theme-text-muted mt-1 uppercase tracking-wider">by {{ $book->author }}</div>
                                     
                                     {{-- Stock Status --}}
                                     <div class="mt-3">
                                         @php
                                             $remainingStock = $book->remaining_stock ?? $book->stock;
                                             $isVirtual = $book->type === 'Virtual';
                                             $isAvailable = $isVirtual || $remainingStock > 0;
                                         @endphp
                                         <div class="flex items-center gap-2">
                                             <span class="inline-flex items-center px-2 py-0.5 text-[9px] font-semibold rounded-full tracking-wider {{ $isAvailable ? 'bg-green-500/10 text-green-600 border border-green-200' : 'bg-crimson/10 text-crimson border border-crimson/20' }}">
                                                 <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 {{ $isAvailable ? 'animate-pulse' : '' }}"></span>
                                                 {{ $isAvailable ? 'AVAILABLE' : 'OUT_OF_STOCK' }}
                                             </span>
                                             @if(!$isVirtual)
                                                 <span class="text-[9px] font-semibold text-theme-text-muted uppercase">{{ $remainingStock }}/{{ $book->stock ?? 1 }}</span>
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             {{-- Actions --}}
                             <div class="flex gap-2 pt-3 border-t border-theme-border/50">
                                 @if($book->type === 'Physical')
                                     <a href="{{ route('admin.books.borrowers', $book) }}"
                                        class="flex-1 py-3 bg-amber/10 text-amber border border-amber/20 rounded-xl hover:bg-amber hover:text-charcoal transition-all duration-300 shadow-sm flex items-center justify-center active:scale-95">
                                         <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                     </a>
                                 @endif
                                 <button @click="openEdit({{ json_encode($book) }})" class="flex-1 py-3 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl hover:bg-theme-accent-subtle hover:text-theme-accent transition-all duration-300 shadow-sm flex items-center justify-center active:scale-95">
                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                 </button>
                                 <button @click="triggerDelete({{ json_encode($book) }})" class="flex-1 py-3 bg-crimson/10 text-crimson border border-crimson/20 rounded-xl hover:bg-crimson hover:text-white transition-all duration-300 shadow-sm flex items-center justify-center active:scale-95">
                                     <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                 </button>
                             </div>
                        </div>
                    @endforeach
                    <div x-show="!Array.from($el.parentElement.children).some(el => el.style.display !== 'none' && el.tagName !== 'DIV')" 
                         class="empty-state text-center p-8 bg-theme-surface border border-theme-border rounded-2xl" x-cloak>
                         <p class="text-[0.9375rem] text-theme-text-muted">No matching assets found.</p>
                    </div>
                </div>
                <div class="mt-8">
                    {{ $books->links('vendor.pagination.tailwind-custom') }}
                </div>
            </div>

            <!-- Asset Modal -->
            <template x-teleport="body">
                <div x-show="bookModal"
                    class="fixed inset-0 z-9999 flex items-start justify-center p-4 bg-charcoal/40 backdrop-blur-md overflow-y-auto py-12 scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent"
                    x-cloak @click.self="bookModal = false">

                    <div class="bg-theme-surface rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all border border-theme-border"
                        x-show="bookModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">

                        <div class="p-8">
                            <div class="flex justify-between items-center mb-8">
                                <h3 class="font-sans text-4xl font-black text-theme-text-primary mb-2 tracking-tight"
                                    x-text="editMode ? 'Edit Asset' : 'Catalog Asset'"></h3>
                                <button @click="bookModal = false"
                                    class="text-theme-text-muted hover:text-theme-text-primary transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Create Form -->
                            <div x-show="!editMode">
                                <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data"
                                    class="space-y-6" @submit.prevent="window.submitAjax({
                                                        url: $el.action,
                                                        data: new FormData($el),
                                                        onSuccess: () => { bookModal = false; window.location.reload(); }
                                                    })">
                                    @csrf
                                    <!-- Type Toggle -->
                                    <div class="bg-theme-bg p-2 rounded-2xl flex gap-2 mb-8 border border-theme-border">
                                        <button type="button" @click="selectedBook.type = 'Physical'"
                                            :class="selectedBook.type === 'Physical' ? 'bg-charcoal text-white shadow-lg' : 'text-theme-text-muted hover:text-theme-text-primary'"
                                            class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            Physical Book
                                        </button>
                                        <button type="button" @click="selectedBook.type = 'Virtual'"
                                            :class="selectedBook.type === 'Virtual' ? 'bg-amber text-charcoal shadow-lg' : 'text-theme-text-muted hover:text-theme-text-primary'"
                                            class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            Digital eBook
                                        </button>
                                        <input type="hidden" name="type" :value="selectedBook.type">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Asset
                                            Details</label>
                                        <div class="space-y-4">
                                            <input type="text" name="title" x-model="selectedBook.title"
                                                placeholder="Book Title" required
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                            <input type="text" name="author" x-model="selectedBook.author"
                                                placeholder="Author Name" required
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                            <input type="text" name="isbn" x-model="selectedBook.isbn"
                                                :placeholder="selectedBook.type === 'Physical' ? 'ISBN *' : 'ISBN (Optional)'"
                                                :required="selectedBook.type === 'Physical'"
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                        </div>
                                    </div>


                                    <div class="grid grid-cols-2 gap-4 mt-4">
                                        <div x-show="selectedBook.type === 'Physical'">
                                            <label
                                                class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Stock
                                                Level</label>
                                            <input type="number" name="stock" x-model="selectedBook.stock" min="0"
                                                :required="selectedBook.type === 'Physical'"
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                        </div>
                                        <div class="col-span-2" x-show="selectedBook.type === 'Virtual'">
                                            <label
                                                class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">PDF
                                                File</label>
                                            <input type="file" name="pdf_file" accept=".pdf"
                                                :required="selectedBook.type === 'Virtual' && !editMode"
                                                class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                                        </div>
                                    </div>

                                    <div>
                                        <label
                                            class="block text-[10px] font-black text-theme-text-muted mb-2 mt-4 uppercase tracking-widest">Cover
                                            Image</label>
                                        <input type="text" name="cover_image" x-model="selectedBook.cover_image"
                                            placeholder="Image URL (Alternative)"
                                            class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition text-xs mb-3">
                                        <div class="relative group">
                                            <label
                                                class="block text-[8px] font-black text-theme-text-muted mb-1 uppercase tracking-widest ml-2">OR
                                                Physical Upload</label>

                                            <!-- Preview Area -->
                                            <div x-show="selectedBook.coverPreview" class="mb-3">
                                                <img :src="selectedBook.coverPreview"
                                                    class="w-24 aspect-[2/3] object-cover rounded-xl border border-theme-border shadow-sm">
                                            </div>

                                            <input type="file" name="cover_file" accept="image/*"
                                                @change="handleCoverChange"
                                                class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                                        </div>
                                    </div>
                                    <div class="pt-6">
                                        <button type="submit"
                                            class="w-full py-5 bg-accent-gradient text-white rounded-2xl font-black uppercase tracking-widest shadow-2xl active:scale-95 hover:shadow-btn-primary-hover transition-all duration-300">
                                            Finalize Cataloging
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Edit Form -->
                            <div x-show="editMode">
                                <form :action="'/admin/books/' + selectedBook.id" method="POST"
                                    enctype="multipart/form-data" class="space-y-6" @submit.prevent="window.submitAjax({
                                                        url: $el.action,
                                                        data: new FormData($el),
                                                        onSuccess: () => { bookModal = false; window.location.reload(); }
                                                    })">
                                    @csrf
                                    @method('PUT')

                                    <!-- Type Toggle -->
                                    <div class="bg-theme-bg p-2 rounded-2xl flex gap-2 border border-theme-border">
                                        <button type="button" @click="selectedBook.type = 'Physical'"
                                            :class="selectedBook.type === 'Physical' ? 'bg-charcoal text-white shadow-lg' : 'text-theme-text-muted hover:text-theme-text-primary'"
                                            class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            Physical
                                        </button>
                                        <button type="button" @click="selectedBook.type = 'Virtual'"
                                            :class="selectedBook.type === 'Virtual' ? 'bg-amber text-charcoal shadow-lg' : 'text-theme-text-muted hover:text-theme-text-primary'"
                                            class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                            Virtual
                                        </button>
                                        <input type="hidden" name="type" :value="selectedBook.type">
                                    </div>

                                    <div class="grid grid-cols-1 gap-4">
                                        <div class="space-y-4">
                                            <div>
                                                <label
                                                    class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Asset
                                                    Title</label>
                                                <input type="text" name="title" x-model="selectedBook.title" required
                                                    class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Author</label>
                                                    <input type="text" name="author" x-model="selectedBook.author" required
                                                        class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                                </div>
                                                <div>
                                                    <label
                                                        class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">
                                                        ISBN <span x-show="selectedBook.type === 'Physical'">*</span>
                                                    </label>
                                                    <input type="text" name="isbn" x-model="selectedBook.isbn"
                                                        :required="selectedBook.type === 'Physical'"
                                                        class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                                </div>
                                            </div>
                                        </div>

                                        <div x-show="selectedBook.type === 'Virtual'">
                                            <label
                                                class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Update
                                                PDF File (Optional)</label>
                                            <input type="file" name="pdf_file" accept=".pdf"
                                                class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                                        </div>

                                        <div x-show="selectedBook.type === 'Physical'">
                                            <label
                                                class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Stock
                                                Level</label>
                                            <input type="number" name="stock" x-model="selectedBook.stock" min="0"
                                                :required="selectedBook.type === 'Physical'"
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition">
                                        </div>

                                        <div>
                                            <label
                                                class="block text-[10px] font-black text-theme-text-muted mb-2 uppercase tracking-widest">Cover
                                                Image</label>
                                            <input type="text" name="cover_image" x-model="selectedBook.cover_image"
                                                placeholder="Image URL (Alternative)"
                                                class="w-full px-4 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition text-xs mb-3">
                                            <div class="relative group">
                                                <label
                                                    class="block text-[8px] font-black text-theme-text-muted mb-1 uppercase tracking-widest ml-2">OR
                                                    Physical Upload</label>

                                                <!-- Preview Area -->
                                                <div x-show="selectedBook.coverPreview" class="mb-3">
                                                    <img :src="selectedBook.coverPreview"
                                                        class="w-24 aspect-[2/3] object-cover rounded-xl border border-theme-border shadow-sm">
                                                </div>

                                                <input type="file" name="cover_file" accept="image/*"
                                                    @change="handleCoverChange"
                                                    class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pt-6">
                                        <button type="submit"
                                            class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-black transition shadow-2xl active:scale-95">
                                            Update Asset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Smart Catalog Modal � Redesigned -->
            <template x-teleport="body">
                <div x-show="smartCatalogModal"
                    class="fixed inset-0 z-9999 flex items-start justify-center p-4 bg-charcoal/40 backdrop-blur-md overflow-y-auto py-12 scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent"
                    x-cloak @click.self="closeSmartCatalog()">

                    <div class="bg-theme-surface rounded-[2.5rem] w-full max-w-4xl overflow-hidden shadow-2xl border border-theme-border"
                        x-show="smartCatalogModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                        <!-- Header Bar -->
                        <div
                            class="flex items-center justify-between px-10 py-6 border-b border-theme-border bg-theme-bg/40">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 bg-accent-gradient rounded-2xl flex items-center justify-center shadow-btn-primary">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v1m6 11h2m-6 0h-2v4m0-11v-3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 17h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h3
                                        class="font-sans text-xl font-black text-theme-text-primary leading-none tracking-tight">
                                        Smart Cataloger</h3>
                                    <p class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest mt-0.5">
                                        Scan
                                        barcode or enter ISBN manually</p>
                                </div>
                            </div>
                            <button @click="closeSmartCatalog()"
                                class="w-9 h-9 rounded-xl bg-theme-bg border border-theme-border text-theme-text-muted hover:text-crimson hover:border-crimson/30 hover:bg-crimson/5 transition flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="flex flex-col md:flex-row" style="min-height: 540px;">

                            <!-- LEFT PANEL: Input -->
                            <div
                                class="w-full md:w-[340px] shrink-0 p-8 border-b md:border-b-0 md:border-r border-theme-border flex flex-col gap-6">

                                <!-- Barcode Gun / ISBN Input -->
                                <div>
                                    <label
                                        class="block text-[10px] font-black text-theme-text-muted mb-3 uppercase tracking-widest flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 4v16M10 4v16M3 8h4m0 8H3m18-8h-4m4 8h-4M13 4v4m0 8v4M13 8h5a1 1 0 011 1v6a1 1 0 01-1 1h-5V8z" />
                                        </svg>
                                        Scan / Enter ISBN
                                    </label>
                                    <div class="relative group">
                                        <input type="text" id="isbn-scan-input" x-model="selectedBook.isbn"
                                            @keydown.enter.prevent="fetchBookData()"
                                            @input.debounce.800ms="if(selectedBook.isbn.length >= 10) fetchBookData()"
                                            placeholder="Scan barcode or type ISBN..." autocomplete="off"
                                            class="w-full pl-5 pr-12 py-4 bg-theme-bg border-2 border-theme-border rounded-2xl font-mono font-bold text-theme-text-primary focus:ring-0 focus:border-amber transition-all text-sm tracking-wider placeholder:font-sans placeholder:font-medium placeholder:tracking-normal placeholder:text-theme-text-muted/40"
                                            :class="isLoading ? 'border-amber/50' : (selectedBook.title ? 'border-green-400/50' : '')">
                                        <!-- Scanner icon indicator -->
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2">
                                            <svg x-show="!isLoading && !selectedBook.title"
                                                class="w-5 h-5 text-theme-text-muted/30" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M7 4v16M10 4v16M3 8h4m0 8H3m18-8h-4m4 8h-4M13 4v4m0 8v4M13 8h5a1 1 0 011 1v6a1 1 0 01-1 1h-5V8z" />
                                            </svg>
                                            <div x-show="isLoading"
                                                class="w-5 h-5 border-2 border-amber border-t-transparent rounded-full animate-spin">
                                            </div>
                                            <svg x-show="!isLoading && selectedBook.title" class="w-5 h-5 text-green-500"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </div>
                                    <p class="text-[10px] text-theme-text-muted/50 font-medium mt-2 ml-1">Point your barcode
                                        gun
                                        here and scan � it auto-submits.</p>
                                </div>

                            </div>

                            <!-- RIGHT PANEL: Book Info -->
                            <div class="flex-1 flex flex-col">

                                <!-- EMPTY STATE -->
                                <template x-if="!selectedBook.title && !isLoading && !errorMessage">
                                    <div class="flex-1 flex flex-col items-center justify-center gap-5 p-10 text-center">
                                        <div
                                            class="w-20 h-20 rounded-3xl bg-theme-bg border border-theme-border flex items-center justify-center">
                                            <svg class="w-10 h-10 text-theme-text-muted/20" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p
                                                class="text-lg font-black text-theme-text-primary/20 uppercase tracking-widest">
                                                Waiting for scan</p>
                                            <p class="text-xs text-theme-text-muted/30 font-medium mt-1">Book details will
                                                appear here</p>
                                        </div>
                                    </div>
                                </template>

                                <!-- ERROR STATE -->
                                <template x-if="errorMessage && !isLoading">
                                    <div
                                        class="flex-1 flex flex-col items-center justify-center gap-5 p-10 text-center animate-fade-in">
                                        <div
                                            class="w-20 h-20 rounded-3xl bg-crimson/5 border border-crimson/20 flex items-center justify-center">
                                            <svg class="w-10 h-10 text-crimson" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-lg font-black text-crimson uppercase tracking-widest"
                                                x-text="errorMessage"></p>
                                            <p class="text-xs text-theme-text-muted font-medium mt-1">Please check the ISBN
                                                and
                                                try again.</p>
                                        </div>
                                        <button @click="resetScan()"
                                            class="mt-4 px-6 py-3 bg-theme-bg border border-theme-border rounded-xl text-[10px] font-black uppercase tracking-widest hover:text-theme-text-primary hover:border-theme-text-muted/30 transition">
                                            Try Another Scan
                                        </button>
                                    </div>
                                </template>

                                <!-- LOADING STATE -->
                                <template x-if="isLoading && !selectedBook.title">
                                    <div class="flex-1 flex flex-col items-center justify-center gap-4 p-10">
                                        <div
                                            class="w-12 h-12 border-4 border-theme-border border-t-amber rounded-full animate-spin">
                                        </div>
                                        <p class="text-[10px] font-black text-theme-text-muted uppercase tracking-widest">
                                            Looking up ISBN...</p>
                                    </div>
                                </template>

                                <!-- BOOK FOUND STATE -->
                                <template x-if="selectedBook.title">
                                    <div class="flex-1 flex flex-col overflow-hidden">

                                        <!-- G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G�� -->
                                        <!-- STATE A: BOOK ALREADY IN INVENTORY         -->
                                        <!-- G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G�� -->
                                        <template x-if="bookExists">
                                            <div class="flex-1 flex flex-col overflow-hidden">
                                                <!-- In-DB Banner -->
                                                <div
                                                    class="flex items-center gap-3 px-8 py-4 bg-amber/5 border-b border-amber/20">
                                                    <div
                                                        class="w-8 h-8 rounded-xl bg-amber/10 flex items-center justify-center shrink-0">
                                                        <svg class="w-4 h-4 text-amber" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p
                                                            class="text-[10px] font-black text-amber uppercase tracking-widest leading-none">
                                                            Already in Inventory</p>
                                                        <p class="text-[10px] text-amber/60 font-medium mt-0.5">This book is
                                                            registered in your library database.</p>
                                                    </div>
                                                </div>

                                                <!-- Book Card (Existing) -->
                                                <div class="flex gap-5 p-6 border-b border-theme-border">
                                                    <div
                                                        class="w-20 shrink-0 aspect-[2/3] bg-theme-bg border border-theme-border rounded-xl overflow-hidden shadow-lg">
                                                        <template x-if="selectedBook.cover_image">
                                                            <img :src="selectedBook.cover_image"
                                                                class="w-full h-full object-cover">
                                                        </template>
                                                        <template x-if="!selectedBook.cover_image">
                                                            <div
                                                                class="w-full h-full flex items-center justify-center text-theme-text-muted/20">
                                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="1.5"
                                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                                </svg>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="flex-1 min-w-0 flex flex-col justify-center">
                                                        <h4 class="text-lg font-black text-theme-text-primary leading-tight tracking-tight line-clamp-2"
                                                            x-text="selectedBook.title"></h4>
                                                        <p class="text-xs font-bold text-amber mt-1"
                                                            x-text="'by ' + selectedBook.author"></p>
                                                        <p class="text-[10px] font-mono text-theme-text-muted/50 mt-1"
                                                            x-text="'ISBN: ' + selectedBook.isbn"></p>
                                                    </div>
                                                </div>

                                                <!-- Inventory Status Panel -->
                                                <div class="p-6 space-y-4 flex-1">
                                                    <p
                                                        class="text-[9px] font-black text-theme-text-muted/50 uppercase tracking-widest">
                                                        Current Inventory Status</p>

                                                    <!-- Type -->
                                                    <div
                                                        class="flex items-center justify-between py-3 border-b border-theme-border/50">
                                                        <span
                                                            class="text-[10px] font-bold text-theme-text-muted uppercase tracking-wider">Book
                                                            Type</span>
                                                        <span
                                                            class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider border"
                                                            :class="selectedBook.type === 'Virtual'
                                                                                                    ? 'bg-amber/10 text-amber border-amber/20'
                                                                                                    : 'bg-theme-text-muted/10 text-theme-text-muted border-theme-text-muted/20'"
                                                            x-text="selectedBook.type"></span>
                                                    </div>

                                                    <!-- Stock (Physical only) -->
                                                    <template x-if="selectedBook.type === 'Physical'">
                                                        <div
                                                            class="flex items-center justify-between py-3 border-b border-theme-border/50">
                                                            <span
                                                                class="text-[10px] font-bold text-theme-text-muted uppercase tracking-wider">Total
                                                                Stock</span>
                                                            <div class="flex items-center gap-2">
                                                                <div class="flex gap-1">
                                                                    <template x-for="i in Math.min(selectedBook.stock, 8)"
                                                                        :key="i">
                                                                        <div class="w-2 h-5 rounded-sm bg-charcoal/80">
                                                                        </div>
                                                                    </template>
                                                                    <template x-if="selectedBook.stock > 8">
                                                                        <span
                                                                            class="text-[9px] font-black text-theme-text-muted self-center ml-1"
                                                                            x-text="'+' + (selectedBook.stock - 8)"></span>
                                                                    </template>
                                                                </div>
                                                                <span class="text-sm font-black text-theme-text-primary"
                                                                    x-text="selectedBook.stock + ' copies'"></span>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <!-- Virtual note -->
                                                    <template x-if="selectedBook.type === 'Virtual'">
                                                        <div
                                                            class="flex items-center justify-between py-3 border-b border-theme-border/50">
                                                            <span
                                                                class="text-[10px] font-bold text-theme-text-muted uppercase tracking-wider">Availability</span>
                                                            <span
                                                                class="text-[10px] font-bold text-amber uppercase tracking-wider">Unlimited
                                                                Digital Access</span>
                                                        </div>
                                                    </template>

                                                    <!-- DB ID -->
                                                    <div class="flex items-center justify-between py-3">
                                                        <span
                                                            class="text-[10px] font-bold text-theme-text-muted uppercase tracking-wider">Asset
                                                            ID</span>
                                                        <span class="text-xs font-mono font-bold text-theme-text-primary/50"
                                                            x-text="'#' + selectedBook.id"></span>
                                                    </div>
                                                </div>

                                                <!-- Actions -->
                                                <div
                                                    class="px-6 py-5 border-t border-theme-border bg-theme-bg/30 space-y-3">
                                                    <button @click="closeSmartCatalog(); openEdit(selectedBook)"
                                                        class="w-full py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition active:scale-95 shadow-lg flex items-center justify-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        Edit This Book
                                                    </button>
                                                    <button @click="resetScan()"
                                                        class="w-full py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-2xl text-[9px] font-black uppercase tracking-widest hover:text-theme-text-primary hover:border-theme-text-muted/30 transition">
                                                        Scan Another Book
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G�� -->
                                        <!-- STATE B: NEW BOOK � NOT IN INVENTORY       -->
                                        <!-- G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G��G�� -->
                                        <template x-if="!bookExists">
                                            <div class="flex-1 flex flex-col overflow-hidden">
                                                <!-- New Book Banner -->
                                                <div
                                                    class="flex items-center gap-3 px-8 py-4 bg-green-500/5 border-b border-green-500/20">
                                                    <div
                                                        class="w-8 h-8 rounded-xl bg-green-500/10 flex items-center justify-center shrink-0">
                                                        <svg class="w-4 h-4 text-green-600" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M12 4v16m8-8H4" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p
                                                            class="text-[10px] font-black text-green-600 uppercase tracking-widest leading-none">
                                                            Book Found � Not in Inventory</p>
                                                        <p class="text-[10px] text-green-600/60 font-medium mt-0.5">Ready to
                                                            be
                                                            added to your library.</p>
                                                    </div>
                                                </div>

                                                <!-- Book Card (New) -->
                                                <div class="flex gap-5 p-6 border-b border-theme-border">
                                                    <div
                                                        class="w-20 shrink-0 aspect-[2/3] bg-theme-bg border border-theme-border rounded-xl overflow-hidden shadow-xl ring-2 ring-green-500/20">
                                                        <template x-if="selectedBook.cover_image">
                                                            <img :src="selectedBook.cover_image"
                                                                class="w-full h-full object-cover">
                                                        </template>
                                                        <template x-if="!selectedBook.cover_image">
                                                            <div
                                                                class="w-full h-full flex items-center justify-center text-theme-text-muted/20">
                                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="1.5"
                                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                                </svg>
                                                            </div>
                                                        </template>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <h4 class="text-lg font-black text-theme-text-primary leading-tight tracking-tight line-clamp-2"
                                                            x-text="selectedBook.title"></h4>
                                                        <p class="text-xs font-bold text-amber mt-1"
                                                            x-text="'by ' + selectedBook.author"></p>

                                                        <!-- Genre tags -->
                                                        <div class="flex flex-wrap gap-1.5 mt-3"
                                                            x-show="selectedBook.genres && selectedBook.genres.length > 0">
                                                            <template x-for="genre in selectedBook.genres" :key="genre">
                                                                <span
                                                                    class="px-2 py-0.5 bg-theme-bg border border-theme-border rounded-full text-[9px] font-bold text-theme-text-muted uppercase tracking-wider"
                                                                    x-text="genre"></span>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Book Metadata -->
                                                <div
                                                    class="grid grid-cols-3 divide-x divide-theme-border border-b border-theme-border">
                                                    <div class="px-4 py-3 text-center">
                                                        <p
                                                            class="text-[9px] font-black text-theme-text-muted/50 uppercase tracking-widest mb-1">
                                                            Published</p>
                                                        <p class="text-xs font-bold text-theme-text-primary"
                                                            x-text="selectedBook.publish_date || '�'"></p>
                                                    </div>
                                                    <div class="px-4 py-3 text-center">
                                                        <p
                                                            class="text-[9px] font-black text-theme-text-muted/50 uppercase tracking-widest mb-1">
                                                            Pages</p>
                                                        <p class="text-xs font-bold text-theme-text-primary"
                                                            x-text="selectedBook.pages ? selectedBook.pages + 'pp' : '�'">
                                                        </p>
                                                    </div>
                                                    <div class="px-4 py-3 text-center">
                                                        <p
                                                            class="text-[9px] font-black text-theme-text-muted/50 uppercase tracking-widest mb-1">
                                                            Publisher</p>
                                                        <p class="text-xs font-bold text-theme-text-primary truncate"
                                                            x-text="selectedBook.publisher || '�'"></p>
                                                    </div>
                                                </div>

                                                <!-- Description -->
                                                <div class="px-6 py-4 flex-1 overflow-y-auto"
                                                    x-show="selectedBook.description">
                                                    <p
                                                        class="text-[9px] font-black text-theme-text-muted/50 uppercase tracking-widest mb-2">
                                                        Excerpt</p>
                                                    <p class="text-xs leading-relaxed text-theme-text-muted line-clamp-3"
                                                        x-text="selectedBook.description"></p>
                                                </div>

                                                <!-- G�� CREATE ACTIONS -->
                                                <div
                                                    class="px-6 py-5 border-t border-theme-border bg-theme-bg/30 space-y-3 mt-auto">
                                                    <p
                                                        class="text-[9px] font-black text-theme-text-muted/40 uppercase tracking-widest text-center mb-1">
                                                        Add to Library As</p>
                                                    <div class="grid grid-cols-2 gap-3">
                                                        <!-- Physical Book -->
                                                        <button @click="addToInventory('Physical')"
                                                            class="group py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition shadow-lg active:scale-95 flex flex-col items-center justify-center gap-1.5 border-2 border-transparent hover:border-charcoal/30">
                                                            <svg class="w-5 h-5 opacity-70 group-hover:opacity-100 transition"
                                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.5"
                                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                            <span>Physical Book</span>
                                                        </button>
                                                        <!-- Digital / eBook -->
                                                        <button @click="addToInventory('Virtual')"
                                                            class="group py-4 bg-accent-gradient text-white rounded-2xl text-[10px] font-black uppercase tracking-widest transition shadow-lg active:scale-95 flex flex-col items-center justify-center gap-1.5 border-2 border-amber/20 hover:border-amber/50">
                                                            <svg class="w-5 h-5 opacity-70 group-hover:opacity-100 transition"
                                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1.5"
                                                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                            </svg>
                                                            <span>Digital eBook</span>
                                                        </button>
                                                    </div>
                                                    <button @click="resetScan()"
                                                        class="w-full py-3 bg-theme-bg border border-theme-border text-theme-text-muted rounded-2xl text-[9px] font-black uppercase tracking-widest hover:text-theme-text-primary hover:border-theme-text-muted/30 transition">
                                                        G� Scan Another Book
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template x-teleport="body">
                <div x-show="deleteModal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-md" x-cloak
                    @click.self="deleteModal = false">
                    <div class="bg-theme-surface rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all border border-theme-border font-sans"
                         x-show="deleteModal"
                         x-transition:enter="ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0">
                        
                        <div class="p-8">
                            <h3 class="font-sans text-2xl font-semibold text-theme-text-primary tracking-tight mb-4">Delete Asset?</h3>
                            <div class="border-b border-dashed border-theme-border/40 mb-6"></div>
                            
                            <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed">
                                Are you sure you want to permanently delete <span class="text-crimson font-bold" x-text="selectedBook.title"></span>? This cannot be undone.
                            </p>
        
                            <div class="flex gap-3">
                                <button type="button" @click="deleteModal = false" class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors">
                                    Cancel
                                </button>
                                <form :action="'/admin/books/' + selectedBook.id" method="POST" class="flex-1 flex" @submit.prevent="window.submitAjax({
                                            url: $el.action,
                                            method: 'DELETE',
                                            onSuccess: () => { 
                                                deleteModal = false; 
                                                window.dispatchEvent(new CustomEvent('book-processed', { detail: { id: selectedBook.id } }));
                                            }
                                        })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-3 bg-crimson text-white rounded-xl font-medium text-[0.88rem] hover:bg-red-700 transition-colors border-none">
                                        Confirm Deletion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
@endsection

        @push('scripts')
            <script>
                const fetchUrlBase = "{{ rtrim(url('/'), '/') }}/admin/books/fetch";

                function createBookManager() {
                    return {
                        bookModal: false,
                        deleteModal: false,
                        smartCatalogModal: false,
                        editMode: false,
                        isLoading: false,
                        search: '',
                        typeFilter: 'ALL',
                        statusFilter: 'ALL',
                        lastScannedIsbn: '',
                        bookExists: false,
                        existingBookId: null,
                        errorMessage: '',
                        selectedBook: {
                            id: null,
                            title: '',
                            author: '',
                            isbn: '',
                            type: 'Physical',
                            cover_image: '',
                            stock: 1,
                            publisher: '',
                            publish_date: '',
                            pages: null,
                            genres: [],
                            description: '',
                            coverPreview: null,
                        },

                        async fetchBookData() {
                            const rawIsbn = this.selectedBook.isbn || '';
                            const sanitizedIsbn = rawIsbn.replace(/-/g, '').trim();

                            if (sanitizedIsbn.length < 10) return;
                            if (sanitizedIsbn === this.lastScannedIsbn && !this.errorMessage) return;

                            this.isLoading = true;
                            this.errorMessage = '';
                            this.lastScannedIsbn = sanitizedIsbn;
                            this.selectedBook.isbn = sanitizedIsbn;

                            this.resetSelectedBookData();

                            try {
                                const controller = new AbortController();
                                const timeout = setTimeout(() => controller.abort(), 15000);

                                const response = await fetch(`/admin/books/fetch/${sanitizedIsbn}`, {
                                    signal: controller.signal,
                                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                                });
                                clearTimeout(timeout);

                                if (!response.ok) {
                                    const errorData = await response.json().catch(() => ({}));
                                    throw new Error(errorData.error || 'Book details could not be found');
                                }

                                const data = await response.json();

                                const isFromDb = data.source === 'database';
                                this.bookExists = isFromDb;
                                this.existingBookId = data.id || null;
                                this.selectedBook.id = data.id || null;
                                this.selectedBook.title = data.title || '';
                                this.selectedBook.author = data.author || '';
                                this.selectedBook.type = data.type || 'Physical';
                                this.selectedBook.stock = data.stock || 1;
                                this.selectedBook.cover_image = data.cover_image || '';
                                this.selectedBook.isbn = sanitizedIsbn;
                                this.selectedBook.publisher = data.publisher || '';
                                this.selectedBook.publish_date = data.publish_date || '';
                                this.selectedBook.pages = data.pages || null;
                                this.selectedBook.genres = data.genres || [];
                                this.selectedBook.description = data.description || '';
                            } catch (err) {
                                this.errorMessage = err.message || 'Network error. Please try again.';
                                console.error("Lookup failed:", err);
                            } finally {
                                this.isLoading = false;
                            }
                        },

                        resetSelectedBookData() {
                            this.selectedBook.title = '';
                            this.selectedBook.author = '';
                            this.selectedBook.cover_image = '';
                            this.selectedBook.publisher = '';
                            this.selectedBook.publish_date = '';
                            this.selectedBook.pages = null;
                            this.selectedBook.genres = [];
                            this.selectedBook.description = '';
                            this.selectedBook.coverPreview = null;
                        },

                        openCreate() {
                            this.editMode = false;
                            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1, publisher: '', publish_date: '', pages: null, genres: [], description: '', coverPreview: null };
                            this.bookModal = true;
                        },

                        openSmartCatalog() {
                            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1, publisher: '', publish_date: '', pages: null, genres: [], description: '' };
                            this.lastScannedIsbn = '';
                            this.bookExists = false;
                            this.existingBookId = null;
                            this.errorMessage = '';
                            this.smartCatalogModal = true;
                            // Auto-focus the ISBN input for barcode gun use
                            this.$nextTick(() => {
                                const input = document.getElementById('isbn-scan-input');
                                if (input) input.focus();
                            });
                        },

                        closeSmartCatalog() {
                            this.bookExists = false;
                            this.existingBookId = null;
                            this.smartCatalogModal = false;
                        },

                        resetScan() {
                            this.lastScannedIsbn = '';
                            this.bookExists = false;
                            this.existingBookId = null;
                            this.errorMessage = '';
                            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1, publisher: '', publish_date: '', pages: null, genres: [], description: '', coverPreview: null };
                            this.$nextTick(() => {
                                const input = document.getElementById('isbn-scan-input');
                                if (input) input.focus();
                            });
                        },

                        async addToInventory(type) {
                            this.selectedBook.type = type;

                            if (type === 'Virtual') {
                                this.smartCatalogModal = false;
                                this.editMode = false;
                                this.bookModal = true;
                                return;
                            }

                            window.submitAjax({
                                url: '{{ route("admin.books.store") }}',
                                data: {
                                    ...this.selectedBook,
                                    _token: '{{ csrf_token() }}'
                                },
                                onSuccess: () => {
                                    this.smartCatalogModal = false;
                                    window.location.reload();
                                }
                            });
                        },

                        openEdit(book) {
                            this.editMode = true;
                            this.selectedBook = { ...book, coverPreview: null };
                            this.bookModal = true;
                        },

                        handleCoverChange(event) {
                            const file = event.target.files[0];
                            if (file) {
                                this.selectedBook.cover_image = ''; // Clear URL
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    this.selectedBook.coverPreview = e.target.result;
                                };
                                reader.readAsDataURL(file);
                            }
                        },

                        triggerDelete(book) {
                            this.selectedBook = { ...book };
                            this.deleteModal = true;
                        },

                        triggerRestore(book) {
                            if (confirm(`Are you sure you want to restore "${book.title}" to the active catalog?`)) {
                                window.submitAjax(`/admin/books/${book.id}/restore`, 'POST', { _token: '{{ csrf_token() }}' },
                                    () => window.location.reload()
                                );
                            }
                        },

                        matchesSearch(title, author, type, isAvailable) {
                            const matchesText = !this.search ||
                                title.toLowerCase().includes(this.search.toLowerCase()) ||
                                author.toLowerCase().includes(this.search.toLowerCase());

                            const matchesType = this.typeFilter === 'ALL' || type === this.typeFilter;

                            const matchesStatus = this.statusFilter === 'ALL' ||
                                (this.statusFilter === 'AVAILABLE' && isAvailable) ||
                                (this.statusFilter === 'OUT_OF_STOCK' && !isAvailable);

                            return matchesText && matchesType && matchesStatus;
                        }
                    };
                }
            </script>
        @endpush