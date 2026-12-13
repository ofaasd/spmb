@extends('layouts.app')

@section('title', 'Tahapan Pendaftaran')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <section class="bg-[#163a75] text-white py-12 px-6 sm:px-10 rounded-3xl shadow-md border-b-4 border-[#f7dc16]">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#f7dc16] text-[#163a75] text-xs font-extrabold uppercase tracking-wider">Panduan SPMB</span>
            <h1 class="text-3xl md:text-4xl font-extrabold mt-3">Tahapan &amp; Tata Cara Pendaftaran</h1>
            <p class="text-[#f3f6fb] mt-2 max-w-2xl">
                Ikuti setiap tahapan di bawah ini secara berurutan agar proses verifikasi berkas dan wawancara berjalan lancar.
            </p>
        </section>
    </div>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="space-y-5">
            @forelse($steps as $step)
                <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm hover:shadow-md transition-all duration-300 p-6 md:p-8 flex flex-col md:flex-row gap-5">
                    <div class="shrink-0">
                        <div class="h-12 w-12 rounded-2xl bg-[#1f4e9c] text-white font-extrabold text-lg flex items-center justify-center shadow-sm">
                            {{ $step->step_number }}
                        </div>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-xl font-extrabold text-[#163a75]">{{ $step->title }}</h2>
                        @if($step->summary)
                            <p class="text-sm text-[#163a75] font-semibold mt-1 mb-3">{{ $step->summary }}</p>
                        @endif
                        <div class="prose prose-slate prose-sm md:prose-base max-w-none mt-3 pt-3 border-t border-[#f3f6fb]">
                            {!! $step->content !!}
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-[#cbd5e1] p-8 text-center text-[#64748b]">
                    Tahapan pendaftaran belum dipublikasikan.
                </div>
            @endforelse
        </div>

        <div data-reveal class="mt-8 bg-[#163a75] text-white rounded-3xl border-b-4 border-[#f7dc16] p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-lg text-white">Sudah memahami alur pendaftaran?</h3>
                <p class="text-sm text-[#cbd5e1]">Silakan lanjutkan mengisi formulir pendaftaran murid baru sekarang.</p>
            </div>
            <a href="{{ route('registration.form') }}" class="px-6 py-3 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] font-extrabold text-sm shadow-sm transition shrink-0">
                Isi Form Pendaftaran
            </a>
        </div>
    </section>
@endsection
