@extends('layouts.app')

@section('title', 'Portal Calon Murid')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b-2 border-[#cbd5e1]/70">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#1f4e9c]/15 text-xs font-extrabold uppercase tracking-wider text-[#163a75]">Portal Pendaftar</span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#163a75] mt-2">Selamat Datang, {{ auth()->user()->name }}</h1>
                <p class="text-sm text-[#64748b]">Pantau status verifikasi, jadwal wawancara, dan unduh dokumen resmi SPMB.</p>
            </div>
            <a href="{{ route('registration.form') }}" class="inline-flex items-center px-6 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition">
                {{ $registrations->isEmpty() ? 'Isi Form Pendaftaran' : 'Edit / Lanjutkan Formulir' }}
            </a>
        </div>

        @forelse($registrations as $reg)
            @php
                $badgeColor = match($reg->status) {
                    'accepted', 'verified' => 'bg-[#27ae60] text-white',
                    'submitted' => 'bg-[#1f4e9c] text-white',
                    'revision_needed' => 'bg-[#f7dc16] text-[#163a75]',
                    'rejected', 'not_accepted' => 'bg-[#e74c3c] text-white',
                    default => 'bg-[#64748b] text-white',
                };
            @endphp
            <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#1f4e9c] p-6 md:p-8 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-[#f3f6fb]">
                    <div>
                        <p class="text-xs font-bold uppercase text-[#64748b]">Nomor Pendaftaran</p>
                        <p class="text-xl font-extrabold text-[#163a75]">{{ $reg->registration_number ?? 'Belum Submit (Draft)' }}</p>
                        <p class="text-sm text-[#1e3a6e] mt-1">
                            {{ $reg->wave?->name }}
                        </p>
                    </div>
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wide {{ $badgeColor }}">
                        {{ $reg->status_label }}
                    </span>
                </div>

                @if($reg->verification_notes)
                    <div class="mt-5 rounded-2xl bg-[#f3f6fb] border-l-4 border-l-[#f7dc16] p-4 text-sm">
                        <p class="font-bold text-[#163a75] mb-1">Catatan Panitia:</p>
                        <p class="text-[#1e3a6e]">{{ $reg->verification_notes }}</p>
                    </div>
                @endif

                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 text-sm">
                    <div class="bg-[#f8fafc] rounded-2xl p-4 border border-[#f3f6fb]">
                        <dt class="text-xs font-semibold text-[#64748b]">Nama Lengkap</dt>
                        <dd class="font-bold text-[#163a75] mt-0.5">{{ $reg->full_name ?? '-' }}</dd>
                    </div>
                    <div class="bg-[#f8fafc] rounded-2xl p-4 border border-[#f3f6fb]">
                        <dt class="text-xs font-semibold text-[#64748b]">Asal SD / MI</dt>
                        <dd class="font-bold text-[#163a75] mt-0.5">{{ $reg->previous_school ?? '-' }}</dd>
                    </div>
                    <div class="bg-[#f8fafc] rounded-2xl p-4 border border-[#f3f6fb]">
                        <dt class="text-xs font-semibold text-[#64748b]">No. HP / WhatsApp</dt>
                        <dd class="font-bold text-[#163a75] mt-0.5">{{ $reg->phone ?? '-' }}</dd>
                    </div>
                    @if($reg->exam_room || $reg->exam_schedule)
                        <div class="bg-[#163a75] text-white rounded-2xl p-4 sm:col-span-3 shadow-sm">
                            <dt class="text-xs text-[#f7dc16] font-extrabold uppercase">Jadwal &amp; Ruang Wawancara</dt>
                            <dd class="font-bold mt-0.5">
                                {{ $reg->exam_room ?? 'Menyusul' }}
                                @if($reg->exam_schedule)
                                    • {{ $reg->exam_schedule->format('d M Y, H:i') }} WIB
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>

                {{-- Berkas Private (Signed URL) --}}
                <div class="mt-6">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#64748b] mb-2">Berkas Terunggah (Tautan Aman)</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['doc_skl' => 'Ijazah / Rapor / SKHU', 'doc_photo' => 'Pas Foto 3x4', 'doc_kk' => 'Kartu Keluarga', 'doc_akta' => 'Akta Kelahiran', 'doc_nisn' => 'Kartu NISN', 'doc_achievement' => 'Piagam Prestasi'] as $field => $label)
                            @if($url = $reg->signedDocumentUrl($field))
                                <a href="{{ $url }}" target="_blank" class="px-3.5 py-1.5 rounded-full bg-[#f3f6fb] hover:bg-[#dfe6e9] border border-[#cbd5e1] text-xs font-bold text-[#163a75] transition">
                                    {{ $label }} ↗
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Pembayaran & Cetak Dokumen PDF --}}
                @if($reg->status !== 'draft')
                    @php
                        $paymentVerified = $reg->isPaymentVerified();
                        $latestPayment = $reg->latestPayment;
                    @endphp
                    <div class="mt-6 pt-6 border-t border-[#f3f6fb] flex flex-wrap items-center gap-3">
                        <a href="{{ route('student.payment.show', $reg) }}"
                           class="inline-flex items-center px-5 py-2.5 rounded-full {{ $paymentVerified ? 'bg-[#27ae60] text-white' : 'bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75]' }} text-xs font-extrabold shadow-sm transition">
                            @if($paymentVerified)
                                Pembayaran Lunas &#10003;
                            @elseif($latestPayment && $latestPayment->status === 'pending_verification')
                                Menunggu Verifikasi Bayar
                            @else
                                Bayar &amp; Lapor Bayar (Rp 50.000)
                            @endif
                        </a>

                        @if($paymentVerified)
                            <a href="{{ route('student.pdf.proof', $reg) }}" target="_blank"
                               class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#163a75] hover:bg-[#1e3a6e] text-white text-xs font-bold shadow-sm transition">
                                Cetak Bukti Pendaftaran (PDF)
                            </a>
                        @else
                            <span class="text-xs text-[#64748b] italic">
                                * Tombol Cetak Bukti Pendaftaran aktif setelah pembayaran Rp 50.000 diverifikasi admin.
                            </span>
                        @endif

                        @if(in_array($reg->status, ['verified', 'accepted', 'not_accepted'], true))
                            <a href="{{ route('student.pdf.exam-card', $reg) }}" target="_blank"
                               class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-xs font-bold shadow-sm transition">
                                Cetak Kartu Pendaftaran (PDF)
                            </a>
                        @endif

                        @if(in_array($reg->status, ['accepted', 'not_accepted'], true))
                            <a href="{{ route('student.pdf.announcement', $reg) }}" target="_blank"
                               class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-xs font-extrabold shadow-sm transition">
                                Lihat &amp; Unduh Hasil Pengumuman (PDF)
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1] p-10 text-center shadow-sm">
                <h2 class="text-lg font-bold text-[#163a75]">Anda Belum Memiliki Formulir Pendaftaran</h2>
                <p class="text-sm text-[#64748b] mt-1 mb-6">Silakan mulai mengisi formulir pendaftaran untuk memilih gelombang masuk.</p>
                <a href="{{ route('registration.form') }}" class="inline-flex items-center px-6 py-3 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-sm font-bold shadow-sm transition">
                    Mulai Pendaftaran Sekarang
                </a>
            </div>
        @endforelse
    </div>
@endsection
