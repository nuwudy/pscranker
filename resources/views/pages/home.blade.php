<!DOCTYPE html>
<html lang="ml" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PSCRanker — PSC റാങ്ക് ലിസ്റ്റുകൾ ഓരോന്നായി കീഴടക്കൂ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Noto+Sans+Malayalam:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        html, body {
            font-family: 'Plus Jakarta Sans', 'Noto Sans Malayalam', sans-serif;
            overscroll-behavior: none;
            -webkit-tap-highlight-color: transparent;
        }
    </style>
</head>
<body class="bg-black text-white antialiased h-[100dvh] w-screen overflow-hidden flex items-center justify-center sm:bg-gradient-to-br sm:from-slate-950 sm:via-slate-900 sm:to-indigo-950">

    {{-- Single-Screen Vertical Video Splash (Full-bleed mobile, 9:16 stage on desktop) --}}
    <main class="relative w-full h-full sm:w-[430px] sm:h-[92dvh] sm:max-h-[860px] sm:rounded-[32px] sm:shadow-[0_25px_70px_-15px_rgba(0,0,0,0.85)] sm:border sm:border-white/15 overflow-hidden bg-slate-950 flex flex-col justify-end">

        {{-- Full-Bleed Vertical Background Video --}}
        <video class="absolute inset-0 w-full h-full object-cover z-0"
               autoplay
               muted
               loop
               playsinline
               preload="auto">
            <source src="https://pscranker.com/storage/media/videos/video-project-40-5-1796660431.mp4" type="video/mp4">
        </video>

        {{-- Bottom Gradient Scrim for Crisp Headline & Button Contrast --}}
        <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-black/85 via-black/25 to-black/15"></div>

        {{-- Hero Content: Headline + Start Now Button ONLY --}}
        <section class="relative z-20 flex flex-col items-center text-center px-6 pb-[136px] sm:pb-24">
            <h1 class="text-[28px] sm:text-[32px] font-extrabold text-white leading-[1.35] tracking-tight drop-shadow-[0_4px_20px_rgba(0,0,0,0.85)] mb-7 max-w-sm">
                PSC റാങ്ക് ലിസ്റ്റുകൾ ഓരോന്നായി കീഴടക്കൂ
            </h1>

            <a href="{{ route('app.hub') }}"
               class="w-full max-w-[270px] py-4 px-8 rounded-full bg-gradient-to-r from-[#0052FF] via-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold text-base tracking-wide shadow-[0_12px_36px_rgba(0,82,255,0.5)] border border-white/25 flex items-center justify-center gap-2 transition active:scale-95">
                <span>Start now</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </section>

        {{-- Floating Sticky Home & Support Bar --}}
        <x-app-bottom-bar />

    </main>
</body>
</html>
