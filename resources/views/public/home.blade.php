@extends('layouts.app')

@section('title', 'Beranda SPMB')

@section('content')
    {{-- 1. SLIDESHOW (Modern Rounded Container) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <section
            x-data="{
                active: 0,
                total: {{ max(1, $slideshows->count()) }},
                next() { this.active = (this.active + 1) % this.total },
                prev() { this.active = (this.active - 1 + this.total) % this.total },
                init() { if (this.total > 1) setInterval(() => this.next(), 6000) }
            }"
            class="relative bg-[#163a75] text-white overflow-hidden rounded-3xl shadow-md border-b-4 border-[#f7dc16]"
        >
            @forelse($slideshows as $index => $slide)
                <div
                    x-show="active === {{ $index }}"
                    x-transition:enter="transition ease-out duration-400"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="relative min-h-[380px] md:min-h-[450px] flex items-center"
                >
                    @if($slide->image_path)
                        <img data-lazy data-src="{{ asset('storage/' . $slide->image_path) }}" src="{{ asset('storage/' . $slide->image_path) }}" loading="lazy" alt="{{ $slide->title }}" class="absolute inset-0 w-full h-full object-cover opacity-25">
                        <div class="absolute inset-0 bg-[#163a75]/70"></div>
                    @else
                        <div class="absolute inset-0 bg-[#163a75]"></div>
                        <div class="hidden lg:block absolute right-0 top-0 bottom-0 w-2/5 bg-[#1f4e9c]/70 rounded-l-[120px]"></div>
                    @endif

                    <div class="relative z-10 px-6 sm:px-10 md:px-14 py-14 md:py-20 w-full">
                        <div class="max-w-2xl">
                            @if($slide->badge_text)
                                <span class="inline-block px-4 py-1 bg-[#f7dc16] text-[#163a75] text-xs font-extrabold uppercase tracking-wider rounded-full mb-4 shadow-sm">
                                    {{ $slide->badge_text }}
                                </span>
                            @endif
                            <h1 class="text-2xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-tight mb-4">
                                {{ $slide->title }}
                            </h1>
                            @if($slide->subtitle)
                                <p class="text-sm sm:text-base md:text-lg text-[#f3f6fb] leading-relaxed mb-7">
                                    {{ $slide->subtitle }}
                                </p>
                            @endif
                            <div class="flex flex-wrap gap-3">
                                @if($slide->cta_text && $slide->cta_url)
                                    <a href="{{ $slide->cta_url }}" class="inline-flex items-center px-6 py-3 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] font-extrabold text-sm shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                                        {{ $slide->cta_text }}
                                    </a>
                                @endif
                                <a href="#informasi-pendaftaran" class="inline-flex items-center px-6 py-3 rounded-full bg-[#163a75]/85 hover:bg-[#163a75] text-white font-semibold text-sm transition-all duration-200">
                                    Lihat Jadwal Gelombang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="relative min-h-[360px] flex items-center bg-[#163a75]">
                    <div class="px-8 md:px-14 py-16">
                        <h1 class="text-3xl md:text-4xl font-extrabold mb-3">SPMB {{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }}</h1>
                        <p class="text-[#f3f6fb] mb-6">{{ $profile?->tagline }}</p>
                        <a href="{{ route('registration.form') }}" class="px-6 py-3 rounded-full bg-[#f7dc16] text-[#163a75] font-extrabold text-sm">Daftar Sekarang</a>
                    </div>
                </div>
            @endforelse

            @if($slideshows->count() > 1)
                <button @click="prev()" type="button" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 p-2.5 bg-[#163a75]/75 hover:bg-[#163a75] text-white rounded-full transition" aria-label="Slide sebelumnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click="next()" type="button" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 p-2.5 bg-[#163a75]/75 hover:bg-[#163a75] text-white rounded-full transition" aria-label="Slide berikutnya">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
                    @foreach($slideshows as $index => $slide)
                        <button @click="active = {{ $index }}" type="button" class="h-2 rounded-full transition-all duration-300" :class="active === {{ $index }} ? 'w-10 bg-[#f7dc16]' : 'w-2.5 bg-white/45'" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- 2. INFORMASI PENDAFTARAN & GELOMBANG --}}
    <section id="informasi-pendaftaran" data-reveal class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 mb-8 border-b-2 border-[#cbd5e1]/70">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#1f4e9c]/15 text-xs font-extrabold uppercase tracking-wider text-[#163a75]">Informasi Pendaftaran</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#163a75] mt-2">
                    Jadwal &amp; Gelombang SPMB {{ $profile?->academic_year ?? '2027/2028' }}
                </h2>
            </div>
            <a href="{{ route('registration.form') }}" class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition-all duration-200 hover:-translate-y-0.5">
                Isi Form Pendaftaran &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($waves as $wave)
                @php
                    $remaining = $wave->remainingQuota();
                    $filledPct = $wave->quota > 0 ? min(100, round((($wave->quota - $remaining) / $wave->quota) * 100)) : 0;
                @endphp
                <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-[#163a75] text-white px-6 py-4 flex items-center justify-between gap-2">
                            <span class="font-bold text-sm tracking-wide">{{ $wave->code }}</span>
                            @if($wave->isCurrentlyOpen())
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-[#27ae60] text-white uppercase">Dibuka</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#64748b] text-white uppercase">Terjadwal</span>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-extrabold text-[#163a75] mb-2">{{ $wave->name }}</h3>
                            @if($wave->description)
                                <p class="text-sm text-[#64748b] mb-4">{{ $wave->description }}</p>
                            @endif

                            <div class="rounded-2xl bg-[#f8fafc] border border-[#f3f6fb] px-4 py-1 mb-4">
                                <table class="w-full text-sm">
                                    <tr class="border-b border-[#f3f6fb]">
                                        <td class="py-2.5 text-[#64748b]">Periode Daftar</td>
                                        <td class="py-2.5 font-semibold text-right text-[#163a75]">{{ $wave->start_date->format('d M Y') }} – {{ $wave->end_date->format('d M Y') }}</td>
                                    </tr>
                                    <tr class="border-b border-[#f3f6fb]">
                                        <td class="py-2.5 text-[#64748b]">Jadwal Wawancara</td>
                                        <td class="py-2.5 font-semibold text-right text-[#163a75]">{{ $wave->exam_date?->format('d M Y') ?? 'Fleksibel' }}</td>
                                    </tr>
                                    <tr class="border-b border-[#f3f6fb]">
                                        <td class="py-2.5 text-[#64748b]">Pengumuman</td>
                                        <td class="py-2.5 font-semibold text-right text-[#163a75]">{{ $wave->announcement_date?->format('d M Y') ?? 'Menyusul' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2.5 text-[#64748b]">Sisa Kuota</td>
                                        <td class="py-2.5 font-bold text-right text-[#163a75]">{{ $remaining }} / {{ $wave->quota }} kursi</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="w-full bg-[#f3f6fb] h-2.5 rounded-full overflow-hidden mb-2">
                                <div class="bg-[#1f4e9c] h-2.5 rounded-full transition-all duration-500" style="width: {{ $filledPct }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-[#f7f9fa] border-t border-[#f3f6fb] flex items-center justify-between">
                        <span class="text-xs text-[#64748b]">
                            Biaya:
                            <strong class="text-[#163a75]">{{ $wave->registration_fee > 0 ? 'Rp ' . number_format($wave->registration_fee, 0, ',', '.') : 'Gratis' }}</strong>
                        </span>
                        <a href="{{ route('registration.form') }}" class="text-sm font-bold text-[#163a75] hover:text-[#1f4e9c] transition">
                            Daftar Sekarang &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white rounded-3xl border border-[#cbd5e1] p-8 text-center text-[#64748b]">
                    Belum ada gelombang pendaftaran aktif saat ini.
                </div>
            @endforelse
        </div>

        {{-- Alur Singkat Pendaftaran (Modern Rounded Panel) --}}
        @if($steps->isNotEmpty())
            <div data-reveal class="mt-12 bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm overflow-hidden">
                <div class="bg-[#163a75] text-white px-6 sm:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-extrabold">Alur Singkat Pendaftaran</h3>
                        <p class="text-xs text-[#f3f6fb]">Tahapan resmi pendaftaran murid baru {{ $profile?->school_name }}</p>
                    </div>
                    <a href="{{ route('steps') }}" class="inline-flex items-center px-5 py-2 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-xs font-extrabold shadow-sm transition shrink-0">
                        Panduan Lengkap
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#f3f6fb]">
                    @foreach($steps as $step)
                        <div class="p-6 hover:bg-[#f8fafc] transition">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#f7dc16] text-[#163a75] font-extrabold text-xs mb-3">
                                TAHAP {{ $step->step_number }}
                            </span>
                            <h4 class="font-bold text-[#163a75] text-base mb-1.5">{{ $step->title }}</h4>
                            <p class="text-xs text-[#64748b] leading-relaxed">{{ $step->summary }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- 3. KONTAK & LOKASI SEKOLAH --}}
    <section id="kontak" data-reveal class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
        <div class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-2">
            <div class="p-8 md:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#f3f6fb]">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#1f4e9c]/15 text-xs font-extrabold uppercase tracking-wider text-[#163a75]">Kontak &amp; Layanan</span>
                    <h2 class="text-2xl font-extrabold text-[#163a75] mt-2 mb-5">
                        {{ $contact?->label ?? "Panitia SPMB SMP Ma'had Islam Semarang" }}
                    </h2>

                    <table class="w-full text-sm border-t border-[#f3f6fb]">
                        <tr class="border-b border-[#f3f6fb]">
                            <td class="py-3 font-bold text-[#163a75] w-32 align-top">Alamat</td>
                            <td class="py-3 text-[#1e3a6e]">{{ $contact?->address ?? 'Kota Semarang, Jawa Tengah' }}</td>
                        </tr>
                        @if($contact?->phone)
                            <tr class="border-b border-[#f3f6fb]">
                                <td class="py-3 font-bold text-[#163a75]">Telepon</td>
                                <td class="py-3 text-[#1e3a6e]">{{ $contact->phone }}</td>
                            </tr>
                        @endif
                        @if($contact?->whatsapp)
                            <tr class="border-b border-[#f3f6fb]">
                                <td class="py-3 font-bold text-[#163a75]">WhatsApp</td>
                                <td class="py-3 text-[#1e3a6e]">{{ $contact->whatsapp }} (Bu Yul)</td>
                            </tr>
                        @endif
                        @if($contact?->email)
                            <tr class="border-b border-[#f3f6fb]">
                                <td class="py-3 font-bold text-[#163a75]">Email</td>
                                <td class="py-3 text-[#1e3a6e]">{{ $contact->email }}</td>
                            </tr>
                        @endif
                        @if($contact?->operational_hours)
                            <tr>
                                <td class="py-3 font-bold text-[#163a75]">Jam Layanan</td>
                                <td class="py-3 text-[#1e3a6e]">{{ $contact->operational_hours }}</td>
                            </tr>
                        @endif
                    </table>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if($contact?->whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" target="_blank"
                           class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#27ae60] hover:bg-[#219a52] text-white text-sm font-bold shadow-sm transition">
                            Hubungi WhatsApp Panitia
                        </a>
                    @endif
                    @if($contact?->google_maps_embed)
                        <a href="{{ $contact->google_maps_embed }}" target="_blank" rel="noopener"
                           class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-sm font-extrabold shadow-sm transition">
                            Buka Google Maps ↗
                        </a>
                    @endif
                    <a href="{{ route('profile') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition">
                        Profil Sekolah
                    </a>
                    <a href="{{ $contact?->website_url ?? 'https://smp.mahadislam.sch.id' }}" target="_blank" rel="noopener"
                       class="inline-flex items-center px-5 py-2.5 rounded-full border-2 border-[#1f4e9c] text-[#1f4e9c] hover:bg-[#1f4e9c] hover:text-white text-sm font-bold transition">
                        Website Utama Sekolah ↗
                    </a>
                </div>
            </div>

            <div class="min-h-[320px] bg-[#f3f6fb] relative">
                <div id="school-location-map" class="w-full h-full min-h-[320px]"></div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapEl = document.getElementById('school-location-map');
        if (!mapEl || !window.L) return;
        const lat = {{ $profile?->latitude ?? -6.9825 }};
        const lng = {{ $profile?->longitude ?? 110.4092 }};
        const map = window.L.map(mapEl).setView([lat, lng], 15);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        window.L.marker([lat, lng]).addTo(map)
            .bindPopup(@json($profile?->school_name ?? "SMP Ma'had Islam Semarang"))
            .openPopup();
    });
</script>
@endpush
