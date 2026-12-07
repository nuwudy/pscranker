<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Classes — PSCRanker Micro-Learning</title>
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-black text-white antialiased h-[100dvh] w-screen overflow-hidden flex items-center justify-center sm:bg-gradient-to-br sm:from-slate-950 sm:via-slate-900 sm:to-indigo-950">

    @php
        $categoryStyles = [
            'GK'              => ['icon' => '🌍', 'bg' => 'from-indigo-600/30 to-blue-600/20',     'border' => 'border-indigo-400/30',  'badge' => 'bg-indigo-500/25 text-indigo-200'],
            'History'         => ['icon' => '🏛️', 'bg' => 'from-amber-600/30 to-orange-600/20',    'border' => 'border-amber-400/30',   'badge' => 'bg-amber-500/25 text-amber-200'],
            'Geography'       => ['icon' => '🗺️', 'bg' => 'from-emerald-600/30 to-teal-600/20',    'border' => 'border-emerald-400/30', 'badge' => 'bg-emerald-500/25 text-emerald-200'],
            'English'         => ['icon' => '📘', 'bg' => 'from-sky-600/30 to-cyan-600/20',        'border' => 'border-sky-400/30',     'badge' => 'bg-sky-500/25 text-sky-200'],
            'Malayalam'       => ['icon' => '🌴', 'bg' => 'from-lime-600/30 to-green-600/20',      'border' => 'border-lime-400/30',    'badge' => 'bg-lime-500/25 text-lime-200'],
            'Constitution'    => ['icon' => '⚖️', 'bg' => 'from-purple-600/30 to-fuchsia-600/20',  'border' => 'border-purple-400/30',  'badge' => 'bg-purple-500/25 text-purple-200'],
            'Science'         => ['icon' => '🔬', 'bg' => 'from-cyan-600/30 to-teal-600/20',       'border' => 'border-cyan-400/30',    'badge' => 'bg-cyan-500/25 text-cyan-200'],
            'Maths'           => ['icon' => '🧮', 'bg' => 'from-rose-600/30 to-pink-600/20',       'border' => 'border-rose-400/30',    'badge' => 'bg-rose-500/25 text-rose-200'],
            'Current Affairs' => ['icon' => '⚡', 'bg' => 'from-yellow-600/30 to-amber-600/20',    'border' => 'border-yellow-400/30',  'badge' => 'bg-yellow-500/25 text-yellow-200'],
        ];
    @endphp

    {{-- Single-Stage Mobile App Container --}}
    <main class="relative w-full h-full sm:w-[430px] sm:h-[92dvh] sm:max-h-[860px] sm:rounded-[32px] sm:shadow-[0_25px_70px_-15px_rgba(0,0,0,0.85)] sm:border sm:border-white/15 overflow-hidden bg-gradient-to-b from-slate-950 via-indigo-950/40 to-slate-950 flex flex-col">

        {{-- Top Bar --}}
        <header class="shrink-0 pt-[calc(1rem+env(safe-area-inset-top,0px))] pb-3 px-4 flex items-center justify-between gap-2 border-b border-white/10 bg-slate-950/80 backdrop-blur-md z-20">
            <a href="{{ route('app.hub') }}"
               title="Learning Hub"
               class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-indigo-500/25 hover:bg-indigo-500/40 border border-indigo-400/35 text-indigo-200 transition active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </a>

            <h1 class="text-sm font-extrabold text-white tracking-wide">Classes</h1>

            <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-[11px] font-extrabold">
                {{ $totalUnits }} Units
            </span>
        </header>

        {{-- Optional Flash Notice --}}
        @if(session('info'))
            <div class="mx-4 mt-3 px-3.5 py-2.5 rounded-2xl bg-amber-500/20 border border-amber-400/30 text-amber-200 text-xs font-bold text-center">
                {{ session('info') }}
            </div>
        @endif

        {{-- Stacked Ribbons Scroll Area --}}
        <div class="flex-1 overflow-y-auto no-scrollbar px-4 pt-4 pb-24 sm:pb-8 space-y-2.5">

            {{-- ========================================================= --}}
            {{-- TOP RESERVED RIBBON: FIRST UNIT / CONTINUE LESSON         --}}
            {{-- ========================================================= --}}
            @if(isset($continueSession) && $continueSession)
                <a href="{{ route('learner.pscm.continue') }}"
                   class="group relative block w-full rounded-2xl p-4 bg-gradient-to-r from-[#0052FF] via-indigo-600 to-violet-600 border border-white/25 shadow-xl shadow-blue-600/25 overflow-hidden transition active:scale-[0.98]">
                    <div class="pointer-events-none absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/15 blur-2xl"></div>

                    <div class="relative z-10 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur-sm border border-white/25 flex items-center justify-center text-xl shrink-0">
                                {{ $hasProgressed ? '🔥' : '⚡' }}
                            </span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 mb-0.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse shrink-0"></span>
                                    <span class="text-[10px] font-black uppercase tracking-wider text-blue-100">
                                        {{ $hasProgressed ? "Continue Lesson • Unit #{$continueUnitNumber}" : 'Start First Unit • Unit #1' }}
                                    </span>
                                </div>
                                <div class="text-sm font-extrabold text-white truncate">
                                    {{ $continueSession->title }}
                                </div>
                            </div>
                        </div>

                        <span class="shrink-0 w-9 h-9 rounded-full bg-white text-indigo-700 flex items-center justify-center font-black shadow-md group-hover:translate-x-0.5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.75" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
            @endif

            {{-- Section Divider Label --}}
            <div class="pt-2 pb-0.5 px-1 flex items-center justify-between">
                <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">Subjects</span>
                <span class="text-[10px] font-semibold text-slate-500">Tap to start Reels</span>
            </div>

            {{-- ========================================================= --}}
            {{-- VERTICALLY STACKED CUTE CATEGORY RIBBONS                  --}}
            {{-- ========================================================= --}}
            @foreach($categories as $key => $label)
                @php
                    $count = (int) ($categoryCounts[$key] ?? 0);
                    $style = $categoryStyles[$key] ?? ['icon' => '📚', 'bg' => 'from-slate-700/40 to-slate-800/30', 'border' => 'border-white/15', 'badge' => 'bg-white/10 text-slate-200'];
                @endphp

                @if($count > 0)
                    <a href="{{ route('learner.pscm.category.start', ['category' => $key]) }}"
                       class="group flex items-center justify-between gap-3 w-full px-3.5 py-3 rounded-2xl bg-gradient-to-r {{ $style['bg'] }} border {{ $style['border'] }} backdrop-blur-md hover:brightness-110 transition active:scale-[0.98] shadow-sm">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-xl bg-black/30 border border-white/10 flex items-center justify-center text-lg shrink-0">
                                {{ $style['icon'] }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-[13.5px] font-extrabold text-white truncate leading-snug">
                                    {{ $label }}
                                </div>
                                <div class="text-[11px] font-semibold text-white/55">
                                    Unit 1 → {{ $count }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $style['badge'] }}">
                                {{ $count }} {{ $count === 1 ? 'Unit' : 'Units' }}
                            </span>
                            <svg class="w-4 h-4 text-white/60 group-hover:text-white group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </a>
                @else
                    <div class="flex items-center justify-between gap-3 w-full px-3.5 py-3 rounded-2xl bg-white/[0.03] border border-white/10 opacity-45 cursor-not-allowed">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-xl bg-black/30 border border-white/10 flex items-center justify-center text-lg shrink-0">
                                {{ $style['icon'] }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-[13.5px] font-bold text-white/80 truncate leading-snug">
                                    {{ $label }}
                                </div>
                                <div class="text-[10px] font-medium text-white/45">Coming soon</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-white/10 text-white/50">0</span>
                    </div>
                @endif
            @endforeach

        </div>
    </main>
</body>
</html>
