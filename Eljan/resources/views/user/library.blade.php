@extends('layouts.user')

@section('title', 'Library Catalog - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-charcoal mb-2">Library Catalog</h1>
                <p class="text-gray-600">Browse, request books, and track physical holdings status.</p>
            </div>
            <div class="relative">
                <input type="text" 
                       placeholder="Search books..."
                       class="w-72 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute right-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Book Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'ENGINEERING', 'status' => 'IN LIBRARY', 'available' => true],
                ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'ENGINEERING', 'status' => 'BORROWED', 'available' => false],
                ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'ENGINEERING', 'status' => 'IN LIBRARY', 'available' => true],
                ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'ENGINEERING', 'status' => 'IN LIBRARY', 'available' => true],
            ] as $book)
            <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition">
                <!-- Book Cover -->
                <div class="h-56 bg-gray-100 flex items-center justify-center">
                    <span class="text-4xl text-gray-400">Book Cover</span>
                </div>

                <!-- Book Details -->
                <div class="p-4">
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">{{ $book['category'] }}</div>
                    <h3 class="font-bold text-charcoal mb-1 line-clamp-2">{{ $book['title'] }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ $book['author'] }}</p>

                    <!-- Status Badge -->
                    @if($book['available'])
                        <div class="mb-3">
                            <span class="inline-block w-full text-center px-3 py-2 text-sm font-semibold bg-green-100 text-green-700 rounded-lg">
                                {{ $book['status'] }}
                            </span>
                        </div>
                        <button class="w-full py-2.5 border-2 border-charcoal text-charcoal rounded-lg text-sm font-semibold hover:bg-charcoal hover:text-white transition">
                            Request Borrow
                        </button>
                    @else
                        <div class="mb-3">
                            <span class="inline-block w-full text-center px-3 py-2 text-sm font-semibold bg-red-100 text-red-700 rounded-lg">
                                {{ $book['status'] }}
                            </span>
                        </div>
                        <button class="w-full py-2.5 border-2 border-gray-300 text-gray-400 rounded-lg text-sm font-semibold cursor-not-allowed" disabled>
                            Request Borrow
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection