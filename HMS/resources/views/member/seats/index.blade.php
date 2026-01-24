@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Book a Seat</h1>
        <p class="mt-2 text-sm text-gray-600">Find a comfortable spot to work in our coworking space.</p>
    </div>

    @if($tables->isEmpty())
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
            <p class="text-gray-500 text-lg">No tables configured at the moment.</p>
        </div>
    @else
        <div class="space-y-8">
            @foreach($tables as $table)
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">
                            {{ $table->name ?? 'Table ' . $loop->iteration }}
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            @foreach($table->seats as $seat)
                                <div class="relative group">
                                    <div class="flex flex-col items-center p-4 bg-white border-2 {{ $seat->is_booked ? 'border-red-100 bg-red-50' : 'border-gray-200 hover:border-indigo-300' }} rounded-lg transition-all duration-200">
                                        
                                        <!-- Seat Icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-2 {{ $seat->is_booked ? 'text-red-400' : 'text-gray-400 group-hover:text-indigo-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                            <!-- Simple chair icon replacement since heroicons chair isn't default, using generic shape or just text -->
                                        </svg>
                                        <span class="text-sm font-medium text-gray-900">Seat {{ $seat->number ?? $loop->iteration }}</span>
                                        
                                        @if($seat->is_booked)
                                            <span class="mt-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                Booked
                                            </span>
                                        @else
                                            <form action="{{ route('member.book.seat', $seat) }}" method="POST" class="mt-3 w-full">
                                                @csrf
                                                <button type="submit" class="w-full inline-flex justify-center items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    Book
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if($table->seats->isEmpty())
                                <div class="col-span-full text-center text-sm text-gray-500 py-4">No seats defined for this table.</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
