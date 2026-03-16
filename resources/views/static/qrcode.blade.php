@include('layouts.app')
@include('layouts.header')

<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Complete Your Order - Jippy Mart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet"/>
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .store-card.playstore { background: linear-gradient(145deg, #f0faf3, #e0f5e7); border: 2px solid #22C55E; }
        .store-card.appstore  { background: linear-gradient(145deg, #f0f5ff, #e8eeff); border: 2px solid #4F7CFF; }
        .btn-play  { background: #16A34A; box-shadow: 0 4px 14px rgba(34,197,94,0.35); }
        .btn-play:hover  { box-shadow: 0 6px 20px rgba(34,197,94,0.5); transform: translateY(-2px); }
        .btn-apple { background: #2E5FF5; box-shadow: 0 4px 14px rgba(79,124,255,0.35); }
        .btn-apple:hover { box-shadow: 0 6px 20px rgba(79,124,255,0.5); transform: translateY(-2px); }
        .highlight-ring {
            position: absolute; top: -24px; right: -24px;
            width: 80px; height: 80px; border-radius: 50%; opacity: 0.12;
        }
        .store-card.playstore .highlight-ring { background: #22C55E; }
        .store-card.appstore  .highlight-ring { background: #4F7CFF; }
    </style>
</head>
<body class="bg-[#FFF7F0] min-h-screen flex items-center justify-center px-4 py-10">

<div class="bg-white shadow-xl rounded-3xl p-10 max-w-lg mx-auto w-full text-center border border-[#FFD6B0]">

    {{-- Header --}}
    <span class="inline-block bg-[#FFF0E0] text-[#D45E00] text-xs font-extrabold tracking-widest uppercase px-4 py-1 rounded-full mb-4">
        Jippy Mart
    </span>
    <h1 class="text-2xl font-black text-gray-900 leading-tight mb-2">
        Order via the <span class="text-orange-600">Jippy Mart</span> App
    </h1>
    <p class="text-gray-500 text-sm leading-relaxed mb-8">
        For smooth delivery &amp; the best experience,<br/>
        place your order directly from our app.
    </p>

    {{-- Store Cards --}}
    <div class="grid grid-cols-2 gap-4 mb-6">

        {{-- Play Store --}}
        <div class="store-card playstore relative rounded-2xl p-6 flex flex-col items-center gap-3 overflow-hidden">
            <div class="highlight-ring"></div>
            <span class="bg-orange-500 text-white text-xs font-extrabold tracking-widest uppercase px-3 py-1 rounded-full z-10">
                Play Store
            </span>
            <div class="bg-white rounded-xl p-2 border border-gray-100 z-10">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?data=https://play.google.com/store/apps/details?id=com.jippymart.customer&size=200x200"
                    alt="Play Store QR Code"
                    class="w-36 h-36 rounded-md block"
                />
            </div>
            <p class="text-gray-400 text-xs z-10">Scan to download</p>

            <a href="https://play.google.com/store/apps/details?id=com.jippymart.customer"
            target="_blank"
            class="btn-play z-10 w-full flex items-center justify-center gap-2 text-white text-sm font-extrabold px-4 py-3 rounded-xl transition-all duration-150"
            ><span>Click Now</span></a>
            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                <path d="M3 20.5v-17a1 1 0 011.5-.87l15 8.5a1 1 0 010 1.74l-15 8.5A1 1 0 013 20.5z"/>
            </svg>
            Download
            </a>
        </div>

        {{-- App Store --}}
        <div class="store-card appstore relative rounded-2xl p-6 flex flex-col items-center gap-3 overflow-hidden">
            <div class="highlight-ring"></div>
            <span class="bg-green-500 text-white text-xs font-extrabold tracking-widest uppercase px-3 py-1 rounded-full z-10">
                App Store
            </span>
            <div class="bg-white rounded-xl p-2 border border-gray-100 z-10">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?data=https://apps.apple.com/in/app/jippy-mart/id6755069616&size=200x200"
                    alt="App Store QR Code"
                    class="w-36 h-36 rounded-md block"
                />
            </div>
            <p class="text-gray-400 text-xs z-10">Scan to download</p>

            <a href="https://apps.apple.com/in/app/jippy-mart/id6755069616"
            target="_blank"
            class="btn-primary z-10 w-full flex items-center justify-center gap-2 text-white text-sm font-extrabold px-4 py-3 rounded-xl transition-all duration-150"><span>Click Now</span></a>
            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/>
            </svg>
            Download
        </div>

    </div>

    {{-- Footer Note --}}
    <hr class="border-dashed border-[#F5D5B0] mb-4"/>
    <p class="text-sm text-gray-400">
        Already have the app?
        <span class="text-[#4F7CFF] font-bold">Open it and place your order!</span>
    </p>

</div>

</body>
</html>

@include('layouts.footer')
