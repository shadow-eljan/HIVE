@extends('layouts.app')

@section('header_title', 'Book a Workspace')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-slate-900">Workspace Selection</h1>
        <p class="mt-2 text-slate-600">Find the perfect spot for your productivity today.</p>
    </div>

    @if($tables->isEmpty())
        <div class="bg-white overflow-hidden shadow-sm rounded-3xl p-12 text-center border border-slate-100">
            <div class="text-4xl mb-4">🏜️</div>
            <p class="text-slate-500 text-lg font-medium">No coworking tables have been configured yet.</p>
        </div>
    @else
        <div class="space-y-12">
            @foreach($tables as $table)
                <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-100">
                    <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white shadow-sm rounded-xl flex items-center justify-center text-lg border border-slate-100">🏢</div>
                            <h3 class="text-xl font-bold text-slate-900 uppercase tracking-tight">
                                {{ $table->table_number }}
                            </h3>
                        </div>
                        <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase">Main Hall</span>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                            @foreach($table->seats as $seat)
                                <div class="relative group">
                                    <div class="flex flex-col items-center p-6 bg-white border-2 rounded-2xl transition-all duration-300 {{ $seat->is_booked ? 'border-red-50 bg-red-50/30 cursor-not-allowed opacity-75' : 'border-slate-100 hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-500/10 cursor-pointer' }}">
                                        
                                        <!-- Seat Visual -->
                                        <div class="mb-3 relative">
                                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl {{ $seat->is_booked ? 'bg-red-100 text-red-500' : 'bg-slate-50 text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300' }}">
                                                🪑
                                            </div>
                                            @if(!$seat->is_booked)
                                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
                                            @endif
                                        </div>

                                        <span class="text-xs font-bold uppercase tracking-widest {{ $seat->is_booked ? 'text-red-400' : 'text-slate-900' }}">
                                           Seat {{ $seat->seat_number }}
                                        </span>
                                        
                                        @if($seat->is_booked)
                                            <span class="mt-3 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter bg-red-100 text-red-600">
                                                Occupied
                                            </span>
                                        @else
                                            <form action="{{ route('member.book.seat', $seat) }}" method="POST" class="mt-4 w-full">
                                                @csrf
                                                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-xs font-bold uppercase tracking-widest rounded-xl text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white focus:outline-none transition-all duration-300">
                                                    Book Now
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

