@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
<div class="flex flex-col h-full bg-theme-bg overflow-hidden relative" x-data="createBookManager()">
    <!-- Background Overlay -->
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; 
                background-size: 750px; 
                opacity: 0.085;"></div>

    <div class="flex-1 overflow-y-auto p-8 scrollbar-thin scrollbar-thumb-theme-border scrollbar-track-transparent relative z-10">
        <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
            <div>
                <h1 class="font-display text-5xl font-bold text-theme-text-primary mb-2 tracking-tight">Library Inventory</h1>
                <p class="text-base text-theme-text-muted">Manage book library and track physical holdings.</p>
            </div>
            <div class="flex flex-wrap gap-4 items-center">
                <button @click="openSmartCatalog()" class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v1m6 11h2m-6 0h-2v4m0-11v-3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 17h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    Smart Catalog
                </button>
                <button @click="openCreate()" class="px-6 py-2.5 bg-accent-gradient text-white rounded-full text-sm font-medium border-[1.5px] border-amber shadow-btn-primary ring-4 ring-amber/5 hover:-translate-y-1 hover:shadow-btn-primary-hover transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2 group">
                    <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v16m8-8H4"></path></svg>
                    Add Book 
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
                        <div class="absolute left-6 top-1/2 -translate-y-1/2 text-theme-text-muted group-focus-within:text-amber transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" x-model="search" placeholder="Search by title, author, or asset ID..." 
                               class="w-full pl-16 pr-8 py-4 bg-theme-surface border border-theme-border rounded-2xl focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none text-theme-text-muted placeholder:text-theme-text-muted/50 transition-all text-sm">
                    </div>
                    <div class="flex gap-4 w-full md:w-auto">
                        <select x-model="typeFilter" class="flex-1 md:flex-none px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[140px] text-theme-text-muted cursor-pointer transition-all">
                            <option value="ALL">TYPE: ALL</option>
                            <option value="Physical">PHYSICAL</option>
                            <option value="Virtual">VIRTUAL</option>
                        </select>
                        <select x-model="statusFilter" class="flex-1 md:flex-none px-6 py-4 border border-theme-border bg-theme-surface rounded-2xl text-xs font-bold uppercase tracking-widest focus:ring-2 focus:ring-amber focus:border-amber focus:outline-none shadow-sm min-w-[140px] text-theme-text-muted cursor-pointer transition-all">
                            <option value="ALL">STATUS: ALL</option>
                            <option value="AVAILABLE">AVAILABLE</option>
                            <option value="OUT OF STOCK">OUT OF STOCK</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Enhanced Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-theme-bg/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Asset Details</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Asset Type</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Inventory Status</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-theme-text-muted uppercase tracking-widest">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-theme-border">
                        @foreach($books as $book)
                        @php
                            $remainingStock = $book->remaining_stock ?? $book->stock;
                            $isVirtual = $book->type === 'Virtual';
                            $isAvailable = $isVirtual || $remainingStock > 0;
                        @endphp
                        <tr class="hover:bg-[rgba(255,249,230,0.3)] transition-all group" 
                            x-show="matchesSearch('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ $book->type }}', {{ $isAvailable ? 'true' : 'false' }})" 
                            x-transition:enter="transition ease-out duration-200" 
                            x-transition:enter-start="opacity-0" 
                            x-transition:enter-end="opacity-100">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 aspect-[2/3] bg-theme-bg border border-theme-border rounded-xl overflow-hidden shrink-0 shadow-sm transition-transform group-hover:scale-105">
                                        <template x-if="{{ $book->cover_image_url ? 'true' : 'false' }}">
                                            <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="{{ !$book->cover_image_url ? 'true' : 'false' }}">
                                            <div class="w-full h-full flex items-center justify-center text-theme-text-muted/30">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                        </template>
                                    </div>
                                    <div>
                                        <div class="font-bold text-theme-text-primary group-hover:text-amber transition-colors leading-tight text-lg">{{ $book->title }}</div>
                                        <div class="text-xs font-semibold text-theme-text-muted mt-1 uppercase tracking-wider">by {{ $book->author }}</div>
                                        @if($book->isbn)
                                            <div class="text-[10px] font-medium text-theme-text-muted/60 mt-0.5">ISBN: {{ $book->isbn }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 text-[10px] font-bold rounded-full tracking-wider border {{ $book->type === 'Virtual' ? 'bg-amber/10 text-amber border-amber/20' : 'bg-theme-text-muted/10 text-theme-text-muted border-theme-text-muted/20' }}">
                                    {{ strtoupper($book->type) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1.5">
                                    <span class="inline-flex items-center px-3 py-1 text-[10px] font-bold rounded-full w-fit tracking-wider
                                        {{ $isAvailable ? 'bg-green-500/10 text-green-600 border border-green-200' : 'bg-crimson/10 text-crimson border border-crimson/20' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current mr-2 {{ $isAvailable ? 'animate-pulse' : '' }}"></span>
                                        {{ $isAvailable ? 'AVAILABLE' : 'OUT OF STOCK' }}
                                    </span>
                                    @if(!$isVirtual)
                                        <div class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">{{ $remainingStock }}/{{ $book->stock ?? 1 }} IN STOCK</div>
                                    @else
                                        <div class="text-[10px] font-bold text-amber uppercase tracking-widest">UNLIMITED DIGITAL</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-x-2 group-hover:translate-x-0">
                                    <button @click="openEdit({{ json_encode($book) }})" class="p-2.5 bg-theme-surface border border-theme-border text-theme-text-muted rounded-xl hover:bg-theme-accent-subtle hover:text-theme-accent transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button @click="triggerDelete({{ json_encode($book) }})" class="p-2.5 bg-crimson/5 text-crimson border border-crimson/10 rounded-xl hover:bg-crimson hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        <!-- Empty State -->
                        <tr x-show="!Array.from($el.parentElement.children).some(tr => tr.style.display !== 'none' && !tr.classList.contains('empty-state'))" class="empty-state" x-cloak>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-theme-accent-subtle border border-theme-border rounded-3xl flex items-center justify-center text-theme-text-muted/30 mb-6">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </div>
                                    <h4 class="text-2xl font-bold text-theme-text-primary tracking-tight mb-2">No matching assets found</h4>
                                    <p class="text-[0.9375rem] text-theme-text-muted">Try adjusting your search criteria</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-8">
            {{ $books->links('vendor.pagination.tailwind-custom') }}
        </div>
    </div>

    <!-- Asset Modal -->
    <template x-teleport="body">
        <div x-show="bookModal" 
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-md"
             x-cloak
             @click.self="bookModal = false">
            <div class="bg-theme-surface rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all border border-theme-border"
                 x-show="bookModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
            
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-display text-4xl font-bold text-theme-text-primary mb-2 tracking-tight" x-text="editMode ? 'Edit Asset' : 'Catalog Asset'"></h3>
                    <button @click="bookModal = false" class="text-theme-text-muted hover:text-theme-text-primary transition p-2 hover:bg-theme-bg rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Create Form -->
                <div x-show="!editMode">
                    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <!-- Type Toggle -->
                        <div class="bg-theme-bg p-2 rounded-2xl flex gap-2 mb-8 border border-theme-border">
                            <button type="button" @click="selectedBook.type = 'Physical'" 
                                    :class="selectedBook.type === 'Physical' ? 'bg-amber text-white shadow-lg' : 'text-theme-text-muted hover:bg-theme-accent-subtle hover:text-theme-accent'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">
                                Physical Book
                            </button>
                            <button type="button" @click="selectedBook.type = 'Virtual'" 
                                    :class="selectedBook.type === 'Virtual' ? 'bg-amber text-white shadow-lg' : 'text-theme-text-muted hover:bg-theme-accent-subtle hover:text-theme-accent'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">
                                Digital eBook
                            </button>
                            <input type="hidden" name="type" :value="selectedBook.type">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Asset Details</label>
                            <div class="space-y-4">
                                <input type="text" name="title" x-model="selectedBook.title" placeholder="Book Title" required
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                                <input type="text" name="author" x-model="selectedBook.author" placeholder="Author Name" required
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                                <input type="text" name="isbn" x-model="selectedBook.isbn" placeholder="ISBN (Optional)"
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition tracking-widest">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div x-show="selectedBook.type === 'Physical'">
                                <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Stock Level</label>
                                <input type="number" name="stock" x-model="selectedBook.stock" min="0" :required="selectedBook.type === 'Physical'"
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                            </div>
                            <div class="col-span-2" x-show="selectedBook.type === 'Virtual'">
                                <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">PDF File</label>
                                <input type="file" name="pdf_file" accept=".pdf" :required="selectedBook.type === 'Virtual' && !editMode"
                                       class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-muted/50 focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-theme-surface file:text-theme-text-muted hover:file:bg-theme-accent-subtle hover:file:text-theme-accent cursor-pointer">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-theme-text-muted mb-2 mt-4 uppercase tracking-widest ml-2">Cover Image</label>
                            <input type="text" name="cover_image" x-model="selectedBook.cover_image" placeholder="Image URL (Alternative)"
                                   class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition text-xs mb-3">
                            <div class="relative group">
                                <label class="block text-[8px] font-bold text-theme-text-muted mb-1 uppercase tracking-widest ml-2">OR Physical Upload</label>
                                <input type="file" name="cover_file" accept="image/*"
                                       class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-muted/50 focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-theme-surface file:text-theme-text-muted hover:file:bg-theme-accent-subtle hover:file:text-theme-accent cursor-pointer">
                            </div>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full py-5 bg-accent-gradient text-white rounded-2xl font-bold uppercase tracking-widest shadow-premium hover:shadow-premium-hover hover:-translate-y-0.5 transition-all duration-300 active:scale-95">
                                Finalize Cataloging
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Edit Form -->
                <div x-show="editMode">
                    <form :action="'/admin/books/' + selectedBook.id" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Type Toggle -->
                        <div class="bg-theme-bg p-2 rounded-2xl flex gap-2 border border-theme-border">
                            <button type="button" @click="selectedBook.type = 'Physical'" 
                                    :class="selectedBook.type === 'Physical' ? 'bg-amber text-white shadow-lg' : 'text-theme-text-muted hover:bg-theme-accent-subtle hover:text-theme-accent'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">
                                Physical
                            </button>
                            <button type="button" @click="selectedBook.type = 'Virtual'" 
                                    :class="selectedBook.type === 'Virtual' ? 'bg-amber text-white shadow-lg' : 'text-theme-text-muted hover:bg-theme-accent-subtle hover:text-theme-accent'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">
                                Virtual
                            </button>
                            <input type="hidden" name="type" :value="selectedBook.type">
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Asset Title</label>
                                    <input type="text" name="title" x-model="selectedBook.title" required
                                           class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Author</label>
                                        <input type="text" name="author" x-model="selectedBook.author" required
                                               class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">ISBN</label>
                                        <input type="text" name="isbn" x-model="selectedBook.isbn"
                                               class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition tracking-widest">
                                    </div>
                                </div>
                            </div>

                            <div x-show="selectedBook.type === 'Virtual'">
                                <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Update PDF File (Optional)</label>
                                <input type="file" name="pdf_file" accept=".pdf"
                                       class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-muted/50 focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-theme-surface file:text-theme-text-muted hover:file:bg-theme-accent-subtle hover:file:text-theme-accent cursor-pointer">
                            </div>

                            <div x-show="selectedBook.type === 'Physical'">
                                <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Stock Level</label>
                                <input type="number" name="stock" x-model="selectedBook.stock" min="0" :required="selectedBook.type === 'Physical'"
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Cover Image</label>
                                <input type="text" name="cover_image" x-model="selectedBook.cover_image" placeholder="Image URL (Alternative)"
                                       class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 placeholder:font-normal transition text-xs mb-3">
                                <div class="relative group">
                                    <label class="block text-[8px] font-bold text-theme-text-muted mb-1 uppercase tracking-widest ml-2">OR Physical Upload</label>
                                    <input type="file" name="cover_file" accept="image/*"
                                           class="w-full px-4 py-3 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-muted/50 focus:ring-2 focus:ring-amber transition file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:bg-theme-surface file:text-theme-text-muted hover:file:bg-theme-accent-subtle hover:file:text-theme-accent cursor-pointer">
                                </div>
                            </div>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full py-5 bg-accent-gradient text-white rounded-2xl font-bold uppercase tracking-widest shadow-premium hover:shadow-premium-hover hover:-translate-y-0.5 transition-all duration-300 active:scale-95">
                                Update Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- Smart Catalog Modal -->
    <template x-teleport="body">
        <div x-show="smartCatalogModal" 
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/60 backdrop-blur-xl"
             x-cloak
             @click.self="closeSmartCatalog()">
            <div class="bg-theme-surface rounded-[2.5rem] w-full max-w-2xl overflow-hidden shadow-2xl transform transition-all border border-theme-border relative"
                 x-show="smartCatalogModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
             <button @click="closeSmartCatalog()" class="absolute top-6 right-6 text-theme-text-muted hover:text-theme-text-primary transition-all z-10 p-2 hover:bg-theme-bg rounded-xl">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
             </button>

            <div class="flex h-[600px]">
                <!-- Left: Scanner/Input -->
                <div class="w-1/2 p-10 border-r border-theme-border flex flex-col justify-center">
                    <h3 class="font-display text-4xl font-bold text-theme-text-primary mb-8 leading-none">Smart<br>Cataloging</h3>
                    
                    <div class="space-y-6">
                        <div id="smart-reader" class="w-full aspect-square bg-theme-bg rounded-3xl overflow-hidden border-2 border-dashed border-theme-border flex items-center justify-center relative min-h-[300px]">
                            <div x-show="!isScanning" class="text-center p-6">
                                <button @click="startSmartScanner()" class="w-16 h-16 bg-accent-gradient text-white rounded-full flex items-center justify-center mx-auto mb-4 hover:scale-110 transition active:scale-95 shadow-lg">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </button>
                                <p class="text-[10px] font-bold text-theme-text-muted uppercase tracking-widest">Start Scanning</p>
                            </div>
                        </div>

                        <div class="text-center font-bold text-theme-text-muted/30 text-[10px] uppercase tracking-[0.3em]">OR</div>

                        <div>
                            <label class="block text-[10px] font-bold text-theme-text-muted mb-2 uppercase tracking-widest ml-2">Manual ISBN Entry</label>
                            <input type="text" x-model="selectedBook.isbn" @input.debounce.500ms="fetchBookData()" 
                                   placeholder="9780132350884..."
                                   class="w-full px-6 py-4 bg-theme-bg border border-theme-border rounded-2xl font-bold text-theme-text-primary focus:ring-4 focus:ring-amber/10 focus:outline-none placeholder:text-theme-text-muted/50 transition text-center tracking-widest">
                        </div>
                    </div>
                </div>

                <!-- Right: Preview & Add -->
                <div class="w-1/2 bg-theme-bg/30 p-10 flex flex-col">
                    <div class="flex-1 flex flex-col items-center justify-center text-center">
                        <template x-if="selectedBook.title">
                            <div class="space-y-6 animate-fade-in">
                                <!-- Preview Cover -->
                                <div class="w-32 aspect-[2/3] bg-theme-surface rounded-xl shadow-2xl mx-auto overflow-hidden ring-4 ring-theme-surface">
                                    <template x-if="selectedBook.cover_image">
                                        <img :src="selectedBook.cover_image" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBook.cover_image">
                                        <div class="w-full h-full flex items-center justify-center text-theme-text-muted/20">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    </template>
                                </div>

                                <div>
                                    <h4 class="text-xl font-bold text-theme-text-primary leading-tight mb-1" x-text="selectedBook.title"></h4>
                                    <p class="text-xs font-bold text-amber uppercase tracking-widest" x-text="selectedBook.author"></p>
                                </div>

                                <div class="bg-theme-surface p-4 rounded-2xl border border-theme-border inline-block mx-auto">
                                    <div class="text-[8px] font-bold text-theme-text-muted uppercase tracking-widest mb-1">Asset Match</div>
                                    <div class="text-xs font-bold text-theme-text-primary uppercase" x-text="'ISBN ' + selectedBook.isbn"></div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!selectedBook.title">
                            <div class="text-center opacity-20">
                                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <p class="text-xs font-bold uppercase tracking-widest text-theme-text-muted/40">Waiting for Input</p>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-3 pt-6 border-t border-theme-border">
                        <template x-if="selectedBook.title">
                            <div class="grid grid-cols-2 gap-3">
                                <button @click="addToInventory('Physical')" class="py-4 bg-charcoal text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-black transition shadow-lg active:scale-95">
                                    Add Physical
                                </button>
                                <button @click="addToInventory('Virtual')" class="py-4 bg-accent-gradient text-white rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:scale-105 transition shadow-lg active:scale-95 border border-amber/30">
                                    Add Digital
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </template>
    <!-- Delete Modal -->
    <template x-teleport="body">
        <div x-show="deleteModal" 
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-black/40 backdrop-blur-md"
             x-cloak
             @click.self="deleteModal = false">
        <div class="bg-theme-surface rounded-[2.5rem] w-full max-w-sm overflow-hidden shadow-2xl p-10 text-center border border-theme-border">
            <div class="w-20 h-20 bg-crimson/5 text-crimson rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <h3 class="font-sans text-3xl font-bold text-theme-text-primary mb-2">Delete Asset?</h3>
            <p class="text-theme-text-muted font-bold text-[10px] uppercase tracking-widest mb-8">This action is permanent and cannot be undone.</p>
            
            <div class="flex gap-4">
                <button @click="deleteModal = false" class="flex-1 py-4 bg-theme-bg border border-theme-border text-theme-text-muted rounded-2xl font-black uppercase tracking-widest hover:text-theme-text-primary transition text-[10px]">Cancel</button>
                <form :action="'/admin/books/' + selectedBook.id" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-4 bg-crimson text-white rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 transition shadow-lg shadow-crimson/20 text-[10px]">Confirm</button>
                </form>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
function createBookManager() {
    return {
        bookModal: false,
        deleteModal: false,
        smartCatalogModal: false,
        editMode: false,
        isScanning: false,
        search: '',
        typeFilter: 'ALL',
        statusFilter: 'ALL',
        selectedBook: {
            id: null,
            title: '',
            author: '',
            isbn: '',
            type: 'Physical',
            cover_image: '',
            stock: 1
        },

        html5QrCode: null,

        startScanner() {
            const reader = document.getElementById('qr-reader');
            reader.classList.remove('hidden');
            
            if (!this.html5QrCode) {
                this.html5QrCode = new Html5Qrcode("qr-reader");
            }

            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            this.html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
                this.selectedBook.isbn = decodedText;
                this.fetchBookData();
                this.stopScanner();
            }).catch(err => {
                console.error("Scanner failed", err);
                alert("Could not start camera. Please check permissions.");
            });
        },

        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                    document.getElementById('qr-reader').classList.add('hidden');
                });
            }
        },

        async fetchBookData() {
            if (!this.selectedBook.isbn || this.selectedBook.isbn.length < 10) return;

            try {
                const response = await fetch(`https://www.googleapis.com/books/v1/volumes?q=isbn:${this.selectedBook.isbn}`);
                const data = await response.json();
                
                if (data.totalItems > 0) {
                    const info = data.items[0].volumeInfo;
                    this.selectedBook.title = info.title || '';
                    this.selectedBook.author = info.authors ? info.authors.join(', ') : '';
                    this.selectedBook.cover_image = info.imageLinks ? info.imageLinks.thumbnail.replace('http:', 'https:') : '';
                }
            } catch (err) {
                console.error("Failed to fetch book data", err);
            }
        },

        openCreate() {
            this.editMode = false;
            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1 };
            this.bookModal = true;
            this.stopScanner();
        },

        openSmartCatalog() {
            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1 };
            this.smartCatalogModal = true;
        },

        closeSmartCatalog() {
            this.stopSmartScanner();
            this.smartCatalogModal = false;
        },

        startSmartScanner() {
            this.isScanning = true;
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            if (!this.html5QrCode) {
                this.html5QrCode = new Html5Qrcode("smart-reader");
            }

            this.html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
                this.selectedBook.isbn = decodedText;
                this.fetchBookData();
                this.stopSmartScanner();
            }).catch(err => {
                console.error("Scanner failed", err);
                this.isScanning = false;
            });
        },

        stopSmartScanner() {
            if (this.html5QrCode && this.isScanning) {
                this.html5QrCode.stop().then(() => {
                    this.isScanning = false;
                });
            }
        },

        async addToInventory(type) {
            this.selectedBook.type = type;
            
            // For Virtual books, we MUST have a PDF file, so open the manual modal instead
            if (type === 'Virtual') {
                this.smartCatalogModal = false;
                this.editMode = false;
                this.bookModal = true;
                return;
            }

            // Create a temporary form to submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.books.store") }}';
            form.enctype = 'multipart/form-data'; // Added for completeness, though smart catalog usually only sends text
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            Object.keys(this.selectedBook).forEach(key => {
                if (this.selectedBook[key] !== null) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = this.selectedBook[key];
                    form.appendChild(input);
                }
            });

            document.body.appendChild(form);
            form.submit();
        },

        openEdit(book) {
            this.editMode = true;
            this.selectedBook = { ...book };
            this.bookModal = true;
        },

        triggerDelete(book) {
            this.selectedBook = { ...book };
            this.deleteModal = true;
        },

        matchesSearch(title, author, type, isAvailable) {
            const matchesText = !this.search || 
                title.toLowerCase().includes(this.search.toLowerCase()) || 
                author.toLowerCase().includes(this.search.toLowerCase());
            
            const matchesType = this.typeFilter.toUpperCase() === 'ALL' || 
                                type.toUpperCase() === this.typeFilter.toUpperCase();
            
            let matchesStatus = true;
            if (this.statusFilter.toUpperCase() === 'AVAILABLE') matchesStatus = isAvailable;
            if (this.statusFilter.toUpperCase() === 'OUT OF STOCK') matchesStatus = !isAvailable;
            
            return matchesText && matchesType && matchesStatus;
        }
    };
}
</script>
@endpush