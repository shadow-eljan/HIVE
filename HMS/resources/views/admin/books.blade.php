@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Library Inventory</h1>
                <p class="text-gray-500 font-medium italic">Manage book catalog and track high-value physical holdings.</p>
            </div>
            <button class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95">
                + CATALOG NEW ASSET
            </button>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Advanced Filters -->
            <div class="p-8 bg-jack-grey/30 border-b border-gray-100">
                <div class="flex flex-wrap gap-6 items-center justify-between">
                    <div class="flex gap-4">
                        <select class="px-6 py-3 border-none bg-white rounded-xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm">
                            <option>ALL CATEGORIES</option>
                            <option>PROFESSIONAL DEV</option>
                            <option>ENGINEERING</option>
                            <option>DESIGN</option>
                        </select>
                        <select class="px-6 py-3 border-none bg-white rounded-xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm">
                            <option>STATUS: ALL</option>
                            <option>AVAILABLE</option>
                            <option>OUT OF STOCK</option>
                            <option>LOW STOCK</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-6">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Global Index: {{ $books->count() }} Assets</span>
                    </div>
                </div>
            </div>

            <!-- Enhanced Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-jack-grey/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset Details</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Classification</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Inventory Status</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Life-cycle Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($books as $book)
                        <tr class="hover:bg-jack-grey/30 transition group">
                            <td class="px-8 py-6">
                                <div class="font-black text-charcoal transition-colors group-hover:text-amber leading-tight">{{ $book->title }}</div>
                                <div class="text-[10px] font-extrabold text-gray-400 uppercase mt-1">{{ $book->author }}</div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-jack-grey text-gray-500 text-[9px] font-black uppercase rounded-full tracking-tighter">CENTRAL LIBRARY</span>
                            </td>
                            <td class="px-8 py-6">
                                @php
                                    $isLow = ($book->stock ?? 1) < 2;
                                @endphp
                                <span class="inline-flex items-center px-4 py-1.5 text-[9px] font-black rounded-full shadow-sm
                                    {{ $isLow ? 'bg-crimson text-white' : 'bg-green-500 text-white' }}">
                                    {{ $isLow ? 'LOW STOCK' : 'AVAILABLE' }}
                                </span>
                                <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-2">{{ $book->stock ?? 1 }}/{{ $book->stock ?? 1 }} COPIES IN SITU</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button class="p-3 bg-jack-grey text-gray-500 rounded-xl hover:bg-charcoal hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button class="p-3 bg-red-50 text-crimson rounded-xl hover:bg-crimson hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection