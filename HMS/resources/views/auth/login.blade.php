@extends('layouts.app')

@section('title', 'Sign In – HMS Platform')

@push('styles')
<style>
    /* ── Fade-in animation ── */
    @keyframes hms-fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0);    }
    }
    .hms-fade-in {
        animation: hms-fadeUp .5s cubic-bezier(.4, 0, .2, 1);
    }
</style>
@endpush

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#FBFBFD] via-[#F5F5F7] to-[#FBFBFD] py-12 px-4 sm:px-6">

    <div class="w-full max-w-[440px]">

        {{-- ─── Card shell ─── --}}
        <div class="relative bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-200/60 shadow-[0_8px_32px_rgba(51,51,51,0.08),0_2px_8px_rgba(51,51,51,0.04)] overflow-hidden hms-fade-in">

            {{-- Crimson accent stripe — top brand signal --}}
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-crimson via-amber to-crimson"></div>

            <div class="px-8 pt-10 pb-9">

                {{-- Logo + Title block --}}
                <div class="text-center mb-8">

                    {{-- Hive Logo --}}
                    <div class="mx-auto mb-6 flex justify-center">
                        <img src="{{ asset('images/hive_logo.png') }}" alt="Hive Logo" class="h-20 w-auto object-contain drop-shadow-lg">
                    </div>

                    {{-- H1 — Heading --}}
                    <h1 class="text-[2rem] font-semibold text-charcoal leading-tight tracking-tight mb-2">
                        Welcome back
                    </h1>

                    {{-- Sub — smallest muted copy --}}
                    <p class="text-[0.95rem] text-charcoal/60 leading-relaxed">
                        Sign in to access your workspace
                    </p>
                </div>

                {{-- Preservation: Domain Restriction Alert --}}
                <div class="bg-amber/10 border border-amber/30 p-4 rounded-2xl flex items-center gap-3 text-left mb-8 hms-fade-in" style="animation-delay: 0.1s;">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p class="text-[11px] text-amber-800 font-bold uppercase tracking-tight leading-relaxed">
                        Notice: Access restricted to <span class="text-charcoal underline">@cps.edu.np</span> or <span class="text-charcoal underline">@techspire.edu.np</span> emails only.
                    </p>
                </div>

                {{-- Preservation: Error Handling --}}
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-xl hms-fade-in">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-bold text-red-700 uppercase tracking-tight">
                                    {{ $errors->first() }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Google Sign-In button (primary action) --}}
                <a
                    href="{{ route('google.login') }}"
                    class="w-full flex items-center justify-center gap-3 px-5 py-3.5 bg-white border-2 border-gray-200 rounded-xl
                           text-[0.95rem] font-medium text-charcoal
                           transition-all duration-300 ease-out
                           hover:border-gray-300 hover:shadow-[0_8px_24px_rgba(51,51,51,0.12)] hover:-translate-y-0.5
                           active:translate-y-0 active:shadow-none
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-amber focus-visible:ring-offset-2"
                >
                    {{-- Official Google G --}}
                    <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Continue with Google
                </a>

                {{-- OR divider --}}
                <div class="flex items-center gap-4 my-6">
                    <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                    <span class="text-[0.75rem] font-medium text-charcoal/40 uppercase tracking-wider">or</span>
                    <div class="flex-1 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent"></div>
                </div>

                {{-- Email fallback --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            autocomplete="email"
                            required
                            placeholder="Email address"
                            class="w-full px-4 py-3.5 text-[0.95rem] text-charcoal bg-white/80 border-2 border-gray-200 rounded-xl
                                   placeholder-charcoal/40
                                   transition-all duration-200
                                   focus:border-amber focus:bg-white focus:shadow-[0_0_0_3px_rgba(255,193,7,0.10)] focus:outline-none
                                   hover:border-gray-300"
                        >
                    </div>

                    <div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            placeholder="Password"
                            class="w-full px-4 py-3.5 text-[0.95rem] text-charcoal bg-white/80 border-2 border-gray-200 rounded-xl
                                   placeholder-charcoal/40
                                   transition-all duration-200
                                   focus:border-amber focus:bg-white focus:shadow-[0_0_0_3px_rgba(255,193,7,0.10)] focus:outline-none
                                   hover:border-gray-300"
                        >
                    </div>

                    {{-- Primary action button --}}
                    <button
                        type="submit"
                        class="w-full px-5 py-4 bg-gradient-to-r from-crimson to-crimson/90 text-white rounded-xl
                               text-[0.95rem] font-semibold
                               transition-all duration-300 ease-out
                               hover:from-crimson/90 hover:to-crimson hover:shadow-[0_8px_24px_rgba(220,20,60,0.30)] hover:-translate-y-0.5
                               active:translate-y-0 active:shadow-none
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson focus-visible:ring-offset-2"
                    >
                        Sign In
                    </button>
                </form>

                {{-- Footer --}}
                <p class="mt-8 text-center text-[0.75rem] font-medium uppercase tracking-wider text-charcoal/40">
                    Secured by <span class="text-amber font-semibold">Google OAuth 2.0</span>
                </p>
            </div>

        </div>{{-- /card --}}
    </div>{{-- /max-w --}}
</div>{{-- /page --}}

@endsection
