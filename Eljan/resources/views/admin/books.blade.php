@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-charcoal mb-2">Library Inventory</h1>
                <p class="text-gray-600">Manage book catalog and track physical holdings</p>
            </div>
            <button class="px-4 py-2 bg-charcoal text-white rounded-lg text-sm font-medium hover:bg-opacity-90 transition">
                + ADD NEW BOOK
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <!-- Filters -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex flex-wrap gap-4 items-center justify-between">
                    <div class="flex gap-3">
                        <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>ALL CATEGORIES</option>
                            <option>PROFESSIONAL DEV</option>
                            <option>ENGINEERING</option>
                            <option>DESIGN</option>
                        </select>
                        <select class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>STATUS: ALL</option>
                            <option>AVAILABLE</option>
                            <option>OUT OF STOCK</option>
                            <option>LOW STOCK</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="text-sm text-blue-600 font-medium hover:underline">REVIEW</button>
                        <span class="text-sm text-gray-500">Showing 452 items total</span>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Book Details</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Inventory Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach([
                            ['title' => 'Clean Code', 'author' => 'Robert Martin', 'category' => 'PROFESSIONAL DEV', 'status' => 'AVAILABLE', 'copies' => '5/5 COPIES LEFT', 'color' => 'green'],
                            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'category' => 'PROFESSIONAL DEV', 'status' => 'OUT OF STOCK', 'copies' => '0/2 COPIES LEFT', 'color' => 'red'],
                            ['title' => 'Clean Code', 'author' => 'Robert Martin', 'category' => 'PROFESSIONAL DEV', 'status' => 'AVAILABLE', 'copies' => '4/5 COPIES LEFT', 'color' => 'green'],
                            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'category' => 'PROFESSIONAL DEV', 'status' => 'LOW STOCK', 'copies' => '1/5 COPIES LEFT', 'color' => 'amber'],
                        ] as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-charcoal">{{ $book['title'] }}</div>
                                <div class="text-xs text-gray-500">{{ $book['author'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs text-gray-600 font-medium">{{ $book['category'] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                                    {{ $book['color'] == 'green' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $book['color'] == 'red' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $book['color'] == 'amber' ? 'bg-amber-100 text-amber-800' : '' }}">
                                    {{ $book['status'] }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">{{ $book['copies'] }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-3">
                                    <button class="text-sm text-charcoal font-medium hover:underline">EDIT</button>
                                    <button class="text-sm text-crimson font-medium hover:underline">DELETE</button>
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