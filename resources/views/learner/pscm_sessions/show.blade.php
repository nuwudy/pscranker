<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $session->title }} - PSC MicroLearning</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.4/dist/confetti.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Malayalam:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- KaTeX Mathematical Notation -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js"></script>

    <style>
        html, body {
            font-family: 'Plus Jakarta Sans', 'Noto Sans Malayalam', sans-serif;
            overscroll-behavior-y: none;
            -webkit-tap-highlight-color: transparent;
        }

        /* Hide scrollbars for native Reels feel */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Strict vertical scroll-snap (NO scroll-behavior:smooth here — it breaks native mobile snap physics!) */
        .reels-feed {
            scroll-snap-type: y mandatory;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
            overscroll-behavior-y: contain;
        }
        .reel-card {
            scroll-snap-align: start;
            scroll-snap-stop: always;
            will-change: transform;
        }

        /* Dark-theme Markdown styling for Lesson Flash Cards */
        .reel-markdown h1,
        .reel-markdown h2 {
            font-size: 1.05rem;
            font-weight: 800;
            color: #ffffff;
            margin-top: 0.25rem;
            margin-bottom: 0.5rem;
            line-height: 1.35;
        }
        .reel-markdown h3 {
            font-size: 0.95rem;
            font-weight: 700;
            color: #a5f3fc;
            margin-top: 0.5rem;
            margin-bottom: 0.35rem;
            line-height: 1.35;
        }
        .reel-markdown p {
            margin-bottom: 0.65rem;
            line-height: 1.65;
            color: #e2e8f0;
        }
        .reel-markdown ul {
            list-style-type: none;
            padding-left: 0;
            margin-bottom: 0.5rem;
            space-y: 0.5rem;
        }
        .reel-markdown ul li {
            position: relative;
            padding-left: 1.15rem;
            margin-bottom: 0.5rem;
            line-height: 1.6;
            color: #f1f5f9;
        }
        .reel-markdown ul li::before {
            content: '✦';
            position: absolute;
            left: 0;
            top: 0.05rem;
            color: #34d399;
            font-size: 0.7rem;
        }
        .reel-markdown ol {
            list-style-type: decimal;
            padding-left: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .reel-markdown ol li {
            margin-bottom: 0.45rem;
            line-height: 1.6;
            color: #f1f5f9;
        }
        .reel-markdown strong {
            font-weight: 800;
            color: #fde68a;
        }
        .reel-markdown hr {
            margin: 0.75rem 0;
            border-color: rgba(255, 255, 255, 0.12);
        }

        @keyframes floatUpHint {
            0%, 100% { transform: translateY(0); opacity: 0.55; }
            50% { transform: translateY(-4px); opacity: 1; }
        }
        .swipe-hint-anim {
            animation: floatUpHint 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-black text-white antialiased h-[100dvh] w-screen overflow-hidden flex items-center justify-center sm:bg-gradient-to-br sm:from-slate-950 sm:via-slate-900 sm:to-indigo-950"
      x-data="pscmReelsApp()"
      x-init="initFeed()"
      @keydown.window="handleKeydown($event)">

    {{-- Desktop Left/Right Stage Controls & Wrapper --}}
    <div class="relative w-full h-full sm:w-[430px] sm:h-[92dvh] sm:max-h-[860px] flex items-center justify-center">

        {{-- Phone Stage Frame --}}
        <div class="relative w-full h-full bg-slate-950 sm:rounded-[30px] sm:shadow-[0_25px_70px_-15px_rgba(0,0,0,0.85)] sm:border sm:border-white/15 overflow-hidden flex flex-col">

            {{-- ========================================================= --}}
            {{-- TOP FLOATING INSTAGRAM STORIES / REELS OVERLAY HEADER     --}}
            {{-- ========================================================= --}}
            <div class="absolute top-0 inset-x-0 z-30 pointer-events-none bg-gradient-to-b from-black/85 via-black/45 to-transparent pt-2.5 pb-6 px-3">

                {{-- Segmented Progress Bar for Active Unit --}}
                <div class="flex items-center gap-1 mb-2.5 px-0.5">
                    <template x-for="segIdx in activeCardTotalSteps" :key="segIdx">
                        <div class="h-[3px] flex-1 rounded-full bg-white/25 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-300"
                                 :class="(segIdx - 1) <= activeCardStep ? 'bg-white w-full' : 'bg-transparent w-0'"></div>
                        </div>
                    </template>
                </div>

                {{-- Top Action Row --}}
                <div class="flex items-center justify-between gap-2 pointer-events-auto">
                    {{-- Learning Icon -> /start App Hub --}}
                    <a href="{{ route('app.hub') }}"
                       class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-500/30 hover:bg-indigo-500/45 backdrop-blur-md border border-indigo-400/40 text-indigo-100 transition active:scale-95 shrink-0"
                       title="Learning Hub">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </a>

                    {{-- Active Unit Pill --}}
                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/15 min-w-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                        <span class="text-[11px] font-extrabold text-white whitespace-nowrap"
                              x-text="`Unit ${activeUnitNumber}/${totalUnits}`"></span>
                        <span class="text-white/30 text-[10px]">•</span>
                        <span class="text-[11px] font-semibold text-indigo-200 truncate max-w-[95px]"
                              x-text="activeCategory"></span>
                    </div>

                    {{-- Quick Unit Jumpers (Jump to Card 1 of Prev / Next Unit) --}}
                    <div class="flex items-center gap-1 shrink-0">
                        <button @click="jumpToPrevUnit()"
                                :disabled="!canJumpPrevUnit() || loadingPrev"
                                title="Previous Unit (First Card)"
                                class="w-7 h-7 rounded-full bg-black/45 backdrop-blur-md border border-white/15 flex items-center justify-center text-white/90 hover:bg-white/20 disabled:opacity-30 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                            </svg>
                        </button>
                        <button @click="jumpToNextUnit()"
                                :disabled="!canJumpNextUnit() || loadingNext"
                                title="Next Unit (First Card)"
                                class="w-7 h-7 rounded-full bg-black/45 backdrop-blur-md border border-white/15 flex items-center justify-center text-white/90 hover:bg-white/20 disabled:opacity-30 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ========================================================= --}}
            {{-- VERTICAL SCROLL-SNAP REELS FEED                           --}}
            {{-- ========================================================= --}}
            <div x-ref="feedContainer"
                 @scroll.passive="onFeedScroll()"
                 class="reels-feed no-scrollbar flex-1 w-full h-full overflow-y-scroll relative"
                 :class="omrModalOpen ? 'overflow-hidden' : ''">

                {{-- Optional Top Loader when prepending previous unit --}}
                <div x-show="loadingPrev" class="w-full py-3 flex items-center justify-center gap-2 text-xs text-white/60 bg-slate-950">
                    <span class="w-3.5 h-3.5 border-2 border-indigo-400 border-t-transparent rounded-full animate-spin"></span>
                    <span>Loading previous unit...</span>
                </div>

                <template x-for="(card, cIdx) in cards" :key="card.uid">
                    <section :data-card-index="cIdx"
                             :data-session-slug="card.sessionSlug"
                             :data-card-uid="card.uid"
                             class="reel-card w-full h-full shrink-0 relative flex flex-col justify-between overflow-hidden select-none"
                             :class="getCardBgClass(card)">

                        {{-- Subtle Ambient Glow --}}
                        <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full blur-3xl opacity-20"
                             :class="getCardGlowClass(card)"></div>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: LOCKED UNIT (3-TIER GATING)            --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'locked'">
                            <div class="flex-1 flex flex-col justify-center items-center text-center px-6 pt-20 pb-14 relative z-10">
                                <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-amber-400 to-orange-500 text-white flex items-center justify-center text-4xl mb-5 shadow-2xl shadow-amber-500/30 border border-white/20">
                                    🔒
                                </div>

                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-200 text-[11px] font-black uppercase tracking-wider mb-3"
                                      x-text="card.payload.lock_reason === 'requires_premium' ? '👑 PRO Unit Locked' : '👤 Free Registration Required'"></span>

                                <h1 class="text-2xl font-black text-white leading-snug mb-3" x-text="card.title"></h1>

                                <p class="text-xs text-slate-300 leading-relaxed max-w-xs mb-7"
                                   x-text="card.payload.lock_reason === 'requires_premium'
                                       ? 'Unlock instant access to all high-yield PRO micro-lessons, practice drills, and timed OMR rankings.'
                                       : 'This unit is completely free for registered members! Create your free account in 10 seconds to unlock.'"></p>

                                <div class="w-full max-w-xs space-y-2.5">
                                    <template x-if="card.payload.lock_reason === 'requires_premium'">
                                        <div class="space-y-2.5">
                                            <a href="{{ route('pricing') }}"
                                               class="w-full py-3.5 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-500 hover:to-orange-600 text-slate-950 font-black text-sm rounded-2xl shadow-lg shadow-amber-500/25 flex items-center justify-center gap-2 transition active:scale-95">
                                                <span>⚡ UNLOCK PRO ACCESS</span>
                                            </a>
                                            @if(!auth()->check())
                                                <a href="{{ route('login') }}"
                                                   class="w-full py-3 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs rounded-xl flex items-center justify-center transition">
                                                    Already Subscribed? Log In →
                                                </a>
                                            @endif
                                        </div>
                                    </template>

                                    <template x-if="card.payload.lock_reason !== 'requires_premium'">
                                        <div class="space-y-2.5">
                                            <a href="{{ route('register') }}"
                                               class="w-full py-3.5 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-black text-sm rounded-2xl shadow-lg shadow-indigo-500/30 flex items-center justify-center gap-2 transition active:scale-95">
                                                <span>⚡ REGISTER FREE (10s)</span>
                                            </a>
                                            <a href="{{ route('login') }}"
                                               class="w-full py-3 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs rounded-xl flex items-center justify-center transition">
                                                Already Have an Account? Log In →
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: HOOK QUESTION (UNIT START CARD)        --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'hook'">
                            <div class="flex-1 flex flex-col justify-center px-5 pt-20 pb-14 relative z-10 overflow-hidden">
                                <div class="mb-3 flex items-center gap-2 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-500/25 border border-indigo-400/35 text-indigo-200 text-[10px] font-black uppercase tracking-wider">
                                        🎯 Previous PSC Question
                                    </span>
                                    <span class="text-[11px] font-bold text-white/50 truncate" x-text="card.title"></span>
                                </div>

                                <h2 class="text-lg sm:text-[19px] font-extrabold text-white leading-snug mb-5"
                                    x-html="renderInlineMath(card.payload.question || 'PSC Question')"></h2>

                                <div class="space-y-2.5">
                                    <template x-for="(opt, optIdx) in (card.payload.options || [])" :key="optIdx">
                                        <button @click="selectHookAnswer(card.sessionSlug, optIdx, card.payload)"
                                                :class="getHookBtnClass(card.sessionSlug, optIdx, card.payload.correct_index)"
                                                class="w-full text-left p-3.5 rounded-2xl border transition-all duration-200 font-semibold text-[13px] flex items-center gap-3 active:scale-[0.98] cursor-pointer">
                                            <span class="w-7 h-7 rounded-full font-black text-xs flex items-center justify-center shrink-0 border transition"
                                                  :class="getOptionBadgeClass(getSessionState(card.sessionSlug).hookAnswer, optIdx, card.payload.correct_index)"
                                                  x-text="['A','B','C','D'][optIdx]"></span>
                                            <span class="flex-1 leading-snug" x-html="renderInlineMath(opt)"></span>
                                        </button>
                                    </template>
                                </div>

                                {{-- Compact answered status pill (tapping opens full explanation drawer) --}}
                                <div x-show="getSessionState(card.sessionSlug).hookAnswer !== null"
                                     x-transition
                                     class="mt-4">
                                    <button @click="openExplanationSheet(card.payload, getSessionState(card.sessionSlug).hookAnswer)"
                                            class="w-full py-2.5 px-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 flex items-center justify-between text-xs font-bold text-white transition">
                                        <span class="flex items-center gap-1.5">
                                            <span x-text="getSessionState(card.sessionSlug).hookAnswer === card.payload.correct_index ? '✅ Correct!' : '❌ Incorrect'"></span>
                                            <span class="text-white/60 font-medium">• Tap for explanation</span>
                                        </span>
                                        <span class="text-indigo-300">💡 View</span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: EXPLAINER VIDEO (FULL-BLEED 9:16 REEL) --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'video'">
                            <div class="absolute inset-x-0 top-0 bottom-14 sm:bottom-11 bg-black overflow-hidden flex items-center justify-center">
                                {{-- Native uploaded video: vertical (9:16) uses object-contain (zero side cropping); landscape (16:9) uses object-cover to fill 9:16 --}}
                                <template x-if="card.payload.video_url && !isYouTube(card.payload.video_url)">
                                    <div x-data="{ playing: false }" class="relative w-full h-full flex items-center justify-center">
                                        <video x-ref="vid"
                                               class="w-full h-full object-contain"
                                               @loadedmetadata="if ($el.videoWidth > $el.videoHeight) { $el.classList.remove('object-contain'); $el.classList.add('object-cover'); } else { $el.classList.remove('object-cover'); $el.classList.add('object-contain'); }"
                                               @play="playing = true"
                                               @pause="playing = false"
                                               @ended="playing = false"
                                               controls
                                               playsinline
                                               preload="metadata"
                                               :src="card.payload.video_url"></video>

                                        {{-- Big Centered Play Button Overlay when paused --}}
                                        <button type="button"
                                                x-show="!playing"
                                                x-transition.opacity.duration.200ms
                                                @click="$refs.vid.play()"
                                                aria-label="Play video"
                                                class="absolute inset-0 m-auto w-20 h-20 rounded-full bg-black/55 hover:bg-black/75 backdrop-blur-md border-2 border-white/80 text-white flex items-center justify-center shadow-[0_8px_32px_rgba(0,0,0,0.65)] transition transform active:scale-90 z-20 cursor-pointer">
                                            <svg class="w-9 h-9 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M8 5.14v14l11-7-11-7z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </template>

                                {{-- YouTube Shorts (native 9:16) --}}
                                <template x-if="card.payload.video_url && isYouTube(card.payload.video_url) && isYouTubeShort(card.payload.video_url)">
                                    <iframe class="absolute inset-0 w-full h-full"
                                            :src="getYouTubeEmbedUrl(card.payload.video_url)"
                                            title="Video Explanation"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen></iframe>
                                </template>

                                {{-- Standard 16:9 YouTube converted to 9:16 full-height center crop --}}
                                <template x-if="card.payload.video_url && isYouTube(card.payload.video_url) && !isYouTubeShort(card.payload.video_url)">
                                    <div class="absolute inset-0 overflow-hidden bg-black">
                                        <iframe class="absolute top-0 left-1/2 -translate-x-1/2 h-full aspect-video max-w-none"
                                                :src="getYouTubeEmbedUrl(card.payload.video_url)"
                                                title="Video Explanation"
                                                frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen></iframe>
                                    </div>
                                </template>

                                {{-- Top & bottom swipe-friendly shields for YouTube iframes so swiping never gets trapped --}}
                                <template x-if="card.payload.video_url && isYouTube(card.payload.video_url)">
                                    <div>
                                        <div class="absolute inset-x-0 top-0 h-[24%] z-10" style="touch-action: pan-y;"></div>
                                        <div class="absolute inset-x-0 bottom-0 h-[24%] z-10" style="touch-action: pan-y;"></div>
                                    </div>
                                </template>

                                {{-- Subtle bottom Reels caption overlay (pointer-events-none so video controls stay clickable) --}}
                                <div class="pointer-events-none absolute inset-x-0 bottom-12 bg-gradient-to-t from-black/80 via-black/35 to-transparent px-5 pt-12 pb-3 z-10">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/30 border border-rose-400/40 text-rose-100 text-[10px] font-black uppercase tracking-wider mb-1.5 backdrop-blur-sm">
                                        🎬 Video Insight
                                    </span>
                                    <h2 class="text-sm font-extrabold text-white drop-shadow leading-snug line-clamp-2" x-text="card.title"></h2>
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: VISUAL CONCEPT ANCHOR                  --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'visual'">
                            <div class="flex-1 flex flex-col justify-center px-5 pt-20 pb-14 relative z-10">
                                {{-- Blurred backdrop image --}}
                                <img :src="card.payload.image_url"
                                     class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-15 blur-2xl scale-110 -z-10"
                                     alt="">

                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-cyan-500/20 border border-cyan-400/30 text-cyan-200 text-[10px] font-black uppercase tracking-wider w-fit mb-2.5">
                                    🖼️ Visual Memory Hook
                                </span>
                                <h2 class="text-lg font-extrabold text-white mb-3.5 leading-snug" x-text="card.title"></h2>

                                <div class="w-full rounded-2xl overflow-hidden bg-black/50 border border-white/15 shadow-2xl flex items-center justify-center max-h-[52dvh]">
                                    <img :src="card.payload.image_url"
                                         :alt="card.payload.image_caption || card.title"
                                         class="w-full h-full max-h-[52dvh] object-contain">
                                </div>

                                <p x-show="card.payload.image_caption"
                                   class="mt-3.5 text-xs text-slate-200 font-medium leading-relaxed bg-white/10 backdrop-blur-md p-3 rounded-xl border border-white/10"
                                   x-text="card.payload.image_caption"></p>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: LESSON FLASH CARD (AUTO-CHUNKED)       --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'lesson'">
                            <div class="flex-1 flex flex-col justify-center px-5 pt-20 pb-14 relative z-10 overflow-hidden">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-emerald-200 text-[10px] font-black uppercase tracking-wider">
                                        📖 Key Facts <span x-text="`${card.payload.chunkIndex + 1}/${card.payload.totalChunks}`"></span>
                                    </span>
                                    <span class="text-[11px] font-semibold text-white/45 truncate" x-text="card.category"></span>
                                </div>

                                <h2 class="text-lg font-black text-white mb-3 leading-snug"
                                    x-text="card.payload.chunkIndex === 0 ? card.title : `${card.title} (Cont.)`"></h2>

                                <div class="reel-markdown text-[13.5px] bg-white/[0.06] backdrop-blur-md border border-white/10 rounded-2xl p-4 shadow-xl max-h-[60dvh] overflow-y-auto no-scrollbar"
                                     x-html="renderMarkdown(card.payload.markdown)"></div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: PRACTICE MCQ (1 PER SCREEN)            --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'practice'">
                            <div class="flex-1 flex flex-col justify-center px-5 pt-20 pb-14 relative z-10 overflow-hidden">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-500/20 border border-sky-400/35 text-sky-200 text-[10px] font-black uppercase tracking-wider"
                                          x-text="`⚡ Practice ${card.payload.mcqIndex + 1} of ${card.payload.totalMcqs}`"></span>
                                    <span class="text-[11px] font-medium text-white/45 truncate" x-text="card.title"></span>
                                </div>

                                <h2 class="text-[17px] sm:text-lg font-extrabold text-white leading-snug mb-5"
                                    x-html="renderInlineMath(card.payload.mcq.question)"></h2>

                                <div class="space-y-2.5">
                                    <template x-for="(opt, optIdx) in (card.payload.mcq.options || [])" :key="optIdx">
                                        <button @click="selectPracticeAnswer(card.sessionSlug, card.payload.mcqIndex, optIdx, card.payload.mcq)"
                                                :class="getPracticeBtnClass(card.sessionSlug, card.payload.mcqIndex, optIdx, card.payload.mcq.correct_index)"
                                                class="w-full text-left p-3.5 rounded-2xl border transition-all duration-200 font-semibold text-[13px] flex items-center gap-3 active:scale-[0.98] cursor-pointer">
                                            <span class="w-7 h-7 rounded-full font-black text-xs flex items-center justify-center shrink-0 border transition"
                                                  :class="getOptionBadgeClass(getSessionState(card.sessionSlug).practiceAnswers[card.payload.mcqIndex], optIdx, card.payload.mcq.correct_index)"
                                                  x-text="['A','B','C','D'][optIdx]"></span>
                                            <span class="flex-1 leading-snug" x-html="renderInlineMath(opt)"></span>
                                        </button>
                                    </template>
                                </div>

                                <div x-show="getSessionState(card.sessionSlug).practiceAnswers[card.payload.mcqIndex] !== null"
                                     x-transition
                                     class="mt-4">
                                    <button @click="openExplanationSheet(card.payload.mcq, getSessionState(card.sessionSlug).practiceAnswers[card.payload.mcqIndex])"
                                            class="w-full py-2.5 px-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 flex items-center justify-between text-xs font-bold text-white transition">
                                        <span class="flex items-center gap-1.5">
                                            <span x-text="getSessionState(card.sessionSlug).practiceAnswers[card.payload.mcqIndex] === card.payload.mcq.correct_index ? '✅ Spot on!' : '❌ Incorrect'"></span>
                                            <span class="text-white/60 font-medium">• Tap for explanation</span>
                                        </span>
                                        <span class="text-sky-300">💡 View</span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- CARD TYPE: OMR GATE / UNIT COMPLETION CARD        --}}
                        {{-- ================================================= --}}
                        <template x-if="card.type === 'omr_gate'">
                            <div class="flex-1 flex flex-col justify-center items-center text-center px-6 pt-20 pb-14 relative z-10">

                                {{-- State A: OMR Not Yet Completed --}}
                                <template x-if="!getSessionState(card.sessionSlug).omrCompleted">
                                    <div class="w-full max-w-xs flex flex-col items-center">
                                        <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-rose-500 to-pink-600 flex items-center justify-center text-4xl mb-4 shadow-2xl shadow-rose-500/30 border border-white/20">
                                            📝
                                        </div>
                                        <span class="text-[11px] font-black text-rose-300 uppercase tracking-widest mb-1.5">
                                            Unit <span x-text="card.unitNumber"></span> Exam Challenge
                                        </span>
                                        <h2 class="text-2xl font-black text-white mb-2">Interactive OMR Test</h2>
                                        <p class="text-xs text-slate-300 leading-relaxed mb-5">
                                            Test your mastery of <span class="font-bold text-white" x-text="card.title"></span> with real Kerala PSC negative marking.
                                        </p>

                                        <div class="w-full bg-white/[0.07] backdrop-blur-md rounded-2xl p-3.5 mb-6 border border-white/10 text-left text-xs space-y-2">
                                            <div class="flex justify-between text-slate-200">
                                                <span class="text-slate-400">Questions</span>
                                                <span class="font-extrabold" x-text="`${getSessionState(card.sessionSlug).omrQuestions.length} Questions`"></span>
                                            </div>
                                            <div class="flex justify-between text-slate-200">
                                                <span class="text-slate-400">Time Allotted</span>
                                                <span class="font-extrabold">5:00 Minutes</span>
                                            </div>
                                            <div class="flex justify-between text-slate-200">
                                                <span class="text-slate-400">Marking Scheme</span>
                                                <span class="font-extrabold text-rose-300">+1.00 / -0.33</span>
                                            </div>
                                        </div>

                                        <button @click="openOmrModal(card.sessionSlug)"
                                                class="w-full py-4 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white font-black text-sm shadow-xl shadow-rose-500/30 transition active:scale-95 flex items-center justify-center gap-2">
                                            <span>Start OMR Test Now</span>
                                            <span>→</span>
                                        </button>
                                    </div>
                                </template>

                                {{-- State B: OMR Completed Summary --}}
                                <template x-if="getSessionState(card.sessionSlug).omrCompleted">
                                    <div class="w-full max-w-xs flex flex-col items-center">
                                        <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-amber-400 to-yellow-500 flex items-center justify-center text-4xl mb-4 shadow-2xl shadow-amber-500/30 border border-white/25">
                                            🏆
                                        </div>
                                        <span class="text-[11px] font-black text-emerald-300 uppercase tracking-widest mb-1">
                                            Unit <span x-text="card.unitNumber"></span> Completed
                                        </span>
                                        <h2 class="text-3xl font-black text-white mb-3"
                                            x-text="`${getSessionState(card.sessionSlug).omrScore.toFixed(2)} / ${getSessionState(card.sessionSlug).omrQuestions.length}.00`"></h2>

                                        <div class="flex items-center justify-center gap-1.5 mb-5 text-[11px] font-bold flex-wrap">
                                            <span class="bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 px-2.5 py-1 rounded-full">
                                                <span x-text="getSessionState(card.sessionSlug).omrCorrect"></span> Correct
                                            </span>
                                            <span class="bg-rose-500/20 text-rose-200 border border-rose-400/30 px-2.5 py-1 rounded-full">
                                                <span x-text="getSessionState(card.sessionSlug).omrWrong"></span> Wrong
                                            </span>
                                            <span class="bg-amber-500/20 text-amber-200 border border-amber-400/30 px-2.5 py-1 rounded-full"
                                                  x-text="`+${Math.max(50, Math.round(getSessionState(card.sessionSlug).omrScore * 30))} XP`"></span>
                                        </div>

                                        <div class="w-full space-y-2.5">
                                            <button @click="openOmrReview(card.sessionSlug)"
                                                    class="w-full py-3.5 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 text-white font-bold text-xs transition">
                                                📝 View Detailed OMR Review
                                            </button>
                                            <button @click="jumpToNextUnit()"
                                                    x-show="canJumpNextUnit()"
                                                    class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white font-black text-sm shadow-lg shadow-indigo-500/30 transition active:scale-95">
                                                Continue to Next Unit ↑
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- BOTTOM SWIPE UP HINT BAR                          --}}
                        {{-- ================================================= --}}
                        <div class="relative z-20 mt-auto pb-16 sm:pb-4 pt-2 px-5 flex items-center justify-between text-[11px]"
                             :class="card.type === 'video' ? 'bg-black/60 backdrop-blur-sm' : ''">
                            <span class="text-white/45 font-semibold truncate max-w-[55%]"
                                  x-text="getCardFooterLabel(card)"></span>

                            <button @click="scrollByCard(1)"
                                    x-show="cIdx < cards.length - 1 || hasMoreNext"
                                    class="inline-flex items-center gap-1 text-white/75 hover:text-white font-bold swipe-hint-anim">
                                <span x-text="card.stepInSession === card.totalStepsInSession - 1 ? `Swipe up • Unit ${card.unitNumber + 1}` : 'Swipe up'"></span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                                </svg>
                            </button>
                            <span x-show="cIdx === cards.length - 1 && !hasMoreNext"
                                  class="text-emerald-300 font-bold">
                                🏆 End of Curriculum
                            </span>
                        </div>
                    </section>
                </template>

                {{-- Bottom Loader when appending next unit --}}
                <div x-show="loadingNext" class="w-full py-6 flex items-center justify-center gap-2 text-xs text-white/60 bg-slate-950">
                    <span class="w-4 h-4 border-2 border-indigo-400 border-t-transparent rounded-full animate-spin"></span>
                    <span>Loading next unit...</span>
                </div>
            </div>

            {{-- ========================================================= --}}
            {{-- INSTAGRAM-COMMENTS-STYLE EXPLANATION BOTTOM SHEET         --}}
            {{-- ========================================================= --}}
            <div x-show="explanationSheet.open"
                 x-transition.opacity
                 class="absolute inset-0 z-40 bg-black/60 backdrop-blur-xs flex items-end"
                 @click.self="explanationSheet.open = false"
                 style="display: none;">
                <div x-show="explanationSheet.open"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="translate-y-full"
                     x-transition:enter-end="translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="translate-y-0"
                     x-transition:leave-end="translate-y-full"
                     class="w-full bg-slate-900 border-t border-white/15 rounded-t-3xl px-5 pt-4 pb-24 sm:pb-6 shadow-2xl max-h-[82dvh] flex flex-col">
                    <div class="w-10 h-1 rounded-full bg-white/20 mx-auto mb-3.5 shrink-0"></div>

                    <div class="flex items-center justify-between mb-2.5 shrink-0">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black"
                              :class="explanationSheet.isCorrect
                                  ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30'
                                  : 'bg-rose-500/20 text-rose-300 border border-rose-400/30'"
                              x-text="explanationSheet.isCorrect ? '✅ Correct Answer!' : '❌ Not Quite Right'"></span>
                        <button @click="explanationSheet.open = false"
                                class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/80 text-xs">
                            ✕
                        </button>
                    </div>

                    <div class="text-xs text-slate-400 font-semibold mb-2.5 shrink-0">
                        Correct Option:
                        <span class="text-emerald-300 font-bold" x-html="renderInlineMath(explanationSheet.correctOptionText)"></span>
                    </div>

                    <div class="flex-1 min-h-0 overflow-y-auto text-[13px] text-slate-200 leading-relaxed bg-white/[0.05] border border-white/10 rounded-2xl p-3.5 mb-4"
                         x-html="renderInlineMath(explanationSheet.explanation)"></div>

                    <button @click="explanationSheet.open = false; scrollByCard(1)"
                            class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-600 text-white font-black text-xs shadow-lg transition active:scale-95 shrink-0">
                        Continue to Next Card ↑
                    </button>
                </div>
            </div>

            {{-- ========================================================= --}}
            {{-- FULL-SCREEN OMR TEST & DETAILED REVIEW MODAL              --}}
            {{-- ========================================================= --}}
            <div x-show="omrModalOpen"
                 x-transition.opacity
                 class="absolute inset-0 z-50 bg-slate-950 flex flex-col overflow-hidden"
                 style="display: none;">

                {{-- Modal Header --}}
                <div class="px-4 py-3.5 bg-slate-900/95 border-b border-white/10 flex items-center justify-between gap-2 shrink-0">
                    <div class="min-w-0">
                        <div class="text-[10px] font-black uppercase tracking-wider text-rose-400"
                             x-text="omrModalView === 'exam' ? 'Simulated Kerala PSC OMR' : 'Detailed OMR Evaluation'"></div>
                        <div class="text-xs font-bold text-white truncate" x-text="omrActiveTitle"></div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <div x-show="omrModalView === 'exam'"
                             class="font-mono text-xs font-extrabold text-rose-300 bg-rose-500/20 px-2.5 py-1 rounded-full border border-rose-400/30 animate-pulse"
                             x-text="formatTime(omrTimeLeft)"></div>
                        <button @click="closeOmrModal()"
                                class="px-2.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
                            ✕ Close
                        </button>
                    </div>
                </div>

                {{-- VIEW 1: ACTIVE OMR EXAM --}}
                <template x-if="omrModalView === 'exam'">
                    <div class="flex-1 flex flex-col justify-between overflow-y-auto p-5">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-extrabold text-rose-300 uppercase tracking-wider"
                                      x-text="`Question ${currentOmrQ + 1} of ${omrQuestions.length}`"></span>
                                <span class="text-[11px] font-semibold text-slate-400">+1.00 / -0.33</span>
                            </div>

                            <h3 class="font-bold text-white text-base mb-5 leading-snug"
                                x-html="renderInlineMath(omrQuestions[currentOmrQ]?.question || '')"></h3>

                            <div class="space-y-3 mb-6">
                                <template x-for="(opt, oIdx) in (omrQuestions[currentOmrQ]?.options || [])" :key="oIdx">
                                    <div @click="omrAnswers[currentOmrQ] = oIdx"
                                         class="flex items-center gap-3.5 p-3.5 border-2 rounded-2xl transition cursor-pointer"
                                         :class="omrAnswers[currentOmrQ] === oIdx
                                             ? 'border-indigo-400 bg-indigo-500/20'
                                             : 'border-white/10 bg-white/[0.04] hover:bg-white/[0.08]'">
                                        <span class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-black text-xs shrink-0 transition"
                                              :class="omrAnswers[currentOmrQ] === oIdx
                                                  ? 'bg-indigo-500 border-indigo-400 text-white'
                                                  : 'bg-slate-900 border-slate-500 text-slate-300'"
                                              x-text="['A','B','C','D'][oIdx]"></span>
                                        <span class="text-slate-100 font-semibold text-[13px] leading-snug flex-1"
                                              x-html="renderInlineMath(opt)"></span>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="pt-4 pb-16 sm:pb-2 border-t border-white/10 space-y-3">
                            <div class="flex justify-between items-center gap-2">
                                <button @click="currentOmrQ = Math.max(0, currentOmrQ - 1)"
                                        :disabled="currentOmrQ === 0"
                                        class="px-3.5 py-2 rounded-xl border border-white/15 text-xs font-bold text-white hover:bg-white/10 disabled:opacity-30 transition">
                                    ← Prev
                                </button>

                                <div class="flex items-center gap-1.5">
                                    <template x-for="(q, idx) in omrQuestions" :key="idx">
                                        <button @click="currentOmrQ = idx"
                                                class="w-7 h-7 rounded-full text-xs font-black flex items-center justify-center transition"
                                                :class="{
                                                    'ring-2 ring-indigo-400': currentOmrQ === idx,
                                                    'bg-indigo-500 text-white': omrAnswers[idx] !== null,
                                                    'bg-white/10 text-slate-300': omrAnswers[idx] === null
                                                }"
                                                x-text="idx + 1"></button>
                                    </template>
                                </div>

                                <button @click="currentOmrQ = Math.min(omrQuestions.length - 1, currentOmrQ + 1)"
                                        :disabled="currentOmrQ === omrQuestions.length - 1"
                                        class="px-3.5 py-2 rounded-xl border border-white/15 text-xs font-bold text-white hover:bg-white/10 disabled:opacity-30 transition">
                                    Next →
                                </button>
                            </div>

                            <button @click="submitOMR()"
                                    class="w-full py-3.5 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-sm shadow-lg shadow-emerald-500/20 transition active:scale-95">
                                Submit & Calculate Score
                            </button>
                        </div>
                    </div>
                </template>

                {{-- VIEW 2: DETAILED OMR SCORE & REVIEW --}}
                <template x-if="omrModalView === 'review'">
                    <div class="flex-1 flex flex-col overflow-hidden">
                        <div class="flex-1 overflow-y-auto p-5 space-y-4">
                            {{-- Score Summary --}}
                            <div class="text-center bg-gradient-to-br from-indigo-900/60 to-slate-900 border border-white/10 rounded-2xl p-4">
                                <div class="text-3xl mb-1">🏆</div>
                                <div class="text-2xl font-black text-white mb-2"
                                     x-text="`Score: ${omrResult.score.toFixed(2)} / ${omrQuestions.length}.00`"></div>
                                <div class="flex items-center justify-center gap-2 text-[11px] font-bold flex-wrap">
                                    <span class="bg-emerald-500/20 text-emerald-300 px-2.5 py-0.5 rounded-full">
                                        <span x-text="omrResult.correct"></span> Correct (+1.00)
                                    </span>
                                    <span class="bg-rose-500/20 text-rose-300 px-2.5 py-0.5 rounded-full">
                                        <span x-text="omrResult.wrong"></span> Wrong (-0.33)
                                    </span>
                                    <span class="bg-white/10 text-slate-300 px-2.5 py-0.5 rounded-full">
                                        <span x-text="omrResult.unattempted"></span> Skipped
                                    </span>
                                </div>
                            </div>

                            {{-- Question-by-Question Review --}}
                            <template x-for="(q, qIdx) in omrQuestions" :key="qIdx">
                                <div class="p-3.5 rounded-2xl border text-xs bg-white/[0.04]"
                                     :class="omrAnswers[qIdx] === q.correct_index
                                         ? 'border-emerald-500/35'
                                         : (omrAnswers[qIdx] !== null ? 'border-rose-500/35' : 'border-white/10')">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-black text-slate-400" x-text="`Q${qIdx + 1}`"></span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black"
                                              :class="omrAnswers[qIdx] === q.correct_index
                                                  ? 'bg-emerald-500/20 text-emerald-300'
                                                  : (omrAnswers[qIdx] !== null ? 'bg-rose-500/20 text-rose-300' : 'bg-white/10 text-slate-300')"
                                              x-text="omrAnswers[qIdx] === q.correct_index ? '✓ Correct (+1.00)' : (omrAnswers[qIdx] !== null ? '✗ Incorrect (-0.33)' : '○ Skipped (0.00)')"></span>
                                    </div>

                                    <p class="font-bold text-white mb-2.5 leading-snug" x-html="renderInlineMath(q.question)"></p>

                                    <div class="space-y-1.5 mb-2.5">
                                        <template x-for="(opt, oIdx) in (q.options || [])" :key="oIdx">
                                            <div class="px-2.5 py-1.5 rounded-xl flex items-center justify-between text-[11px]"
                                                 :class="{
                                                     'bg-emerald-500/20 text-emerald-200 border border-emerald-400/35 font-bold': oIdx === q.correct_index,
                                                     'bg-rose-500/20 text-rose-200 border border-rose-400/35 font-bold': omrAnswers[qIdx] === oIdx && oIdx !== q.correct_index,
                                                     'text-slate-400': oIdx !== q.correct_index && omrAnswers[qIdx] !== oIdx
                                                 }">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-black" x-text="['A','B','C','D'][oIdx]"></span>
                                                    <span x-html="renderInlineMath(opt)"></span>
                                                </div>
                                                <span x-show="oIdx === q.correct_index" class="text-[10px] text-emerald-300 shrink-0 ml-2">✓ Answer</span>
                                                <span x-show="omrAnswers[qIdx] === oIdx && oIdx !== q.correct_index" class="text-[10px] text-rose-300 shrink-0 ml-2">✗ Yours</span>
                                            </div>
                                        </template>
                                    </div>

                                    <div x-show="q.explanation"
                                         class="text-[11px] text-slate-300 bg-black/30 p-2.5 rounded-xl border border-white/10 leading-relaxed">
                                        <span class="font-bold text-indigo-300">💡 Explanation: </span>
                                        <span x-html="renderInlineMath(q.explanation)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Sticky Footer --}}
                        <div class="px-4 pt-4 pb-20 sm:pb-4 bg-slate-900 border-t border-white/10 flex items-center gap-2.5 shrink-0">
                            <button @click="closeOmrModal()"
                                    class="px-4 py-3.5 rounded-2xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs transition">
                                Back to Feed
                            </button>
                            <button @click="finishReviewAndNextUnit()"
                                    class="flex-1 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 text-white font-black text-xs shadow-lg transition active:scale-95">
                                <span x-text="canJumpNextUnit() ? 'Continue to Next Unit ↑' : 'Finish Unit ✓'"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Toast Notification --}}
            <div x-show="toastMessage"
                 x-transition
                 class="absolute bottom-16 left-1/2 -translate-x-1/2 z-50 px-4 py-2 rounded-full bg-white text-slate-950 text-xs font-extrabold shadow-xl whitespace-nowrap"
                 x-text="toastMessage"
                 style="display: none;"></div>
        </div>

        {{-- ========================================================= --}}
        {{-- DESKTOP FLOATING UP / DOWN REEL CONTROLS                  --}}
        {{-- ========================================================= --}}
        <div class="hidden sm:flex flex-col gap-3 ml-5 shrink-0">
            <button @click="scrollByCard(-1)"
                    title="Previous Card (Arrow Up)"
                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center transition active:scale-90 backdrop-blur-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
                </svg>
            </button>
            <button @click="scrollByCard(1)"
                    title="Next Card (Arrow Down)"
                    class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center transition active:scale-90 backdrop-blur-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>
    </div>

    <script>
        const INITIAL_FEED_SESSIONS = @json($initialFeedSessions);
        const INITIAL_HAS_PREV = @json($hasPrevSession);
        const INITIAL_HAS_NEXT = @json($hasNextSession);
        const ACTIVE_CATEGORY_FILTER = @json($activeCategoryFilter ?? null);
        const CSRF_TOKEN = @json(csrf_token());

        function pscmReelsApp() {
            return {
                sessions: [],
                cards: [],
                sessionStates: {},

                // Feed pagination flags
                hasMorePrev: INITIAL_HAS_PREV,
                hasMoreNext: INITIAL_HAS_NEXT,
                loadingPrev: false,
                loadingNext: false,

                // Active viewport card tracking
                activeCardIndex: 0,
                activeSessionSlug: '',
                activeUnitNumber: {{ $unitNumber }},
                totalUnits: {{ $totalUnits }},
                activeCategory: @json($session->category ?? 'GK'),
                activeCardStep: 0,
                activeCardTotalSteps: 1,
                scrollDebounceTimer: null,

                // Explanation bottom sheet
                explanationSheet: {
                    open: false,
                    isCorrect: false,
                    correctOptionText: '',
                    explanation: '',
                },

                // Full-screen OMR modal state
                omrModalOpen: false,
                omrModalView: 'exam', // 'exam' | 'review'
                omrActiveSlug: null,
                omrActiveSessionId: null,
                omrActiveTitle: '',
                omrQuestions: [],
                omrAnswers: [],
                currentOmrQ: 0,
                omrTimeLeft: 300,
                omrTimer: null,
                omrResult: { score: 0, correct: 0, wrong: 0, unattempted: 0 },

                toastMessage: '',
                toastTimeout: null,

                initFeed() {
                    INITIAL_FEED_SESSIONS.forEach(sess => this.appendSessionData(sess));

                    if (this.sessions.length > 0) {
                        const first = this.sessions[0];
                        this.activeSessionSlug = first.slug;
                        this.activeUnitNumber = first.unit_number;
                        this.totalUnits = first.total_units;
                        this.activeCategory = first.category || 'GK';
                        this.syncActiveHeader(0);
                    }
                },

                parseMaybeJson(val, fallback) {
                    if (typeof val === 'string') {
                        try { return JSON.parse(val); } catch (e) { return fallback; }
                    }
                    return val ?? fallback;
                },

                initSessionState(sess) {
                    if (this.sessionStates[sess.slug]) return;

                    const hookQ = this.parseMaybeJson(sess.hook_question, null);
                    const practiceQs = this.parseMaybeJson(sess.practice_mcqs, []);
                    const omrQuestions = [];
                    if (hookQ && hookQ.question) omrQuestions.push(hookQ);
                    if (Array.isArray(practiceQs)) omrQuestions.push(...practiceQs);

                    this.sessionStates[sess.slug] = {
                        hookAnswer: null,
                        practiceAnswers: Array.isArray(practiceQs) ? new Array(practiceQs.length).fill(null) : [],
                        omrQuestions,
                        omrAnswers: new Array(omrQuestions.length).fill(null),
                        omrCompleted: false,
                        omrScore: 0,
                        omrCorrect: 0,
                        omrWrong: 0,
                        omrUnattempted: 0,
                    };
                },

                getSessionState(slug) {
                    if (!this.sessionStates[slug]) {
                        return {
                            hookAnswer: null,
                            practiceAnswers: [],
                            omrQuestions: [],
                            omrAnswers: [],
                            omrCompleted: false,
                            omrScore: 0,
                            omrCorrect: 0,
                            omrWrong: 0,
                            omrUnattempted: 0,
                        };
                    }
                    return this.sessionStates[slug];
                },

                /**
                 * Auto-chunk Markdown lesson_content into bite-sized 1-screen Flash Cards.
                 */
                splitLessonIntoCards(markdown) {
                    if (!markdown || !markdown.trim()) return [];

                    const normalized = markdown.replace(/\r\n/g, '\n').trim();
                    // Split on horizontal rules or headings (## / ###) while keeping the heading with its section
                    const rawSections = normalized
                        .split(/\n(?=#{1,3}\s+)|(?:\n---+\n)/)
                        .map(s => s.trim())
                        .filter(Boolean);

                    const MAX_CHARS = 380;
                    const chunks = [];

                    rawSections.forEach(section => {
                        if (section.length <= MAX_CHARS) {
                            chunks.push(section);
                            return;
                        }

                        // Further break long sections by lines/bullets so each card fits 1 screen
                        const lines = section.split('\n');
                        let current = '';
                        let headingPrefix = '';

                        lines.forEach((line, idx) => {
                            if (idx === 0 && /^#{1,3}\s+/.test(line)) {
                                headingPrefix = line;
                                current = line;
                                return;
                            }

                            const candidate = current ? (current + '\n' + line) : line;
                            if (candidate.length > MAX_CHARS && current.trim().length > 80) {
                                chunks.push(current.trim());
                                current = headingPrefix ? `${headingPrefix}\n${line}` : line;
                            } else {
                                current = candidate;
                            }
                        });

                        if (current.trim()) {
                            chunks.push(current.trim());
                        }
                    });

                    return chunks.length ? chunks : [normalized];
                },

                buildCardsForSession(sess) {
                    this.initSessionState(sess);

                    if (sess.is_locked) {
                        return [{
                            uid: `${sess.slug}__locked`,
                            sessionId: sess.id,
                            sessionSlug: sess.slug,
                            unitNumber: sess.unit_number,
                            totalUnits: sess.total_units,
                            category: sess.category || 'GK',
                            title: sess.title,
                            type: 'locked',
                            stepInSession: 0,
                            totalStepsInSession: 1,
                            payload: { lock_reason: sess.lock_reason }
                        }];
                    }

                    const built = [];
                    const hookQ = this.parseMaybeJson(sess.hook_question, null);
                    const media = this.parseMaybeJson(sess.media, {});
                    const practiceQs = this.parseMaybeJson(sess.practice_mcqs, []);

                    // 1. Hook Question
                    if (hookQ && hookQ.question) {
                        built.push({ type: 'hook', payload: hookQ });
                    }

                    // 2. Explainer Video (optional)
                    if (media && media.video_url) {
                        built.push({ type: 'video', payload: { video_url: media.video_url } });
                    }

                    // 3. Visual Concept (optional)
                    if (media && media.image_url) {
                        built.push({
                            type: 'visual',
                            payload: {
                                image_url: media.image_url,
                                image_caption: media.image_caption || ''
                            }
                        });
                    }

                    // 4. Auto-chunked Lesson Flash Cards
                    const lessonChunks = this.splitLessonIntoCards(sess.lesson_content || '');
                    lessonChunks.forEach((chunk, idx) => {
                        built.push({
                            type: 'lesson',
                            payload: {
                                markdown: chunk,
                                chunkIndex: idx,
                                totalChunks: lessonChunks.length
                            }
                        });
                    });

                    // 5. Practice MCQs (1 per screen)
                    if (Array.isArray(practiceQs)) {
                        practiceQs.forEach((mcq, idx) => {
                            built.push({
                                type: 'practice',
                                payload: {
                                    mcq,
                                    mcqIndex: idx,
                                    totalMcqs: practiceQs.length
                                }
                            });
                        });
                    }

                    // 6. OMR Gate / Completion Card
                    built.push({
                        type: 'omr_gate',
                        payload: { omr_config: sess.omr_config || {} }
                    });

                    const totalSteps = built.length;
                    return built.map((item, idx) => ({
                        uid: `${sess.slug}__${item.type}__${idx}`,
                        sessionId: sess.id,
                        sessionSlug: sess.slug,
                        unitNumber: sess.unit_number,
                        totalUnits: sess.total_units,
                        category: sess.category || 'GK',
                        title: sess.title,
                        type: item.type,
                        stepInSession: idx,
                        totalStepsInSession: totalSteps,
                        payload: item.payload
                    }));
                },

                appendSessionData(sess) {
                    if (this.sessions.some(s => s.slug === sess.slug)) return;
                    this.sessions.push(sess);
                    this.cards.push(...this.buildCardsForSession(sess));
                },

                prependSessionData(sess) {
                    if (this.sessions.some(s => s.slug === sess.slug)) return 0;
                    const newCards = this.buildCardsForSession(sess);
                    this.sessions.unshift(sess);
                    this.cards.unshift(...newCards);
                    return newCards.length;
                },

                onFeedScroll() {
                    const container = this.$refs.feedContainer;
                    if (!container || !container.clientHeight) return;

                    if (this.scrollDebounceTimer) clearTimeout(this.scrollDebounceTimer);
                    this.scrollDebounceTimer = setTimeout(() => {
                        const idx = Math.round(container.scrollTop / container.clientHeight);
                        const clamped = Math.max(0, Math.min(this.cards.length - 1, idx));
                        if (clamped !== this.activeCardIndex) {
                            this.onActiveCardChanged(clamped);
                        }
                    }, 80);
                },

                rebindObserver() {
                    // No-op: passive scroll tracking requires no DOM observer rebinding
                },

                onActiveCardChanged(idx) {
                    this.pauseMedia();
                    this.explanationSheet.open = false;
                    this.activeCardIndex = idx;
                    this.syncActiveHeader(idx);

                    const card = this.cards[idx];
                    if (!card) return;

                    // If user crossed into a different session, sync URL + server resume pointer
                    if (card.sessionSlug !== this.activeSessionSlug) {
                        this.activeSessionSlug = card.sessionSlug;
                        this.syncBrowserUrl(card);
                    }

                    // Prefetch next session as soon as user enters the last loaded session
                    const lastSession = this.sessions[this.sessions.length - 1];
                    if (lastSession && card.sessionSlug === lastSession.slug && this.hasMoreNext && !this.loadingNext) {
                        this.fetchAdjacentSessions('next');
                    }
                },

                syncActiveHeader(idx) {
                    const card = this.cards[idx];
                    if (!card) return;
                    this.activeUnitNumber = card.unitNumber;
                    this.totalUnits = card.totalUnits;
                    this.activeCategory = card.category;
                    this.activeCardStep = card.stepInSession;
                    this.activeCardTotalSteps = card.totalStepsInSession;
                },

                syncBrowserUrl(card) {
                    try {
                        const catQuery = ACTIVE_CATEGORY_FILTER ? `?category=${encodeURIComponent(ACTIVE_CATEGORY_FILTER)}` : '';
                        const newUrl = `/micro-learning/${card.sessionSlug}${catQuery}`;
                        window.history.replaceState({ slug: card.sessionSlug }, '', newUrl);
                        document.title = `${card.title} - PSC MicroLearning`;
                        localStorage.setItem('pscm_last_session_slug', card.sessionSlug);
                        localStorage.setItem('pscm_last_unit_number', String(card.unitNumber));
                    } catch (e) {}

                    fetch('/micro-learning/track-active', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify({ slug: card.sessionSlug })
                    }).catch(() => {});
                },

                async fetchAdjacentSessions(direction) {
                    if (direction === 'next') {
                        if (this.loadingNext || !this.hasMoreNext || !this.sessions.length) return [];
                        this.loadingNext = true;
                        const anchor = this.sessions[this.sessions.length - 1].slug;
                        const catParam = ACTIVE_CATEGORY_FILTER ? `&category=${encodeURIComponent(ACTIVE_CATEGORY_FILTER)}` : '';
                        try {
                            const res = await fetch(`/micro-learning/feed/adjacent?slug=${encodeURIComponent(anchor)}&direction=next&limit=2${catParam}`);
                            const data = await res.json();
                            const loaded = data.sessions || [];
                            loaded.forEach(s => this.appendSessionData(s));
                            this.hasMoreNext = Boolean(data.has_more);
                            this.rebindObserver();
                            return loaded;
                        } catch (e) {
                            return [];
                        } finally {
                            this.loadingNext = false;
                        }
                    }

                    if (direction === 'prev') {
                        if (this.loadingPrev || !this.hasMorePrev || !this.sessions.length) return [];
                        this.loadingPrev = true;
                        const anchor = this.sessions[0].slug;
                        const catParam = ACTIVE_CATEGORY_FILTER ? `&category=${encodeURIComponent(ACTIVE_CATEGORY_FILTER)}` : '';
                        try {
                            const res = await fetch(`/micro-learning/feed/adjacent?slug=${encodeURIComponent(anchor)}&direction=prev&limit=1${catParam}`);
                            const data = await res.json();
                            const loaded = data.sessions || [];
                            // Prepend in reverse so chronological order stays intact
                            let addedCards = 0;
                            for (let i = loaded.length - 1; i >= 0; i--) {
                                addedCards += this.prependSessionData(loaded[i]);
                            }
                            this.hasMorePrev = Boolean(data.has_more);
                            this.activeCardIndex += addedCards;
                            this.rebindObserver();
                            return loaded;
                        } catch (e) {
                            return [];
                        } finally {
                            this.loadingPrev = false;
                        }
                    }

                    return [];
                },

                scrollToCardIndex(targetIdx, behavior = 'smooth') {
                    const container = this.$refs.feedContainer;
                    if (!container || !container.clientHeight) return;
                    const clamped = Math.max(0, Math.min(this.cards.length - 1, targetIdx));
                    container.scrollTo({
                        top: clamped * container.clientHeight,
                        behavior
                    });
                },

                scrollByCard(delta) {
                    this.scrollToCardIndex(this.activeCardIndex + delta);
                },

                canJumpPrevUnit() {
                    const curSessIdx = this.sessions.findIndex(s => s.slug === this.activeSessionSlug);
                    return curSessIdx > 0 || this.hasMorePrev;
                },

                canJumpNextUnit() {
                    const curSessIdx = this.sessions.findIndex(s => s.slug === this.activeSessionSlug);
                    return (curSessIdx >= 0 && curSessIdx < this.sessions.length - 1) || this.hasMoreNext;
                },

                /**
                 * Jump straight to Card 1 (first card) of the previous unit.
                 */
                async jumpToPrevUnit() {
                    const curSessIdx = this.sessions.findIndex(s => s.slug === this.activeSessionSlug);
                    if (curSessIdx > 0) {
                        const prevSlug = this.sessions[curSessIdx - 1].slug;
                        const firstCardIdx = this.cards.findIndex(c => c.sessionSlug === prevSlug && c.stepInSession === 0);
                        if (firstCardIdx >= 0) this.scrollToCardIndex(firstCardIdx);
                        return;
                    }

                    if (this.hasMorePrev) {
                        const loaded = await this.fetchAdjacentSessions('prev');
                        if (loaded.length > 0) {
                            const targetSlug = loaded[loaded.length - 1].slug;
                            this.$nextTick(() => {
                                const firstCardIdx = this.cards.findIndex(c => c.sessionSlug === targetSlug && c.stepInSession === 0);
                                if (firstCardIdx >= 0) this.scrollToCardIndex(firstCardIdx, 'auto');
                            });
                        }
                    }
                },

                /**
                 * Jump straight to Card 1 (first card) of the next unit.
                 */
                async jumpToNextUnit() {
                    const curSessIdx = this.sessions.findIndex(s => s.slug === this.activeSessionSlug);
                    if (curSessIdx >= 0 && curSessIdx < this.sessions.length - 1) {
                        const nextSlug = this.sessions[curSessIdx + 1].slug;
                        const firstCardIdx = this.cards.findIndex(c => c.sessionSlug === nextSlug && c.stepInSession === 0);
                        if (firstCardIdx >= 0) this.scrollToCardIndex(firstCardIdx);
                        return;
                    }

                    if (this.hasMoreNext) {
                        const loaded = await this.fetchAdjacentSessions('next');
                        if (loaded.length > 0) {
                            const targetSlug = loaded[0].slug;
                            this.$nextTick(() => {
                                const firstCardIdx = this.cards.findIndex(c => c.sessionSlug === targetSlug && c.stepInSession === 0);
                                if (firstCardIdx >= 0) this.scrollToCardIndex(firstCardIdx);
                            });
                        }
                    }
                },

                jumpToSessionOmr(slug) {
                    const idx = this.cards.findIndex(c => c.sessionSlug === slug && c.type === 'omr_gate');
                    if (idx >= 0) this.scrollToCardIndex(idx);
                },

                handleKeydown(e) {
                    if (this.omrModalOpen) return;
                    if (e.key === 'ArrowDown' || e.key === 'PageDown') {
                        e.preventDefault();
                        this.scrollByCard(1);
                    } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
                        e.preventDefault();
                        this.scrollByCard(-1);
                    } else if (e.key === 'Escape' && this.explanationSheet.open) {
                        this.explanationSheet.open = false;
                    }
                },

                pauseMedia() {
                    document.querySelectorAll('video').forEach(v => {
                        try { v.pause(); } catch (e) {}
                    });
                    document.querySelectorAll('iframe').forEach(iframe => {
                        try {
                            iframe.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
                        } catch (e) {}
                    });
                },

                // =====================================================
                // MCQ INTERACTIONS & EXPLANATION BOTTOM SHEET
                // =====================================================
                selectHookAnswer(slug, optIdx, hookPayload) {
                    const st = this.sessionStates[slug];
                    if (!st || st.hookAnswer !== null) return;
                    st.hookAnswer = optIdx;
                    this.openExplanationSheet(hookPayload, optIdx);
                },

                selectPracticeAnswer(slug, mcqIdx, optIdx, mcqPayload) {
                    const st = this.sessionStates[slug];
                    if (!st || st.practiceAnswers[mcqIdx] !== null) return;
                    st.practiceAnswers[mcqIdx] = optIdx;
                    this.openExplanationSheet(mcqPayload, optIdx);
                },

                openExplanationSheet(qPayload, chosenIdx) {
                    const correctIdx = qPayload?.correct_index;
                    const isCorrect = chosenIdx === correctIdx;
                    const correctText = (qPayload?.options && qPayload.options[correctIdx]) ? qPayload.options[correctIdx] : '';

                    this.explanationSheet = {
                        open: true,
                        isCorrect,
                        correctOptionText: `${['A','B','C','D'][correctIdx] || ''}. ${correctText}`,
                        explanation: qPayload?.explanation || (isCorrect
                            ? 'Great job! Swipe up to reinforce the concept.'
                            : 'No worries! Swipe up to master the key facts behind this question.')
                    };
                },

                getHookBtnClass(slug, optIdx, correctIdx) {
                    const ans = this.getSessionState(slug).hookAnswer;
                    if (ans === null) {
                        return 'bg-white/[0.07] border-white/15 hover:bg-white/[0.14] hover:border-indigo-400/60 text-white';
                    }
                    if (optIdx === correctIdx) {
                        return 'bg-emerald-500/20 border-emerald-400 text-emerald-100 shadow-lg shadow-emerald-500/10';
                    }
                    if (optIdx === ans && optIdx !== correctIdx) {
                        return 'bg-rose-500/20 border-rose-400 text-rose-100';
                    }
                    return 'bg-white/[0.03] border-white/10 text-white/40 opacity-50';
                },

                getPracticeBtnClass(slug, mcqIdx, optIdx, correctIdx) {
                    const ans = this.getSessionState(slug).practiceAnswers[mcqIdx];
                    if (ans === null || ans === undefined) {
                        return 'bg-white/[0.07] border-white/15 hover:bg-white/[0.14] hover:border-sky-400/60 text-white';
                    }
                    if (optIdx === correctIdx) {
                        return 'bg-emerald-500/20 border-emerald-400 text-emerald-100 shadow-lg shadow-emerald-500/10';
                    }
                    if (optIdx === ans && optIdx !== correctIdx) {
                        return 'bg-rose-500/20 border-rose-400 text-rose-100';
                    }
                    return 'bg-white/[0.03] border-white/10 text-white/40 opacity-50';
                },

                getOptionBadgeClass(ans, optIdx, correctIdx) {
                    if (ans === null || ans === undefined) {
                        return 'bg-white/10 border-white/20 text-white/90';
                    }
                    if (optIdx === correctIdx) {
                        return 'bg-emerald-500 border-emerald-400 text-slate-950';
                    }
                    if (optIdx === ans && optIdx !== correctIdx) {
                        return 'bg-rose-500 border-rose-400 text-white';
                    }
                    return 'bg-white/5 border-white/10 text-white/40';
                },

                // =====================================================
                // FULL-SCREEN OMR MODAL & SUBMISSION
                // =====================================================
                openOmrModal(slug) {
                    const sess = this.sessions.find(s => s.slug === slug);
                    const st = this.sessionStates[slug];
                    if (!sess || !st) return;

                    this.pauseMedia();
                    this.omrActiveSlug = slug;
                    this.omrActiveSessionId = sess.id;
                    this.omrActiveTitle = sess.title;
                    this.omrQuestions = st.omrQuestions;
                    this.omrAnswers = new Array(st.omrQuestions.length).fill(null);
                    this.currentOmrQ = 0;
                    this.omrTimeLeft = sess.omr_config?.time_limit_seconds || 300;
                    this.omrModalView = 'exam';
                    this.omrModalOpen = true;

                    if (this.omrTimer) clearInterval(this.omrTimer);
                    this.omrTimer = setInterval(() => {
                        this.omrTimeLeft--;
                        if (this.omrTimeLeft <= 0) {
                            this.submitOMR();
                        }
                    }, 1000);
                },

                openOmrReview(slug) {
                    const sess = this.sessions.find(s => s.slug === slug);
                    const st = this.sessionStates[slug];
                    if (!sess || !st) return;

                    this.omrActiveSlug = slug;
                    this.omrActiveSessionId = sess.id;
                    this.omrActiveTitle = sess.title;
                    this.omrQuestions = st.omrQuestions;
                    this.omrAnswers = [...st.omrAnswers];
                    this.omrResult = {
                        score: st.omrScore,
                        correct: st.omrCorrect,
                        wrong: st.omrWrong,
                        unattempted: st.omrUnattempted
                    };
                    this.omrModalView = 'review';
                    this.omrModalOpen = true;
                },

                closeOmrModal() {
                    if (this.omrTimer) {
                        clearInterval(this.omrTimer);
                        this.omrTimer = null;
                    }
                    this.omrModalOpen = false;
                },

                submitOMR() {
                    if (this.omrTimer) {
                        clearInterval(this.omrTimer);
                        this.omrTimer = null;
                    }

                    let correct = 0, wrong = 0, unattempted = 0;
                    this.omrAnswers.forEach((ans, idx) => {
                        const q = this.omrQuestions[idx];
                        if (ans === null) unattempted++;
                        else if (q && ans === q.correct_index) correct++;
                        else wrong++;
                    });

                    let score = correct - (wrong * 0.33);
                    if (score < 0) score = 0;

                    this.omrResult = { score, correct, wrong, unattempted };
                    this.omrModalView = 'review';

                    // Persist to session state so the underlying feed card updates
                    const st = this.sessionStates[this.omrActiveSlug];
                    if (st) {
                        st.omrCompleted = true;
                        st.omrScore = score;
                        st.omrCorrect = correct;
                        st.omrWrong = wrong;
                        st.omrUnattempted = unattempted;
                        st.omrAnswers = [...this.omrAnswers];
                    }

                    if (score >= 3 && typeof confetti === 'function') {
                        confetti({ particleCount: 130, spread: 70, origin: { y: 0.6 } });
                    }

                    // Save attempt to backend
                    fetch(`/micro-learning/${this.omrActiveSessionId}/attempt`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        body: JSON.stringify({
                            practice_responses: st ? st.practiceAnswers : [],
                            omr_responses: this.omrAnswers,
                            gamification: { score, correct, wrong }
                        })
                    }).then(res => res.json()).then(data => {
                        if (data && data.next_slug) {
                            try { localStorage.setItem('pscm_last_session_slug', data.next_slug); } catch (e) {}
                        }
                    }).catch(() => {});
                },

                finishReviewAndNextUnit() {
                    this.closeOmrModal();
                    if (this.canJumpNextUnit()) {
                        this.$nextTick(() => this.jumpToNextUnit());
                    }
                },

                // =====================================================
                // HELPERS: STYLING, MARKDOWN, KATEX, YOUTUBE, SHARE
                // =====================================================
                getCardBgClass(card) {
                    const map = {
                        locked: 'bg-gradient-to-b from-slate-900 via-amber-950/35 to-slate-950',
                        hook: 'bg-gradient-to-b from-indigo-950 via-slate-950 to-slate-950',
                        video: 'bg-black',
                        visual: 'bg-slate-950',
                        lesson: 'bg-gradient-to-b from-emerald-950/75 via-slate-950 to-slate-950',
                        practice: 'bg-gradient-to-b from-sky-950/75 via-slate-950 to-slate-950',
                        omr_gate: 'bg-gradient-to-b from-rose-950/70 via-slate-950 to-slate-950',
                    };
                    return map[card.type] || 'bg-slate-950';
                },

                getCardGlowClass(card) {
                    const map = {
                        locked: 'bg-amber-500',
                        hook: 'bg-indigo-500',
                        video: 'bg-rose-500',
                        visual: 'bg-cyan-500',
                        lesson: 'bg-emerald-500',
                        practice: 'bg-sky-500',
                        omr_gate: 'bg-rose-500',
                    };
                    return map[card.type] || 'bg-indigo-500';
                },

                getCardFooterLabel(card) {
                    const labels = {
                        locked: `Unit ${card.unitNumber} • Locked`,
                        hook: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • Hook MCQ`,
                        video: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • Video`,
                        visual: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • Visual`,
                        lesson: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • Micro-Notes`,
                        practice: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • Practice`,
                        omr_gate: `Step ${card.stepInSession + 1}/${card.totalStepsInSession} • OMR Exam`,
                    };
                    return labels[card.type] || '';
                },

                formatTime(seconds) {
                    const m = Math.floor(seconds / 60).toString().padStart(2, '0');
                    const s = (seconds % 60).toString().padStart(2, '0');
                    return `${m}:${s}`;
                },

                renderInlineMath(text) {
                    if (!text) return '';
                    let safe = String(text)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');

                    if (typeof katex !== 'undefined') {
                        safe = safe.replace(/\$\$([\s\S]+?)\$\$/g, (m, math) => {
                            try { return katex.renderToString(math.trim(), { displayMode: true, throwOnError: false }); }
                            catch (e) { return m; }
                        });
                        safe = safe.replace(/\$([^\$\n]+?)\$/g, (m, math) => {
                            try { return katex.renderToString(math.trim(), { displayMode: false, throwOnError: false }); }
                            catch (e) { return m; }
                        });
                    }
                    return safe;
                },

                renderMarkdown(text) {
                    if (!text) return '';
                    let parsed = '';
                    if (typeof marked !== 'undefined' && typeof marked.parse === 'function') {
                        parsed = marked.parse(text);
                    } else {
                        parsed = text
                            .replace(/^### (.*$)/gim, '<h3>$1</h3>')
                            .replace(/^## (.*$)/gim, '<h2>$1</h2>')
                            .replace(/^# (.*$)/gim, '<h1>$1</h1>')
                            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                            .replace(/\*(.*?)\*/g, '<em>$1</em>')
                            .replace(/^[\*\-] (.*$)/gim, '<ul><li>$1</li></ul>')
                            .replace(/\n\n/g, '<br><br>');
                    }

                    if (typeof katex !== 'undefined') {
                        parsed = parsed.replace(/\$\$([\s\S]+?)\$\$/g, (m, math) => {
                            try { return katex.renderToString(math.trim(), { displayMode: true, throwOnError: false }); }
                            catch (e) { return m; }
                        });
                        parsed = parsed.replace(/\$([^\$\n]+?)\$/g, (m, math) => {
                            try { return katex.renderToString(math.trim(), { displayMode: false, throwOnError: false }); }
                            catch (e) { return m; }
                        });
                    }

                    return parsed;
                },

                isYouTube(url) {
                    if (!url) return false;
                    return url.includes('youtube.com') || url.includes('youtu.be');
                },

                isYouTubeShort(url) {
                    if (!url) return false;
                    return url.includes('/shorts/');
                },

                getYouTubeEmbedUrl(url) {
                    if (!url) return '';
                    let videoId = '';
                    if (url.includes('/shorts/')) {
                        videoId = url.split('/shorts/')[1]?.split(/[?&/]/)[0];
                    } else if (url.includes('youtu.be/')) {
                        videoId = url.split('youtu.be/')[1]?.split(/[?&/]/)[0];
                    } else if (url.includes('youtube.com/watch')) {
                        const match = url.match(/[?&]v=([^&]+)/);
                        videoId = match ? match[1] : '';
                    } else if (url.includes('youtube.com/embed/')) {
                        return url.includes('enablejsapi') ? url : `${url}${url.includes('?') ? '&' : '?'}enablejsapi=1&rel=0`;
                    }
                    return videoId ? `https://www.youtube.com/embed/${videoId}?enablejsapi=1&rel=0` : url;
                },

                shareUnit(card) {
                    const url = `${window.location.origin}/micro-learning/${card.sessionSlug}`;
                    if (navigator.share) {
                        navigator.share({ title: card.title, url }).catch(() => {});
                        return;
                    }
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(url).then(() => {
                            this.showToast('🔗 Unit link copied!');
                        }).catch(() => {});
                    }
                },

                showToast(msg) {
                    this.toastMessage = msg;
                    if (this.toastTimeout) clearTimeout(this.toastTimeout);
                    this.toastTimeout = setTimeout(() => { this.toastMessage = ''; }, 2200);
                }
            };
        }
    </script>
</body>
</html>
