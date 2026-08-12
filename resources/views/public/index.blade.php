<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Fisch Hub | Deep Sea Roblox Directory</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Manrope:wght@400;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Fredoka', 'sans-serif'],
                        body: ['Manrope', 'sans-serif'],
                        mono: ['Space Mono', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        /* ===== Kedalaman laut sebagai latar utama ===== */
        .bg-ocean-depth {
            background: radial-gradient(ellipse 120% 55% at 50% -10%,
                #123B4D 0%,
                #06141F 48%,
                #030A10 100%);
        }

        /* ===== Cahaya caustic (bias cahaya di bawah air) ===== */
        @keyframes causticShift {
            0%, 100% { transform: translate(-4%, -4%) scale(1); opacity: .35; }
            50% { transform: translate(4%, 4%) scale(1.18); opacity: .55; }
        }
        .caustic-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            mix-blend-mode: screen;
            background:
                radial-gradient(circle at 18% 25%, rgba(94, 234, 212, 0.14), transparent 42%),
                radial-gradient(circle at 82% 15%, rgba(242, 184, 75, 0.09), transparent 45%),
                radial-gradient(circle at 50% 85%, rgba(94, 234, 212, 0.10), transparent 50%);
            animation: causticShift 16s ease-in-out infinite;
        }

        /* ===== Gelembung naik ===== */
        @keyframes rise {
            0%   { transform: translateY(0) translateX(0); opacity: 0; }
            10%  { opacity: .55; }
            85%  { opacity: .3; }
            100% { transform: translateY(-115vh) translateX(18px); opacity: 0; }
        }
        .bubble {
            position: absolute;
            bottom: -40px;
            border-radius: 9999px;
            border: 1.5px solid rgba(94, 234, 212, 0.35);
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.25), rgba(94,234,212,0.05));
            animation: rise linear infinite;
        }

        /* ===== Stiker mengapung ===== */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(var(--tw-rotate)); }
            50% { transform: translateY(-12px) rotate(calc(var(--tw-rotate) + 5deg)); }
        }
        .animate-float-slow { animation: float 4.5s ease-in-out infinite; }
        .animate-float-fast { animation: float 2.8s ease-in-out infinite; }

        /* ===== Cincin gauge kedalaman di avatar ===== */
        @keyframes gaugeSpin {
            100% { transform: rotate(360deg); }
        }
        .gauge-ring { animation: gaugeSpin 20s linear infinite; }

        /* ===== Jarum sonar pada HUD kedalaman ===== */
        @keyframes sonarSweep {
            0% { transform: rotate(0deg); opacity: .9; }
            100% { transform: rotate(360deg); opacity: .9; }
        }
        .sonar-needle { animation: sonarSweep 4s linear infinite; transform-origin: center; }

        @keyframes blinkDot {
            0%, 100% { opacity: 1; }
            50% { opacity: .25; }
        }
        .blink-dot { animation: blinkDot 1.8s ease-in-out infinite; }
    </style>
</head>

