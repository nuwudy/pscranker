@php
    $fbUrl = \App\Models\SiteSetting::get('social_facebook', '');
    $igUrl = \App\Models\SiteSetting::get('social_instagram', '');
    $ytUrl = \App\Models\SiteSetting::get('social_youtube', '');
    $waUrl = \App\Models\SiteSetting::get('social_whatsapp', 'https://wa.me/919495249224');
@endphp

{{-- Compact Floating Sticky Home, Learning & Support Bar (Elevated safely above Android/iOS bottom nav bars) --}}
<div class="pointer-events-none fixed sm:absolute inset-x-0 bottom-[64px] sm:bottom-3 z-30 flex justify-center px-3">
    <nav aria-label="Quick navigation and support"
         class="pointer-events-auto flex items-center justify-around gap-1 w-full max-w-[360px] px-2.5 py-1.5 rounded-full bg-slate-950/85 backdrop-blur-xl border border-white/15 shadow-[0_10px_30px_rgba(0,0,0,0.65)]">

        {{-- 1. Home (Homepage /) --}}
        <a href="{{ route('home') }}"
           title="Home"
           class="flex items-center justify-center w-9 h-9 rounded-full {{ request()->routeIs('home') ? 'bg-indigo-500 text-white shadow-md shadow-indigo-500/40' : 'text-white/85 hover:bg-white/15 hover:text-white' }} transition active:scale-90">
            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 10.5L12 3l9 7.5M5.25 9.75V20a.75.75 0 00.75.75h4.5v-5.25h3v5.25h4.5a.75.75 0 00.75-.75V9.75"/>
            </svg>
        </a>

        {{-- 2. Learning (/start App Hub) --}}
        <a href="{{ route('app.hub') }}"
           title="Learning"
           class="flex items-center justify-center w-9 h-9 rounded-full {{ request()->routeIs('app.hub') ? 'bg-indigo-500 text-white shadow-md shadow-indigo-500/40' : 'text-indigo-300 hover:bg-indigo-500/20 hover:text-white' }} transition active:scale-90">
            <svg class="w-[19px] h-[19px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l9-5-9-5-9 5 9 5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
            </svg>
        </a>

        {{-- 2. Facebook --}}
        <a href="{{ $fbUrl ?: 'javascript:void(0)' }}"
           @if($fbUrl) target="_blank" rel="noopener noreferrer" @else onclick="event.preventDefault()" @endif
           title="{{ $fbUrl ? 'Facebook' : 'Facebook (Coming soon)' }}"
           class="flex items-center justify-center w-9 h-9 rounded-full text-blue-400 hover:bg-blue-500/20 transition active:scale-90 {{ $fbUrl ? '' : 'opacity-70' }}">
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
            </svg>
        </a>

        {{-- 3. Instagram --}}
        <a href="{{ $igUrl ?: 'javascript:void(0)' }}"
           @if($igUrl) target="_blank" rel="noopener noreferrer" @else onclick="event.preventDefault()" @endif
           title="{{ $igUrl ? 'Instagram' : 'Instagram (Coming soon)' }}"
           class="flex items-center justify-center w-9 h-9 rounded-full text-pink-400 hover:bg-pink-500/20 transition active:scale-90 {{ $igUrl ? '' : 'opacity-70' }}">
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
            </svg>
        </a>

        {{-- 4. YouTube --}}
        <a href="{{ $ytUrl ?: 'javascript:void(0)' }}"
           @if($ytUrl) target="_blank" rel="noopener noreferrer" @else onclick="event.preventDefault()" @endif
           title="{{ $ytUrl ? 'YouTube' : 'YouTube (Coming soon)' }}"
           class="flex items-center justify-center w-9 h-9 rounded-full text-red-400 hover:bg-red-500/20 transition active:scale-90 {{ $ytUrl ? '' : 'opacity-70' }}">
            <svg class="w-[19px] h-[19px]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
            </svg>
        </a>

        {{-- 5. WhatsApp Support --}}
        <a href="{{ $waUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           title="WhatsApp Support"
           class="flex items-center justify-center w-9 h-9 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-emerald-300 hover:bg-emerald-500/35 transition active:scale-90">
            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.99L0 24l6.22-1.63a11.9 11.9 0 005.84 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.19-1.24-6.19-3.51-8.42zM12.07 21.84h-.01a9.9 9.9 0 01-5.05-1.38l-.36-.22-3.69.97.99-3.6-.24-.37a9.89 9.89 0 01-1.52-5.28c0-5.47 4.45-9.92 9.93-9.92 2.65 0 5.14 1.03 7.01 2.91a9.86 9.86 0 012.9 7.01c0 5.47-4.45 9.88-9.96 9.88zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
            </svg>
        </a>

    </nav>
</div>
