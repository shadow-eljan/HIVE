@extends('layouts.app')

@section('content')
<div class="min-h-[60vh] flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-xl shadow-indigo-100 overflow-hidden sm:rounded-lg border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Welcome Back</h2>
            <p class="text-gray-600 mt-2">Please sign in to continue</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email (Placeholder)</label>
                <input id="email" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2 px-3 border" type="email" name="email" required autofocus />
            </div>

            <div>
                 <label for="password" class="block text-sm font-medium text-gray-700">Password (Placeholder)</label>
                <input id="password" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2 px-3 border" type="password" name="password" required />
            </div>

            <div class="flex items-center justify-end mt-4">
                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Log in
                </button>
            </div>
            
            <div class="mt-6 text-center text-sm text-gray-500">
                <p>Authentication to be implemented via Google Auth 2.0</p>
            </div>
        </form>
    </div>
</div>
@endsection
