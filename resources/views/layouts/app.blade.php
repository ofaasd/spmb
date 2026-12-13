@php
    $profile = $profile ?? \App\Models\SchoolProfile::current();
    $contact = $contact ?? \App\Models\Contact::primary();
    $schoolName = $profile?->school_name ?? "SMP Ma'had Islam Semarang";
    $logoUrl = $profile?->logo ? asset('storage/' . $profile->logo) : asset('images/logo-smp-mahad-islam.png');
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $title ?? 'SPMB') — {{ $schoolName }}</title>
    <link rel="icon" type="image/png" href="{{ $logoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-[#eef3fa] text-[#163a75] font-sans antialiased"
      style="background-image: url('{{ asset('images/bg-islamic-pattern.jpg') }}'); background-repeat: repeat; background-size: 520px auto; background-attachment: fixed;">
    {{-- Top Info Strip --}}
    <div class="bg-[#163a75] text-white text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <span><strong>NPSN:</strong> {{ $profile?->npsn ?? '20328888' }}</span>
                <span class="hidden sm:inline text-white/50">|</span>
                <span><strong>Tahun Ajaran:</strong> {{ $profile?->academic_year ?? '2027/2028' }}</span>
                @if($contact?->phone)
                    <span class="hidden md:inline text-white/50">|</span>
                    <span class="hidden md:inline"><strong>Telp:</strong> {{ $contact->phone }}</span>
                @endif
            </div>
            <div class="flex items-center gap-4">
                @if($contact?->operational_hours)
                    <span class="hidden sm:inline text-white/90">{{ $contact->operational_hours }}</span>
                @endif
                <a href="{{ $contact?->website_url ?? 'https://smp.mahadislam.sch.id' }}" target="_blank" rel="noopener"
                   class="px-3 py-0.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold transition">
                    Website Sekolah ↗
                </a>
                @if($contact?->whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" target="_blank"
                       class="px-3 py-0.5 rounded-full bg-[#f7dc16] text-[#163a75] font-bold hover:bg-[#e5be00] transition">
                        WA Panitia
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b-2 border-[#1f4e9c] shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Brand --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ $logoUrl }}" alt="{{ $schoolName }}" class="h-11 w-11 rounded-xl object-contain bg-white p-0.5 border border-[#cbd5e1] shadow-xs">
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-extrabold text-[#163a75] tracking-tight">{{ $schoolName }}</span>
                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-[#163a75]">Sistem Penerimaan Murid Baru</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1.5">
                    <a href="{{ route('home') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('home') ? 'bg-[#1f4e9c] text-white shadow-sm' : 'text-[#163a75] hover:bg-[#f3f6fb] hover:text-[#163a75]' }}">
                        Beranda
                    </a>
                    <a href="{{ route('profile') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('profile') ? 'bg-[#1f4e9c] text-white shadow-sm' : 'text-[#163a75] hover:bg-[#f3f6fb] hover:text-[#163a75]' }}">
                        Profile
                    </a>
                    <a href="{{ route('steps') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('steps') ? 'bg-[#1f4e9c] text-white shadow-sm' : 'text-[#163a75] hover:bg-[#f3f6fb] hover:text-[#163a75]' }}">
                        Tahapan Pendaftaran
                    </a>
                    <a href="{{ route('registration.form') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('registration.form') ? 'bg-[#1f4e9c] text-white shadow-sm' : 'text-[#163a75] hover:bg-[#f3f6fb] hover:text-[#163a75]' }}">
                        Form Pendaftaran
                    </a>
                </nav>

                {{-- Rightmost Login / Student Portal Button --}}
                <div class="hidden md:flex items-center gap-2">
                    @auth
                        <a href="{{ route('student.dashboard') }}"
                           class="inline-flex items-center px-5 py-2 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-sm font-bold shadow-sm transition-all duration-200">
                            Portal Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full border border-[#cbd5e1] hover:bg-[#f3f6fb] text-[#163a75] text-sm font-semibold transition-all duration-200">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-6 py-2 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition-all duration-200">
                            Login
                        </a>
                    @endauth
                </div>

                {{-- Mobile Menu Toggle --}}
                <button @click="open = !open" type="button" class="md:hidden p-2 rounded-xl text-[#163a75] hover:bg-[#f3f6fb] transition" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="open" x-transition class="md:hidden pb-4 space-y-1.5 border-t border-[#f3f6fb] pt-3">
                <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#163a75] hover:bg-[#f3f6fb]">Beranda</a>
                <a href="{{ route('profile') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#163a75] hover:bg-[#f3f6fb]">Profile</a>
                <a href="{{ route('steps') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#163a75] hover:bg-[#f3f6fb]">Tahapan Pendaftaran</a>
                <a href="{{ route('registration.form') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#163a75] hover:bg-[#f3f6fb]">Form Pendaftaran</a>
                @auth
                    <a href="{{ route('student.dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-bold bg-[#f7dc16] text-[#163a75] text-center">Portal Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold text-[#e74c3c] hover:bg-[#f3f6fb]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2.5 rounded-xl text-sm font-bold bg-[#1f4e9c] text-white text-center">Login Calon Murid</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="rounded-2xl bg-[#27ae60] text-white px-5 py-3.5 text-sm font-semibold shadow-sm">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Back to Top Button (Smooth Scroll) --}}
    <button id="back-to-top" type="button" aria-label="Kembali ke atas"
            class="fixed bottom-6 right-6 z-40 h-12 w-12 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white shadow-lg flex items-center justify-center transition-all duration-300 opacity-0 pointer-events-none translate-y-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    {{-- Modern Rounded Footer --}}
    <footer class="bg-[#163a75] text-[#f3f6fb] mt-16 rounded-t-3xl border-t-4 border-[#f7dc16]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ $logoUrl }}" alt="{{ $schoolName }}" class="h-12 w-12 rounded-2xl object-contain bg-white p-1 shadow-sm">
                    <div>
                        <p class="font-bold text-white">{{ $schoolName }}</p>
                        <p class="text-xs text-[#cbd5e1]">NPSN: {{ $profile?->npsn ?? '-' }} • Akreditasi {{ $profile?->accreditation ?? 'A' }}</p>
                    </div>
                </div>
                <p class="text-sm text-[#cbd5e1] leading-relaxed">
                    {{ $profile?->tagline ?? "Membentuk Generasi Qur'ani, Berakhlak Mulia, dan Unggul dalam Prestasi." }}
                </p>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#f7dc16] mb-3">Navigasi Portal</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-[#f7dc16] transition">Beranda</a></li>
                    <li><a href="{{ route('profile') }}" class="hover:text-[#f7dc16] transition">Profile Sekolah</a></li>
                    <li><a href="{{ route('steps') }}" class="hover:text-[#f7dc16] transition">Tahapan Pendaftaran</a></li>
                    <li><a href="{{ route('registration.form') }}" class="hover:text-[#f7dc16] transition">Form Pendaftaran</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-[#f7dc16] transition">Login Calon Murid</a></li>
                    <li><a href="{{ $contact?->website_url ?? 'https://smp.mahadislam.sch.id' }}" target="_blank" rel="noopener" class="hover:text-[#f7dc16] transition">Website Utama Sekolah ↗</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#f7dc16] mb-3">Sekretariat SPMB</h3>
                <p class="text-sm text-[#cbd5e1] mb-2">{{ $contact?->address ?? 'Kota Semarang, Jawa Tengah' }}</p>
                @if($contact?->phone)
                    <p class="text-sm text-[#cbd5e1]">Telp: {{ $contact->phone }}</p>
                @endif
                @if($contact?->email)
                    <p class="text-sm text-[#cbd5e1]">Email: {{ $contact->email }}</p>
                @endif
                @if($contact?->operational_hours)
                    <p class="text-xs text-[#95a5a6] mt-2">{{ $contact->operational_hours }}</p>
                @endif
            </div>
        </div>
        <div class="bg-[#102a56] py-4 text-center text-xs text-[#95a5a6]">
            &copy; {{ date('Y') }} {{ $schoolName }} — Sistem Penerimaan Murid Baru (SPMB).
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')
</body>
</html>