<body class="bg-ocean-depth min-h-screen font-body antialiased text-[#EAF6F5] pb-20 relative overflow-x-hidden">

    <!-- LAPISAN CAHAYA CAUSTIC -->
    <div class="caustic-layer"></div>

    <!-- LAPISAN GELEMBUNG -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <span class="bubble" style="left:6%; width:8px; height:8px; animation-duration:9s; animation-delay:0s;"></span>
        <span class="bubble" style="left:15%; width:14px; height:14px; animation-duration:13s; animation-delay:2s;"></span>
        <span class="bubble" style="left:28%; width:6px; height:6px; animation-duration:8s; animation-delay:4s;"></span>
        <span class="bubble" style="left:38%; width:10px; height:10px; animation-duration:11s; animation-delay:1s;"></span>
        <span class="bubble" style="left:50%; width:18px; height:18px; animation-duration:15s; animation-delay:6s;"></span>
        <span class="bubble" style="left:62%; width:7px; height:7px; animation-duration:10s; animation-delay:3s;"></span>
        <span class="bubble" style="left:74%; width:12px; height:12px; animation-duration:12s; animation-delay:5s;"></span>
        <span class="bubble" style="left:85%; width:9px; height:9px; animation-duration:9.5s; animation-delay:2.5s;"></span>
        <span class="bubble" style="left:92%; width:15px; height:15px; animation-duration:14s; animation-delay:7s;"></span>
        <span class="bubble" style="left:20%; width:11px; height:11px; animation-duration:10.5s; animation-delay:8s;"></span>
    </div>

    <div class="relative z-10">

        <!-- HUD TELEMETRI KEDALAMAN (pengganti ticker) -->
        <div class="w-full bg-[#0B2B3B]/80 border-b border-[#1F5C63] backdrop-blur-sm px-4 py-2.5 flex items-center justify-center gap-4 sm:gap-6 relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.06] pointer-events-none"
                 style="background-image: repeating-linear-gradient(90deg, #5EEAD4 0 1px, transparent 1px 24px);"></div>

            <div class="flex items-center gap-1.5 relative z-10">
                <svg viewBox="0 0 20 20" class="w-3.5 h-3.5">
                    <circle cx="10" cy="10" r="8" fill="none" stroke="#5EEAD4" stroke-width="1" opacity=".35"></circle>
                    <line x1="10" y1="10" x2="10" y2="3" stroke="#5EEAD4" stroke-width="1.4" class="sonar-needle" stroke-linecap="round"></line>
                </svg>
                <span class="font-mono text-[10px] tracking-widest text-[#9FC9C4] uppercase">Depth <span class="text-[#5EEAD4] font-bold">-482m</span></span>
            </div>

            <span class="w-1 h-1 rounded-full bg-[#F2B84B]/60 relative z-10"></span>

            <div class="flex items-center gap-1.5 relative z-10">
                <i data-lucide="thermometer" class="w-3.5 h-3.5 text-[#F2B84B]"></i>
                <span class="font-mono text-[10px] tracking-widest text-[#9FC9C4] uppercase">Temp <span class="text-[#F2B84B] font-bold">4°C</span></span>
            </div>

            <span class="w-1 h-1 rounded-full bg-[#5EEAD4]/60 relative z-10 hidden sm:block"></span>

            <div class="hidden sm:flex items-center gap-1.5 relative z-10">
                <span class="w-2 h-2 rounded-full bg-[#5EEAD4] blink-dot"></span>
                <span class="font-mono text-[10px] tracking-widest text-[#9FC9C4] uppercase">Signal <span class="text-[#5EEAD4] font-bold">Stable</span></span>
            </div>
        </div>

        <!-- GARIS AIR / PEMISAH GELOMBANG -->
        <svg viewBox="0 0 1440 60" class="w-full h-8 block" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="waveGrad" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%" stop-color="#F2B84B" />
                    <stop offset="100%" stop-color="#1F5C63" />
                </linearGradient>
            </defs>
            <path d="M0,20 C240,60 480,0 720,20 C960,40 1200,0 1440,20 L1440,60 L0,60 Z" fill="url(#waveGrad)" opacity="0.35"></path>
            <path d="M0,30 C240,10 480,50 720,30 C960,10 1200,50 1440,30 L1440,60 L0,60 Z" fill="#06141F"></path>
        </svg>

        <main class="max-w-md mx-auto -mt-1 px-4 pb-8 flex flex-col items-center relative z-10">

            <!-- STIKER MELAYANG -->
            <div class="absolute top-16 left-2 w-10 h-10 bg-[#F2B84B] rounded-lg border-2 border-[#06141F] shadow-[0_0_18px_-4px_rgba(242,184,75,0.6)] flex items-center justify-center rotate-12 animate-float-slow z-0">
                <i data-lucide="anchor" class="w-5 h-5 text-[#06141F] stroke-[2.5]"></i>
            </div>
            <div class="absolute top-32 right-3 w-11 h-11 bg-[#5EEAD4] rounded-full border-2 border-[#06141F] shadow-[0_0_18px_-4px_rgba(94,234,212,0.6)] flex items-center justify-center -rotate-12 animate-float-fast z-0">
                <i data-lucide="fish" class="w-5 h-5 text-[#06141F] stroke-[2.5]"></i>
            </div>
            <div class="absolute top-[26rem] left-1 w-9 h-9 bg-[#FF7A59] rounded-lg border-2 border-[#06141F] shadow-[0_0_16px_-4px_rgba(255,122,89,0.55)] flex items-center justify-center rotate-6 animate-float-slow z-0 hidden sm:flex">
                <i data-lucide="gem" class="w-4 h-4 text-[#06141F] stroke-[2.5]"></i>
            </div>

            <!-- BAGIAN PROFIL -->
            <div class="relative mb-5 mt-4 z-10">
                <div class="absolute -inset-2 rounded-full border-2 border-dashed border-[#F2B84B]/60 gauge-ring"></div>
                <div class="relative w-24 h-24 rounded-full border-[3px] border-[#1F5C63] overflow-hidden bg-[#0B2B3B] shadow-[0_0_28px_-6px_rgba(94,234,212,0.55)]">
                    <img src="{{ asset('images/rosblos.jpg') }}" alt="Profile"
                     class="w-full h-full object-cover">
                </div>

                <!-- INDIKATOR ONLINE -->
                <div class="absolute bottom-0 -right-1 w-6 h-6 bg-[#0B2B3B] border-2 border-[#5EEAD4] rounded-full flex items-center justify-center">
                    <div class="w-3.5 h-3.5 bg-[#5EEAD4] rounded-full animate-ping opacity-70 absolute"></div>
                    <div class="w-2 h-2 bg-[#5EEAD4] rounded-full relative"></div>
                </div>
            </div>

            <span class="font-mono text-[10px] tracking-[0.3em] text-[#5EEAD4] uppercase mb-2 relative z-10">[ Deep&nbsp;Sea&nbsp;Profile ]</span>

            <h1 class="text-2xl font-display font-semibold mb-2 text-center tracking-tight text-white relative z-10 flex items-center justify-center gap-1.5">
                @flooo_648
                <span class="inline-flex items-center justify-center w-5 h-5 bg-[#5EEAD4] rounded-full border-2 border-[#06141F] shadow-[0_0_10px_-2px_rgba(94,234,212,0.85)]" title="Verified Angler">
                    <i data-lucide="check" class="w-3 h-3 text-[#06141F] stroke-[3]"></i>
                </span>
            </h1>

            <p class="text-center text-sm font-medium px-6 mb-4 text-[#9FC9C4] relative z-10 leading-relaxed">
                Roblox Fisch Player & Item Collector <br>
                <span class="text-[#5EEAD4] font-bold">Wiki</span> & Values •
                <span class="text-[#F2B84B] font-bold">Codes</span> & Updates •
                <span class="text-[#FF7A59] font-bold">Roblox</span> Mabar
            </p>

            {{--
                BADGE STATUS — sekarang dinamis.
                Kirim variabel $badges dari controller berupa array/collection objek dengan
                properti: label (wajib), icon (opsional, nama ikon lucide.dev), color (opsional, hex).
                Contoh dari controller:
                    $badges = [
                        (object)['label' => 'Verified', 'icon' => 'badge-check', 'color' => '#5EEAD4'],
                        (object)['label' => 'Active Angler', 'icon' => 'anchor', 'color' => '#F2B84B'],
                    ];
                Kalau $badges tidak dikirim, akan otomatis pakai 2 badge default di bawah ini.
            --}}
            <div class="flex items-center flex-wrap justify-center gap-2 mb-6 relative z-10">
                @forelse (($badges ?? []) as $badge)
                    <span class="inline-flex items-center gap-1.5 bg-[#0B2B3B] rounded-full px-3 py-1"
                          style="border:1px solid {{ ($badge->color ?? '#5EEAD4') . '80' }}; box-shadow:0 0 12px -5px {{ ($badge->color ?? '#5EEAD4') . '99' }};">
                        <i data-lucide="{{ $badge->icon ?? 'badge-check' }}" class="w-3.5 h-3.5" style="color: {{ $badge->color ?? '#5EEAD4' }};"></i>
                        <span class="font-mono text-[10px] tracking-widest text-[#EAF6F5] uppercase">{{ $badge->label }}</span>
                    </span>
                @empty
                    <span class="inline-flex items-center gap-1.5 bg-[#0B2B3B] border border-[#5EEAD4]/50 rounded-full px-3 py-1 shadow-[0_0_12px_-5px_rgba(94,234,212,0.6)]">
                        <i data-lucide="badge-check" class="w-3.5 h-3.5 text-[#5EEAD4]"></i>
                        <span class="font-mono text-[10px] tracking-widest text-[#EAF6F5] uppercase">Verified</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 bg-[#0B2B3B] border border-[#F2B84B]/50 rounded-full px-3 py-1 shadow-[0_0_12px_-5px_rgba(242,184,75,0.55)]">
                        <i data-lucide="anchor" class="w-3.5 h-3.5 text-[#F2B84B]"></i>
                        <span class="font-mono text-[10px] tracking-widest text-[#EAF6F5] uppercase">Active Angler</span>
                    </span>
                @endforelse
            </div>

            <!-- SOSIAL MEDIA -->
            <div class="flex items-center gap-3 mb-8 relative z-10">
                <a href="#"
                    class="p-2.5 bg-[#0B2B3B] rounded-full border-2 border-[#F2B84B]/50 shadow-[0_0_14px_-5px_rgba(242,184,75,0.5)] hover:-translate-y-1 hover:border-[#5EEAD4] transition-all text-[#EAF6F5]"><i
                        data-lucide="gamepad-2" class="w-5 h-5"></i></a>
                <a href="#"
                    class="p-2.5 bg-[#0B2B3B] rounded-full border-2 border-[#F2B84B]/50 shadow-[0_0_14px_-5px_rgba(242,184,75,0.5)] hover:-translate-y-1 hover:border-[#5EEAD4] transition-all text-[#EAF6F5]"><i
                        data-lucide="message-square" class="w-5 h-5"></i></a>
                <a href="#"
                    class="p-2.5 bg-[#0B2B3B] rounded-full border-2 border-[#F2B84B]/50 shadow-[0_0_14px_-5px_rgba(242,184,75,0.5)] hover:-translate-y-1 hover:border-[#5EEAD4] transition-all text-[#EAF6F5]"><i
                        data-lucide="globe" class="w-5 h-5"></i></a>
            </div>

            <div class="w-full space-y-4 relative z-10">

                <!-- TOMBOL CONTACT DETAILS -->
                <button onclick="openModal()" class="w-full relative group">
                    <div class="relative w-full rounded-2xl border border-[#F2B84B]/70 bg-gradient-to-b from-[#123B4D]/85 to-[#0B2B3B]/85 backdrop-blur-md p-4 flex flex-col items-center justify-center shadow-[0_0_22px_-6px_rgba(242,184,75,0.45)] group-hover:shadow-[0_0_28px_-4px_rgba(242,184,75,0.65)] group-active:scale-[0.99] transition-all">
                        <span class="absolute top-0 left-8 right-8 h-[2px] bg-gradient-to-r from-transparent via-[#F2B84B] to-transparent rounded-full"></span>
                        <i data-lucide="compass" class="w-5 h-5 text-[#F2B84B] mb-1"></i>
                        <span class="font-display font-semibold text-white text-base">Contact & Profile Info</span>
                        <span class="text-[10px] font-mono tracking-widest text-[#9FC9C4] uppercase mt-1">// Informasi Player</span>
                    </div>
                </button>

                <!-- LOOPING LINK CARD -->
                @foreach ($links as $link)
                    <div class="w-full relative group block">
                        <div class="relative w-full rounded-2xl border border-[#1F5C63] bg-[#0B2B3B]/70 backdrop-blur-md p-4 flex items-center shadow-[0_10px_26px_-10px_rgba(0,0,0,0.65)] hover:border-[#5EEAD4]/70 hover:shadow-[0_0_22px_-6px_rgba(94,234,212,0.35)] transition-all">
                            <span class="absolute top-0 left-8 right-8 h-[2px] bg-gradient-to-r from-transparent via-[#F2B84B]/80 to-transparent rounded-full"></span>

                            <a href="{{ route('public.redirect', $link->id) }}" target="_blank" rel="noopener noreferrer" class="flex-1 flex items-center justify-center relative h-10 cursor-pointer">

                                @if ($link->image)
                                    <img src="{{ asset('storage/' . $link->image) }}"
                                        class="w-10 h-10 object-cover rounded-xl border border-[#1F5C63] absolute left-0 bg-[#06141F]">
                                @else
                                    <div class="w-10 h-10 bg-[#06141F] border border-[#F2B84B]/50 rounded-xl flex items-center justify-center absolute left-0">
                                        <i data-lucide="link" class="w-5 h-5 text-[#5EEAD4]"></i>
                                    </div>
                                @endif

                                <span class="w-full text-center font-display font-medium text-white text-base px-14 truncate">{{ $link->title }}</span>
                            </a>

                            <button type="button" onclick="copyToClipboard('{{ route('public.redirect', $link->id) }}', this)"
                                    class="copy-btn absolute right-4 w-10 h-10 shrink-0 bg-[#06141F] border border-[#1F5C63] rounded-xl flex items-center justify-center hover:border-[#5EEAD4] hover:bg-[#0B2B3B] active:scale-95 transition-all z-10">
                                <i data-lucide="copy" class="w-4 h-4 text-[#EAF6F5]"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- PAGINATION -->
            <div class="mt-8 w-full flex justify-center relative z-10">
                {{ $links->links('vendor.pagination.custom-public') }}
            </div>

        </main>
    </div>

    {{-- MODAL INFO --}}
    <div id="contact-modal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">

        <div class="absolute inset-0 bg-[#030A10]/70 backdrop-blur-sm" onclick="closeModal()"></div>

        <div id="modal-content"
            class="absolute bottom-0 left-0 right-0 bg-[#0B2B3B] border-t-2 border-[#F2B84B]/60 rounded-t-[2rem] p-6 max-w-md mx-auto h-auto max-h-[85vh] overflow-y-auto pb-10 flex flex-col shadow-[0_-10px_35px_-8px_rgba(94,234,212,0.25)] translate-y-full transition-transform duration-300">

            <div class="w-12 h-1.5 bg-[#1F5C63] rounded-full mx-auto mb-6 shrink-0"></div>

            <div class="text-center mb-6">
                <h2 class="text-[11px] font-mono font-bold text-[#F2B84B] uppercase tracking-[0.25em]">Player Dive Log</h2>
                <h3 class="text-2xl font-display font-semibold text-white mt-2">flooo_648</h3>
                <p class="text-xs font-medium text-[#9FC9C4] mt-1">Roblox Fisch Community Profile</p>
            </div>

            <div class="bg-[#06141F] border border-[#1F5C63] rounded-2xl p-5 mb-6 space-y-4">

                <div class="flex items-center gap-3 border-b border-dashed border-[#1F5C63] pb-4">
                    <div class="p-2 bg-[#5EEAD4] rounded-lg"><i data-lucide="user"
                            class="w-4 h-4 text-[#06141F]"></i></div>
                    <p class="font-semibold text-sm text-white truncate">Roblox Username: flooo_648</p>
                </div>

                <div class="flex items-center gap-3 border-b border-dashed border-[#1F5C63] pb-4">
                    <div class="p-2 bg-[#F2B84B] rounded-lg"><i data-lucide="shield-check"
                            class="w-4 h-4 text-[#06141F]"></i></div>
                    <p class="font-semibold text-sm text-white truncate">Status: Active Angler</p>
                </div>

                <div class="flex items-start gap-3">
                    <div class="p-2 bg-[#FF7A59] rounded-lg mt-1"><i data-lucide="anchor"
                            class="w-4 h-4 text-[#06141F]"></i></div>
                    <div>
                        <p class="font-semibold text-sm text-white">Main Game: Fisch (Roblox)</p>
                        <p class="font-medium text-xs text-[#9FC9C4] mt-0.5">Open for Mabar & Trading</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#0B2B3B] border border-[#1F5C63] p-4 rounded-xl flex gap-3 mb-6">
                <i data-lucide="info" class="w-5 h-5 shrink-0 mt-0.5 text-[#F2B84B]"></i>
                <p class="text-[11px] font-medium text-[#9FC9C4] leading-relaxed">
                    Pastikan untuk selalu mengecek pembaruan kode dan nilai item Fisch terbaru sebelum melakukan pertukaran di dalam game.
                </p>
            </div>

            <div class="mt-auto flex gap-3">
                <button onclick="closeModal()"
                    class="flex-1 bg-[#F2B84B] text-[#06141F] font-display font-semibold py-4 rounded-xl hover:bg-[#f5c168] transition-colors shadow-[0_0_20px_-6px_rgba(242,184,75,0.55)] active:scale-[0.98]">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- TOAST NOTIFIKASI (dipakai untuk sukses & gagal copy) --}}
    <div id="copy-toast"
        class="fixed bottom-6 left-1/2 z-[60] pointer-events-none"
        style="opacity:0; transform: translate(-50%, 12px); transition: opacity .3s ease, transform .3s ease;">
        <div id="copy-toast-inner"
             class="flex items-center gap-2 bg-[#0B2B3B] text-[#EAF6F5] text-sm font-semibold px-4 py-2.5 rounded-full shadow-[0_8px_26px_-6px_rgba(94,234,212,0.5)]"
             style="border:1px solid rgba(94,234,212,0.6);">
            <i id="copy-toast-icon" data-lucide="check-circle" class="w-4 h-4 text-[#5EEAD4]"></i>
            <span id="copy-toast-text">Tautan berhasil disalin!</span>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const modal = document.getElementById('contact-modal');
        const modalContent = document.getElementById('modal-content');

        function openModal() {
            modal.classList.remove('hidden');
            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modalContent.classList.remove('translate-y-full');
            });
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('opacity-0');
            modalContent.classList.add('translate-y-full');

            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }

        // ===== TOAST =====
        // Di-toggle lewat inline style langsung (bukan cuma class + CSS),
        // supaya tidak tergantung urutan/timing stylesheet yang di-inject Tailwind CDN.
        let toastTimeout;
        function showCopyToast(message, isSuccess = true) {
            const toast = document.getElementById('copy-toast');
            const inner = document.getElementById('copy-toast-inner');
            const text = document.getElementById('copy-toast-text');

            text.textContent = message;
            inner.style.borderColor = isSuccess ? 'rgba(94,234,212,0.6)' : 'rgba(255,122,89,0.7)';

            clearTimeout(toastTimeout);
            toast.style.opacity = '1';
            toast.style.transform = 'translate(-50%, 0)';

            toastTimeout = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%, 12px)';
            }, 2200);
        }

        // ===== COPY LINK =====
        async function copyToClipboard(url, btnElement) {
            try {
                if (navigator.clipboard && navigator.clipboard.writeText && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                    triggerSuccess(btnElement);
                } else {
                    fallbackCopyText(url, btnElement);
                }
            } catch (err) {
                fallbackCopyText(url, btnElement);
            }
        }

        function fallbackCopyText(url, btnElement) {
            const textArea = document.createElement('textarea');
            textArea.value = url;
            textArea.setAttribute('readonly', '');
            textArea.style.position = 'fixed';
            textArea.style.top = '0';
            textArea.style.left = '0';
            textArea.style.opacity = '0';
            document.body.appendChild(textArea);

            const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent);

            try {
                if (isIOS) {
                    const range = document.createRange();
                    range.selectNodeContents(textArea);
                    const selection = window.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                    textArea.setSelectionRange(0, 999999);
                } else {
                    textArea.focus();
                    textArea.select();
                }

                const successful = document.execCommand('copy');
                document.body.removeChild(textArea);

                if (successful) {
                    triggerSuccess(btnElement);
                } else {
                    showCopyToast('Gagal menyalin tautan, coba salin manual.', false);
                }
            } catch (err) {
                document.body.removeChild(textArea);
                showCopyToast('Gagal menyalin tautan, coba salin manual.', false);
            }
        }

        // Ikon sukses diganti via innerHTML (SVG statis), BUKAN lewat lucide.createIcons()
        // ulang. lucide.createIcons() mengganti elemen <i> jadi <svg> baru, jadi referensi
        // lama jadi "mati" dan ikon tidak pernah kembali ke bentuk copy semula.
        function triggerSuccess(btnElement) {
            const originalHTML = btnElement.innerHTML;

            btnElement.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#5EEAD4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><polyline points="20 6 9 17 4 12"></polyline></svg>';

            showCopyToast('Tautan berhasil disalin!', true);

            setTimeout(() => {
                btnElement.innerHTML = originalHTML;
            }, 2000);
        }
    </script>
</body>

</html>