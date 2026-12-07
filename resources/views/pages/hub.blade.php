<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PSCRanker — Menu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Noto+Sans+Malayalam:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html, body {
            font-family: 'Plus Jakarta Sans', 'Noto Sans Malayalam', sans-serif;
            overscroll-behavior: none;
            -webkit-tap-highlight-color: transparent;
        }
    </style>
</head>
<body class="bg-black text-white antialiased h-[100dvh] w-screen overflow-hidden flex items-center justify-center sm:bg-gradient-to-br sm:from-slate-950 sm:via-slate-900 sm:to-indigo-950"
      x-data="{ reviewsOpen: false }">

    {{-- Single-Screen App Hub --}}
    <main class="relative w-full h-full sm:w-[430px] sm:h-[92dvh] sm:max-h-[860px] sm:rounded-[32px] sm:shadow-[0_25px_70px_-15px_rgba(0,0,0,0.85)] sm:border sm:border-white/15 overflow-hidden bg-gradient-to-b from-slate-950 via-indigo-950/60 to-slate-950 flex flex-col justify-between">

        {{-- Subtle Ambient Glow --}}
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-indigo-600/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-blue-600/20 blur-3xl"></div>

        {{-- ========================================================= --}}
        {{-- TOP BAR: TWO BUTTONS (LOGIN & REGISTER)                   --}}
        {{-- ========================================================= --}}
        <header class="relative z-20 pt-[calc(1.25rem+env(safe-area-inset-top,0px))] px-5 flex items-center justify-center gap-3">
            @guest
                <a href="{{ route('login') }}"
                   class="flex-1 py-3 rounded-2xl bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/15 text-white text-sm font-extrabold text-center tracking-wide transition active:scale-95">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="flex-1 py-3 rounded-2xl bg-white hover:bg-slate-100 text-slate-950 text-sm font-extrabold text-center tracking-wide shadow-lg shadow-black/25 transition active:scale-95">
                    Register
                </a>
            @else
                <a href="{{ route('account') }}"
                   class="flex-1 py-3 rounded-2xl bg-white/12 hover:bg-white/20 backdrop-blur-md border border-white/15 text-white text-sm font-extrabold text-center tracking-wide transition active:scale-95">
                    My Account
                </a>
                <a href="{{ route('logout') }}"
                   class="flex-1 py-3 rounded-2xl bg-rose-500/20 hover:bg-rose-500/30 backdrop-blur-md border border-rose-400/30 text-rose-100 text-sm font-extrabold text-center tracking-wide transition active:scale-95">
                    Logout
                </a>
            @endguest
        </header>

        {{-- ========================================================= --}}
        {{-- CENTER APP-LIKE ICON GRID (4 ICONS ON SINGLE SCREEN)      --}}
        {{-- ========================================================= --}}
        <section class="relative z-20 flex-1 flex flex-col items-center justify-center px-6">
            <div class="w-full max-w-[340px] grid grid-cols-2 gap-4">

                {{-- 1. Classes --}}
                <a href="{{ route('learner.pscm.index') }}"
                   class="aspect-square rounded-3xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl border border-white/12 shadow-xl flex flex-col items-center justify-center gap-3.5 transition active:scale-95 group">
                    <span class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 shadow-lg shadow-indigo-500/30 flex items-center justify-center text-white group-hover:scale-105 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </span>
                    <span class="text-sm font-extrabold text-white tracking-wide">Classes</span>
                </a>

                {{-- 2. Points --}}
                <a href="{{ route('leaderboard') }}"
                   class="aspect-square rounded-3xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl border border-white/12 shadow-xl flex flex-col items-center justify-center gap-3.5 transition active:scale-95 group">
                    <span class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 shadow-lg shadow-amber-500/30 flex items-center justify-center text-slate-950 group-hover:scale-105 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </span>
                    <span class="text-sm font-extrabold text-white tracking-wide">Points</span>
                </a>

                {{-- 3. Reviews --}}
                <button type="button"
                        @click="reviewsOpen = true"
                        class="aspect-square rounded-3xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl border border-white/12 shadow-xl flex flex-col items-center justify-center gap-3.5 transition active:scale-95 group cursor-pointer">
                    <span class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-600 shadow-lg shadow-emerald-500/30 flex items-center justify-center text-white group-hover:scale-105 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </span>
                    <span class="text-sm font-extrabold text-white tracking-wide">Reviews</span>
                </button>

                {{-- 4. Profile --}}
                <a href="{{ auth()->check() ? route('account') : route('login') }}"
                   class="aspect-square rounded-3xl bg-white/[0.06] hover:bg-white/[0.11] backdrop-blur-xl border border-white/12 shadow-xl flex flex-col items-center justify-center gap-3.5 transition active:scale-95 group">
                    <span class="w-16 h-16 rounded-2xl bg-gradient-to-br from-sky-400 to-cyan-600 shadow-lg shadow-sky-500/30 flex items-center justify-center text-white group-hover:scale-105 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <span class="text-sm font-extrabold text-white tracking-wide">Profile</span>
                </a>

            </div>
        </section>

        {{-- Bottom Spacer above Sticky Bar --}}
        <div class="h-[116px] sm:h-16"></div>

        {{-- Floating Sticky Home & Support Bar --}}
        <x-app-bottom-bar />

        {{-- ========================================================= --}}
        {{-- SLIDE-UP REVIEWS SHEET                                    --}}
        {{-- ========================================================= --}}
        <div x-show="reviewsOpen"
             x-transition.opacity
             @click.self="reviewsOpen = false"
             class="absolute inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-end"
             style="display: none;">
            <div x-show="reviewsOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-y-full"
                 x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-y-0"
                 x-transition:leave-end="translate-y-full"
                 class="w-full bg-slate-900 border-t border-white/15 rounded-t-3xl px-5 pt-4 pb-24 sm:pb-6 max-h-[82dvh] flex flex-col">
                <div class="w-10 h-1 rounded-full bg-white/20 mx-auto mb-3.5 shrink-0"></div>
                <div class="flex items-center justify-between mb-4 shrink-0">
                    <h2 class="text-base font-extrabold text-white">⭐ Student Reviews</h2>
                    <button @click="reviewsOpen = false"
                            class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white text-xs">
                        ✕
                    </button>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto space-y-3">
                    <div class="p-3.5 rounded-2xl bg-white/[0.06] border border-white/10">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-extrabold text-white">Anjali K. • LDC Aspirant</span>
                            <span class="text-amber-400 text-xs">★★★★★</span>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Reels പോലെ swipe ചെയ്ത് പഠിക്കാൻ വളരെ എളുപ്പമാണ്. OMR test-ലെ negative marking practice കൊണ്ട് എന്റെ accuracy ഒരുപാട് കൂടി!
                        </p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/[0.06] border border-white/10">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-extrabold text-white">Rahul M. • Degree Prelims</span>
                            <span class="text-amber-400 text-xs">★★★★★</span>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Daily bus യാത്രയിൽ 3-4 units എളുപ്പത്തിൽ തീർക്കാൻ പറ്റുന്നു. Short SCERT facts + 4 MCQs format is super effective.
                        </p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/[0.06] border border-white/10">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-extrabold text-white">Meera S. • Secretariat Asst</span>
                            <span class="text-amber-400 text-xs">★★★★★</span>
                        </div>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            No boring long PDFs! One topic, quick facts, instant MCQs and OMR score. Best PSC micro-learning app.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
