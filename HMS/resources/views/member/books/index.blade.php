@extends('layouts.app')

@section('header_title', 'Library Collection')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Explore Library</h1>
            <p class="mt-2 text-slate-600">Discover your next great read from our curated collection.</p>
        </div>
        <div class="hidden md:block">
            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-4 py-2 rounded-full uppercase tracking-widest">
                {{ $books->count() }} Books Available
            </span>
        </div>
    </div>

    @if($books->isEmpty())
        <div class="bg-white overflow-hidden shadow-sm rounded-3xl p-12 text-center border border-slate-100">
            <div class="text-4xl mb-4">📚</div>
            <p class="text-slate-500 text-lg font-medium">The library shelves are currently empty.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($books as $book)
                <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-100 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-300 group">
                    <div class="p-8">
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-500">
                                📖
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-green-100 text-green-700">
                                Available
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-slate-900 leading-snug mb-2 group-hover:text-indigo-600 transition-colors">{{ $book->title }}</h3>
                        <p class="text-sm font-medium text-slate-400 mb-6">by <span class="text-slate-600">{{ $book->author }}</span></p>
                        
                        <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-[10px]">👤</div>
                                <div class="w-8 h-8 rounded-full border-2 border-white bg-indigo-50 flex items-center justify-center text-[10px] text-indigo-500 font-bold">+5</div>
                            </div>
                            
                            <form action="{{ route('member.book.book', $book) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-6 py-2.5 border border-transparent text-xs font-black uppercase tracking-widest rounded-xl text-white bg-slate-900 hover:bg-indigo-600 focus:outline-none transition-all duration-300 shadow-lg shadow-slate-200 hover:shadow-indigo-200">
                                    Book Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
