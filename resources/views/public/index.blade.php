<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bio-Link | Web, Mobile & IoT Developer</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* Modifikasi Pattern Background untuk Dark Mode */
        .bg-grid-pattern {
            background-color: #121212;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        /* Animasi Marquee / Ticker */
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 15s linear infinite;
        }

        /* Animasi Mengapung (Floating Badges) */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(var(--tw-rotate)); }
            50% { transform: translateY(-12px) rotate(calc(var(--tw-rotate) + 5deg)); }
        }
        .animate-float-slow {
            animation: float 4s ease-in-out infinite;
        }
        .animate-float-fast {
            animation: float 2.5s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-grid-pattern min-h-screen font-sans antialiased text-white pb-20 pt-8">

    <!-- 1. ANIMASI MARQUEE TICKER (Paling Atas) -->
    <div class="fixed top-0 left-0 w-full bg-[#FFEA00] border-b-4 border-white z-50 overflow-hidden flex items-center h-8 shadow-[0px_4px_0px_0px_#ffffff]">
        <div class="animate-marquee whitespace-nowrap flex items-center">
            <span class="text-black font-black text-xs uppercase tracking-widest mx-4">
                /// READY FOR COLLABORATION /// SYSTEM ONLINE /// WEB, MOBILE & IOT /// KEEP BUILDING /// READY FOR COLLABORATION /// SYSTEM ONLINE /// WEB, MOBILE & IOT /// KEEP BUILDING 
            </span>
            <span class="text-black font-black text-xs uppercase tracking-widest mx-4">
                /// READY FOR COLLABORATION /// SYSTEM ONLINE /// WEB, MOBILE & IOT /// KEEP BUILDING /// READY FOR COLLABORATION /// SYSTEM ONLINE /// WEB, MOBILE & IOT /// KEEP BUILDING 
            </span>
        </div>
    </div>

    <main class="max-w-md mx-auto pt-12 px-4 flex flex-col items-center relative">

        <!-- 2. STIKER MELAYANG (Floating Badges) -->
        <div class="absolute top-24 left-2 w-10 h-10 bg-[#FF00FF] border-2 border-white rounded-none shadow-[2px_2px_0px_0px_#ffffff] flex items-center justify-center rotate-12 animate-float-slow z-0">
             <i data-lucide="star" class="w-6 h-6 text-white fill-white"></i>
        </div>
        <div class="absolute top-40 right-4 w-12 h-12 bg-[#00FFFF] border-2 border-white rounded-full shadow-[2px_2px_0px_0px_#ffffff] flex items-center justify-center -rotate-12 animate-float-fast z-0">
             <i data-lucide="code" class="w-6 h-6 text-black stroke-[3]"></i>
        </div>

        <!-- BAGIAN PROFIL -->
        <div class="relative mb-6 z-10">
            <div
                class="w-24 h-24 rounded-full border-4 border-white overflow-hidden shadow-[4px_4px_0px_0px_#39FF14] bg-zinc-800">
                <img src="https://ui-avatars.com/api/?name=Dev+Tech&background=18181b&color=fff&size=200" alt="Profile"
                    class="w-full h-full object-cover">
            </div>

            <!-- 3. INDIKATOR ONLINE (Animasi Denyut / Pulse) -->
            <div class="absolute bottom-1 -right-1 w-7 h-7 bg-[#39FF14] border-2 border-white rounded-full flex items-center justify-center shadow-[2px_2px_0px_0px_#ffffff]">
                <div class="w-4 h-4 bg-white rounded-full animate-ping opacity-75 absolute"></div>
                <div class="w-2.5 h-2.5 bg-white rounded-full relative"></div>
            </div>
        </div>

        <h1 class="text-xl font-black mb-2 text-center tracking-tight text-white relative z-10">@dev.tech</h1>

        <p class="text-center text-sm font-extrabold px-6 mb-6 text-zinc-300 relative z-10">
            Jasa Pembuatan Product Digital & Hardware <br>
            <span class="text-[#00FFFF] font-black">Web</span> (Laravel) •
            <span class="text-[#FF00FF] font-black">Mobile</span> (Flutter) •
            <span class="text-[#39FF14] font-black">IoT</span> (ESP32)
        </p>

        <!-- SOSIAL MEDIA -->
        <div class="flex items-center gap-4 mb-8 relative z-10">
            <a href="#"
                class="p-2 bg-zinc-900 rounded-full border-2 border-white shadow-[2px_2px_0px_0px_#ffffff] hover:-translate-y-1 transition-transform text-white"><i
                    data-lucide="github" class="w-5 h-5"></i></a>
            <a href="#"
                class="p-2 bg-zinc-900 rounded-full border-2 border-white shadow-[2px_2px_0px_0px_#ffffff] hover:-translate-y-1 transition-transform text-white"><i
                    data-lucide="linkedin" class="w-5 h-5"></i></a>
            <a href="#"
                class="p-2 bg-zinc-900 rounded-full border-2 border-white shadow-[2px_2px_0px_0px_#ffffff] hover:-translate-y-1 transition-transform text-white"><i
                    data-lucide="mail" class="w-5 h-5"></i></a>
        </div>

        <div class="w-full space-y-4 relative z-10">

            <!-- TOMBOL CONTACT DETAILS -->
            <button onclick="openModal()" class="w-full relative group">
                <div class="absolute inset-0 bg-[#FF00FF] rounded-3xl translate-y-1.5 translate-x-1.5 transition-transform group-active:translate-y-0.5 group-active:translate-x-0.5"></div>
                <div
                    class="relative w-full bg-zinc-900 border-2 border-white rounded-3xl p-4 flex flex-col items-center justify-center transition-transform group-active:translate-y-1.5 group-active:translate-x-1.5">
                    <span class="font-black text-white text-lg">Contact details</span>
                    <span class="text-xs font-bold text-zinc-400 flex items-center gap-1 mt-1">
                        <i data-lucide="user" class="w-3 h-3"></i> Hubungi Developer
                    </span>
                </div>
            </button>

            <!-- LOOPING LINK CARD -->
            @foreach ($links as $link)
                <div class="w-full relative group block">

                    <!-- Shadow Kotak Tautan (Cyan Neon) -->
                    <div class="absolute inset-0 bg-[#00FFFF] rounded-3xl translate-y-1.5 translate-x-1.5 transition-transform group-active:translate-y-0.5 group-active:translate-x-0.5"></div>
                    
                    <!-- Base Kotak Tautan -->
                    <div class="relative w-full bg-zinc-900 border-2 border-white rounded-3xl p-4 flex items-center transition-transform group-active:translate-y-1.5 group-active:translate-x-1.5">

                        <!-- Area Tautan -->
                        <a href="{{ route('public.redirect', $link->id) }}" target="_blank" rel="noopener noreferrer" class="flex-1 flex items-center justify-center relative h-10 cursor-pointer">
                            
                            @if ($link->image)
                                <img src="{{ asset('storage/' . $link->image) }}"
                                    class="w-10 h-10 object-cover rounded-xl border-2 border-white absolute left-0 bg-zinc-800">
                            @else
                                <div class="w-10 h-10 bg-zinc-800 border-2 border-white rounded-xl flex items-center justify-center absolute left-0 shadow-[2px_2px_0px_0px_#ffffff]">
                                    <i data-lucide="link" class="w-5 h-5 text-white stroke-[3]"></i>
                                </div>
                            @endif

                            <span class="w-full text-center font-black text-white text-base px-14 truncate">{{ $link->title }}</span>
                        </a>

                        <!-- Fitur Copy To Clipboard -->
                        <button onclick="copyToClipboard('{{ route('public.redirect', $link->id) }}', this)" 
                                class="absolute right-4 w-10 h-10 shrink-0 bg-zinc-800 border-2 border-white rounded-xl flex items-center justify-center shadow-[2px_2px_0px_0px_#39FF14] hover:bg-zinc-700 active:translate-y-0.5 active:translate-x-0.5 active:shadow-none transition-all z-10">
                            <i data-lucide="copy" class="w-4 h-4 text-white copy-icon"></i>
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

    {{-- MODAL CONTACT DETAILS (Dark Mode Edit) --}}
    <div id="contact-modal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">

        <!-- Overlay Gelap -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeModal()"></div>

        <div id="modal-content"
            class="absolute bottom-0 left-0 right-0 bg-[#121212] border-t-4 border-white rounded-t-[2rem] p-6 max-w-md mx-auto h-auto max-h-[85vh] overflow-y-auto pb-10 flex flex-col shadow-[0px_-8px_0px_0px_#00FFFF] translate-y-full transition-transform duration-300">

            <div class="w-12 h-1.5 bg-zinc-700 rounded-full mx-auto mb-6 shrink-0"></div>

            <div class="text-center mb-6">
                <h2 class="text-sm font-extrabold text-[#00FFFF] uppercase tracking-widest">Contact Details</h2>
                <h3 class="text-2xl font-black text-white mt-2">Dev Tech Solutions</h3>
                <p class="text-xs font-bold text-zinc-400 mt-1">Web, Mobile, & IoT Developer</p>
            </div>

            <!-- Kotak Info -->
            <div
                class="bg-zinc-900 border-2 border-white rounded-2xl p-5 mb-6 space-y-4 shadow-[4px_4px_0px_0px_#39FF14]">
                
                <div class="flex items-center gap-3 border-b-2 border-dashed border-zinc-700 pb-4">
                    <div class="p-2 bg-[#00FFFF] border-2 border-black rounded-lg"><i data-lucide="mail"
                            class="w-4 h-4 text-black"></i></div>
                    <p class="font-extrabold text-sm text-white truncate">dev.tech@gmail.com</p>
                </div>
                
                <div class="flex items-center gap-3 border-b-2 border-dashed border-zinc-700 pb-4">
                    <div class="p-2 bg-[#39FF14] border-2 border-black rounded-lg"><i data-lucide="phone"
                            class="w-4 h-4 text-black"></i></div>
                    <p class="font-extrabold text-sm text-white truncate">+62 812-3456-7890</p>
                </div>
                
                <div class="flex items-start gap-3">
                    <div class="p-2 bg-[#FFEA00] border-2 border-black rounded-lg mt-1"><i data-lucide="clock"
                            class="w-4 h-4 text-black"></i></div>
                    <div>
                        <p class="font-extrabold text-sm text-white">Senin - Jumat: 09:00 - 17:00</p>
                        <p class="font-extrabold text-xs text-zinc-400 mt-0.5">Weekend: By Appointment</p>
                    </div>
                </div>
            </div>

            <!-- Warning Box -->
            <div
                class="bg-zinc-800 border-2 border-white p-4 rounded-xl flex gap-3 mb-6 shadow-[2px_2px_0px_0px_#FFEA00]">
                <i data-lucide="info" class="w-5 h-5 shrink-0 mt-0.5 text-[#FFEA00]"></i>
                <p class="text-[11px] font-bold text-zinc-300 leading-relaxed">
                    Browser Anda mungkin tidak mendukung download VCF otomatis. Silakan salin nomor secara manual.
                </p>
            </div>

            <!-- Tombol Action Bawah -->
            <div class="mt-auto flex gap-3">
                <button
                    class="flex-1 bg-white text-black font-black py-4 rounded-xl hover:bg-zinc-200 transition-colors border-2 border-white shadow-[4px_4px_0px_0px_#FF00FF] active:translate-y-1 active:translate-x-1 active:shadow-none">
                    Save contact
                </button>
                <button onclick="closeModal()"
                    class="w-14 h-14 shrink-0 bg-zinc-900 border-2 border-white rounded-xl flex items-center justify-center shadow-[4px_4px_0px_0px_#FFEA00] hover:bg-zinc-800 active:translate-y-1 active:translate-x-1 active:shadow-none transition-all">
                    <i data-lucide="x" class="w-6 h-6 stroke-[3] text-[#FFEA00]"></i>
                </button>
            </div>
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

        function copyToClipboard(url, btnElement) {
            navigator.clipboard.writeText(url).then(() => {
                const icon = btnElement.querySelector('i');
                
                icon.setAttribute('data-lucide', 'check');
                icon.classList.remove('text-white');
                icon.classList.add('text-[#39FF14]'); 
                lucide.createIcons(); 

                setTimeout(() => {
                    icon.setAttribute('data-lucide', 'copy');
                    icon.classList.remove('text-[#39FF14]');
                    icon.classList.add('text-white');
                    lucide.createIcons();
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin text: ', err);
                alert("Gagal menyalin tautan.");
            });
        }
    </script>
</body>

</html>