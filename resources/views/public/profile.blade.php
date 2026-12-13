@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <section class="bg-[#163a75] text-white py-12 px-6 sm:px-10 rounded-3xl shadow-md border-b-4 border-[#f7dc16]">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#f7dc16] text-[#163a75] text-xs font-extrabold uppercase tracking-wider">Profil Sekolah</span>
            <h1 class="text-3xl md:text-4xl font-extrabold mt-3">{{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }}</h1>
            <p class="text-[#f3f6fb] mt-2 max-w-2xl">{{ $profile?->tagline }}</p>
            <div class="flex flex-wrap gap-2 mt-5 text-xs font-bold">
                <span class="px-4 py-1.5 rounded-full bg-[#163a75] text-white">NPSN: {{ $profile?->npsn ?? '-' }}</span>
                <span class="px-4 py-1.5 rounded-full bg-[#163a75] text-white">Akreditasi: {{ $profile?->accreditation ?? 'A' }}</span>
                <span class="px-4 py-1.5 rounded-full bg-[#163a75] text-white">Tahun Ajaran: {{ $profile?->academic_year ?? '2027/2028' }}</span>
            </div>
        </section>
    </div>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        @if($profile?->principal_greeting)
            <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm p-6 md:p-8">
                <h2 class="text-xl font-extrabold text-[#163a75] mb-1">Sambutan Kepala Sekolah</h2>
                @if($profile->principal_name)
                    <p class="text-sm font-bold text-[#163a75] mb-4">{{ $profile->principal_name }}</p>
                @endif
                <div class="prose prose-slate max-w-none">{!! $profile->principal_greeting !!}</div>
            </div>
        @endif

        <div class="space-y-6">
            <div data-reveal class="bg-[#1f4e9c] text-white rounded-3xl shadow-sm border-b-4 border-[#f7dc16] p-6 md:p-8 text-center">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#f7dc16] text-[#163a75] text-xs font-extrabold uppercase tracking-wider mb-3">
                    Visi Sekolah
                </span>
                <div class="prose prose-invert prose-lg md:prose-xl max-w-3xl mx-auto font-bold leading-relaxed">
                    {!! $profile?->vision ?? '<p>-</p>' !!}
                </div>
            </div>

            <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#f7dc16] p-6 md:p-8">
                <h2 class="text-lg font-extrabold text-[#163a75] mb-4 uppercase tracking-wide pb-2 border-b border-[#f3f6fb]">
                    Misi Sekolah
                </h2>
                <div class="prose prose-slate max-w-none">{!! $profile?->mission ?? '<p>-</p>' !!}</div>
            </div>
        </div>

        @if($profile?->history)
            <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm p-6 md:p-8">
                <h2 class="text-lg font-extrabold text-[#163a75] mb-4 pb-2 border-b border-[#f3f6fb]">Sejarah Singkat</h2>
                <div class="prose prose-slate max-w-none">{!! $profile->history !!}</div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            @if($profile?->facilities)
                <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                    <div class="bg-[#1f4e9c] px-6 py-4 flex items-center justify-between border-b-4 border-[#f7dc16]">
                        <div class="flex items-center gap-3">
                            <span class="h-9 w-9 rounded-xl bg-[#f7dc16] text-[#163a75] flex items-center justify-center shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </span>
                            <h2 class="text-lg font-extrabold text-white tracking-wide">Fasilitas Sekolah</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-white/15 text-[#f7dc16] text-[11px] font-bold uppercase">Sarana</span>
                    </div>
                    <div class="p-6 md:p-7 bg-gradient-to-b from-[#1f4e9c]/[0.03] to-white">
                        <div class="prose prose-slate max-w-none prose-li:marker:text-[#1f4e9c] prose-li:my-1.5">{!! $profile->facilities !!}</div>
                    </div>
                </div>
            @endif
            @if($profile?->achievements)
                <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                    <div class="bg-[#163a75] px-6 py-4 flex items-center justify-between border-b-4 border-[#f7dc16]">
                        <div class="flex items-center gap-3">
                            <span class="h-9 w-9 rounded-xl bg-[#f7dc16] text-[#163a75] flex items-center justify-center shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                </svg>
                            </span>
                            <h2 class="text-lg font-extrabold text-white tracking-wide">Prestasi Unggulan</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#f7dc16] text-[#163a75] text-[11px] font-extrabold uppercase">Juara</span>
                    </div>
                    <div class="p-6 md:p-7 bg-gradient-to-b from-[#f7dc16]/[0.08] to-white">
                        <div class="prose prose-slate max-w-none prose-li:marker:text-[#e5be00] prose-li:my-1.5">{!! $profile->achievements !!}</div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
