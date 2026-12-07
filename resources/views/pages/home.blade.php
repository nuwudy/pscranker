<!DOCTYPE html>
<html lang="ml" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>PSCRanker — PSC റാങ്ക് ലിസ്റ്റുകൾ ഓരോന്നായി കീഴടക്കൂ</title>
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

    {{-- Single-Screen App Frame (Full-bleed on mobile, 9:16 stage on desktop) --}}
    <main class="relative w-full h-full sm:w-[430px] sm:h-[92dvh] sm:max-h-[860px] sm:rounded-[32px] sm:shadow-[0_25px_70px_-15px_rgba(0,0,0,0.85)] sm:border sm:border-white/15 overflow-hidden bg-gradient-to-b from-slate-950 via-indigo-950 to-slate-950 flex flex-col justify-between">

        {{-- ========================================================= --}}
        {{-- VERTICAL VIDEO HERO BACKGROUND (9:16 FULL-BLEED)          --}}
        {{-- Drop your vertical video at: public/videos/hero.mp4       --}}
        {{-- ========================================================= --}}
        <video class="absolute inset-0 w-full h-full object-cover z-0"
               autoplay
               muted
               loop
               playsinline
               preload="auto">
            <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
        </video>

        {{-- Cinematic Dark Gradient Scrim for Crisp Readability --}}
        <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-b from-black/65 via-black/30 to-black/85"></div>

        {{-- ========================================================= --}}
        {{-- TOP BAR: TWO BUTTONS (LOGIN & REGISTER)                   --}}
        {{-- ========================================================= --}}
        <header class="relative z-20 pt-[calc(1rem+env(safe-area-inset-top,0px))] px-5 flex items-center justify-end gap-2.5">
            @guest
                <a href="{{ route('login') }}"
                   class="px-5 py-2.5 rounded-full bg-white/12 hover:bg-white/20 backdrop-blur-md border border-white/20 text-white text-xs font-extrabold tracking-wide transition active:scale-95">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-5 py-2.5 rounded-full bg-white hover:bg-slate-100 text-slate-950 text-xs font-extrabold tracking-wide shadow-lg shadow-black/25 transition active:scale-95">
                    Register
                </a>
            @else
                <a href="{{ route('account') }}"
                   class="px-5 py-2.5 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/20 text-white text-xs font-extrabold tracking-wide transition active:scale-95">
                    My Account
                </a>
                <a href="{{ route('logout') }}"
                   class="px-4 py-2.5 rounded-full bg-rose-500/20 hover:bg-rose-500/30 backdrop-blur-md border border-rose-400/30 text-rose-100 text-xs font-extrabold tracking-wide transition active:scale-95">
                    Logout
                </a>
            @endguest
        </header>

        {{-- ========================================================= --}}
        {{-- HERO CENTER: HEADLINE + START NOW BUTTON                  --}}
        {{-- ========================================================= --}}
        <section class="relative z-20 flex-1 flex flex-col items-center justify-end text-center px-6 pb-8">
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-white leading-[1.35] tracking-tight drop-shadow-[0_4px_18px_rgba(0,0,0,0.75)] mb-6 max-w-sm">
                PSC റാങ്ക് ലിസ്റ്റുകൾ ഓരോന്നായി കീഴടക്കൂ
            </h1>

            <a href="{{ route('learner.pscm.continue') }}"
               class="w-full max-w-[260px] py-4 px-8 rounded-full bg-gradient-to-r from-[#0052FF] via-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-base tracking-wide shadow-[0_12px_32px_rgba(0,82,255,0.45)] border border-white/25 flex items-center justify-center gap-2 transition active:scale-95">
                <span>Start now</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </section>

        {{-- ========================================================= --}}
        {{-- BOTTOM APP-LIKE ICON DOCK (4 ICONS ON SINGLE SCREEN)      --}}
        {{-- ========================================================= --}}
        <nav class="relative z-20 px-4 pb-[calc(1rem+env(safe-area-inset-bottom,10px))] pt-2">
            <div class="grid grid-cols-4 gap-2 bg-black/55 backdrop-blur-xl border border-white/15 rounded-3xl p-2 shadow-2xl">

                {{-- 1. Classes --}}
                <a href="{{ route('learner.pscm.index') }}"
                   class="flex flex-col items-center justify-center gap-1.5 py-2.5 rounded-2xl hover:bg-white/10 transition active:scale-95">
                    <span class="w-11 h-11 rounded-2xl bg-indigo-500/25 border border-indigo-400/35 flex items-center justify-center text-indigo-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </span>
                    <span class="text-[11px] font-bold text-white/90">Classes</span>
                </a>

                {{-- 2. Points --}}
                <a href="{{ route('leaderboard') }}"
                   class="flex flex-col items-center justify-center gap-1.5 py-2.5 rounded-2xl hover:bg-white/10 transition active:scale-95">
                    <span class="w-11 h-11 rounded-2xl bg-amber-500/25 border border-amber-400/35 flex items-center justify-center text-amber-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </span>
                    <span class="text-[11px] font-bold text-white/90">Points</span>
                </a>

                {{-- 3. Reviews --}}
                <button type="button"
                        @click="reviewsOpen = true"
                        class="flex flex-col items-center justify-center gap-1.5 py-2.5 rounded-2xl hover:bg-white/10 transition active:scale-95 cursor-pointer">
                    <span class="w-11 h-11 rounded-2xl bg-emerald-500/25 border border-emerald-400/35 flex items-center justify-center text-emerald-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </span>
                    <span class="text-[11px] font-bold text-white/90">Reviews</span>
                </button>

                {{-- 4. Profile --}}
                <a href="{{ auth()->check() ? route('account') : route('login') }}"
                   class="flex flex-col items-center justify-center gap-1.5 py-2.5 rounded-2xl hover:bg-white/10 transition active:scale-95">
                    <span class="w-11 h-11 rounded-2xl bg-sky-500/25 border border-sky-400/35 flex items-center justify-center text-sky-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <span class="text-[11px] font-bold text-white/90">Profile</span>
                </a>

            </div>
        </nav>

        {{-- ========================================================= --}}
        {{-- SLIDE-UP REVIEWS SHEET                                    --}}
        {{-- ========================================================= --}}
        <div x-show="reviewsOpen"
             x-transition.opacity
             @click.self="reviewsOpen = false"
             class="absolute inset-0 z-40 bg-black/70 backdrop-blur-xs flex items-end"
             style="display: none;">
            <div x-show="reviewsOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="translate-y-full"
                 x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="translate-y-0"
                 x-transition:leave-end="translate-y-full"
                 class="w-full bg-slate-900 border-t border-white/15 rounded-t-3xl px-5 pt-4 pb-[calc(1.5rem+env(safe-area-inset-bottom,14px))] max-h-[75dvh] flex flex-col">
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
