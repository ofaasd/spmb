@extends('layouts.app')

@section('title', 'Pembayaran & Lapor Bayar')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-6 border-b-2 border-[#cbd5e1]/70">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-[#1f4e9c]/15 text-xs font-extrabold uppercase tracking-wider text-[#163a75]">Pembayaran Formulir SPMB</span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#163a75] mt-2">Pembayaran &amp; Lapor Bayar</h1>
                <p class="text-sm text-[#64748b]">No. Pendaftaran: <strong>{{ $registration->registration_number ?? 'Draft' }}</strong> • {{ $registration->full_name }}</p>
            </div>
            <a href="{{ route('student.dashboard') }}" class="inline-flex items-center px-5 py-2.5 rounded-full border border-[#cbd5e1] bg-white hover:bg-[#f3f6fb] text-[#163a75] text-sm font-bold transition">
                &larr; Kembali ke Portal Saya
            </a>
        </div>

        @php
            $latest = $registration->latestPayment;
            $isPaid = $registration->isPaymentVerified();
        @endphp

        {{-- Ringkasan Tagihan & Status --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-[#1f4e9c] text-white rounded-3xl p-6 shadow-sm border-b-4 border-[#f7dc16]">
                <p class="text-xs font-bold uppercase tracking-wider text-[#f7dc16]">Biaya Formulir Pendaftaran</p>
                <p class="text-3xl font-extrabold mt-2">Rp {{ number_format($fee, 0, ',', '.') }}</p>
                <p class="text-xs text-[#f3f6fb] mt-2">
                    Tersedia 2 skema pembayaran: <strong>Bayar Online</strong> (transfer rekening / portal) atau <strong>Bayar Langsung di Sekolah</strong>.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-[#cbd5e1]/80 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#64748b]">Status Pembayaran Saat Ini</p>
                    @if($isPaid)
                        <span class="inline-block mt-2 px-4 py-1.5 rounded-full bg-[#27ae60] text-white text-xs font-extrabold uppercase">
                            Lunas (Terverifikasi)
                        </span>
                        <p class="text-sm text-[#163a75] mt-3">
                            Pembayaran Anda telah diverifikasi. Tombol <strong>Cetak Bukti Pendaftaran (PDF)</strong> sudah aktif!
                        </p>
                    @elseif($latest && $latest->status === 'pending_verification')
                        <span class="inline-block mt-2 px-4 py-1.5 rounded-full bg-[#f7dc16] text-[#163a75] text-xs font-extrabold uppercase">
                            Menunggu Verifikasi Panitia
                        </span>
                        <p class="text-sm text-[#64748b] mt-3">
                            Laporan pembayaran Anda pada {{ $latest->paid_at?->format('d M Y H:i') }} sedang diperiksa oleh panitia.
                        </p>
                    @elseif($latest && $latest->status === 'rejected')
                        <span class="inline-block mt-2 px-4 py-1.5 rounded-full bg-[#e74c3c] text-white text-xs font-extrabold uppercase">
                            Pembayaran Ditolak
                        </span>
                        @if($latest->admin_notes)
                            <p class="text-sm text-[#e74c3c] mt-2 font-semibold">Alasan: {{ $latest->admin_notes }}</p>
                        @endif
                    @else
                        <span class="inline-block mt-2 px-4 py-1.5 rounded-full bg-[#64748b] text-white text-xs font-extrabold uppercase">
                            Belum Bayar / Belum Lapor Bayar
                        </span>
                        <p class="text-sm text-[#64748b] mt-3">
                            @if($hasOnlineAccounts)
                                Silakan lakukan pembayaran lalu isi form Lapor Bayar di bawah, atau bayar langsung di loket TU sekolah.
                            @else
                                Pembayaran formulir saat ini hanya dapat dilakukan <strong>secara langsung (offline) di sekolah</strong> atau dengan menghubungi <strong>Call Center kami</strong>.
                            @endif
                        </p>
                    @endif
                </div>

                @if($isPaid && $registration->status !== 'draft')
                    <div class="mt-4">
                        <a href="{{ route('student.pdf.proof', $registration) }}" target="_blank"
                           class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#163a75] hover:bg-[#1f4e9c] text-white text-xs font-bold shadow-sm transition">
                            Cetak Bukti Pendaftaran (PDF)
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Daftar Rekening & Portal Pembayaran Sekolah --}}
        <div class="mb-8">
            <h2 class="text-lg font-extrabold text-[#163a75] mb-4">Rekening &amp; Kanal Pembayaran Resmi Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($accounts as $account)
                    <div class="bg-white rounded-2xl border border-[#cbd5e1] p-5 shadow-xs">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="font-extrabold text-[#163a75]">{{ $account->name }}</span>
                            <span class="px-3 py-0.5 rounded-full text-[11px] font-bold bg-[#f3f6fb] text-[#1f4e9c] border border-[#cbd5e1]">
                                {{ $account->type_label }}
                            </span>
                        </div>
                        @if($account->bank_name)
                            <p class="text-xs text-[#64748b]">Bank / Penyedia: <strong class="text-[#163a75]">{{ $account->bank_name }}</strong></p>
                        @endif
                        @if($account->account_number)
                            <p class="text-sm font-extrabold text-[#1f4e9c] mt-1 tracking-wide">No. Rek / VA: {{ $account->account_number }}</p>
                        @endif
                        @if($account->account_holder)
                            <p class="text-xs text-[#64748b]">a.n. {{ $account->account_holder }}</p>
                        @endif
                        @if($account->instructions)
                            <p class="text-xs text-[#1e3a6e] mt-2 bg-[#f8fafc] p-2.5 rounded-xl border border-[#f3f6fb]">{{ $account->instructions }}</p>
                        @endif
                        @if($account->portal_url)
                            <a href="{{ $account->portal_url }}" target="_blank" rel="noopener"
                               class="inline-flex items-center mt-3 px-4 py-1.5 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-xs font-extrabold transition">
                                Buka Portal Pembayaran ↗
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="col-span-2 bg-[#f7dc16]/15 rounded-3xl border-2 border-[#f7dc16] p-6">
                        <h3 class="text-base font-extrabold text-[#163a75] mb-1">Pembayaran Hanya Tersedia Secara Offline / Melalui Call Center</h3>
                        <p class="text-sm text-[#1e3a6e] mb-4">
                            Daftar rekening pembayaran online belum tersedia. Pembayaran formulir sebesar <strong>Rp {{ number_format($fee, 0, ',', '.') }}</strong> dapat dilakukan langsung di loket Tata Usaha <strong>{{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }}</strong> ({{ $contact?->address ?? 'Jl. Citarum Selatan No. 9 Bugangan - Semarang' }}) atau hubungi Call Center kami:
                        </p>
                        <div class="flex flex-wrap gap-3">
                            @if($contact?->whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" target="_blank"
                                   class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#27ae60] hover:bg-[#219a52] text-white text-xs font-bold shadow-sm transition">
                                    WhatsApp Call Center ({{ $contact->whatsapp }})
                                </a>
                            @endif
                            @if($contact?->phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}"
                                   class="inline-flex items-center px-5 py-2.5 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white text-xs font-bold shadow-sm transition">
                                    Telepon: {{ $contact->phone }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Form Lapor Bayar --}}
        @if(! $isPaid)
            <div x-data="{ method: '{{ old('payment_method', $hasOnlineAccounts ? 'online' : 'direct') }}' }"
                 class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#1f4e9c] p-6 md:p-8">
                <h2 class="text-lg font-extrabold text-[#163a75] mb-1">Form Lapor Bayar</h2>
                <p class="text-xs text-[#64748b] mb-6">
                    @if($hasOnlineAccounts)
                        Kirim bukti pembayaran Anda agar diverifikasi panitia. Jika Anda membayar langsung di sekolah dan sudah dicatat oleh petugas TU (bypass), status otomatis menjadi Lunas.
                    @else
                        Rekening pembayaran online belum tersedia. Anda dapat melaporkan pembayaran yang dilakukan secara langsung (offline) di loket sekolah di bawah ini, atau petugas TU akan langsung memverifikasi (bypass) pembayaran Anda.
                    @endif
                </p>

                @if($errors->any())
                    <div class="mb-4 rounded-2xl bg-[#e74c3c] text-white p-4 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('student.payment.store', $registration) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Skema Pembayaran *</label>
                            <select name="payment_method" x-model="method" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                                @if($hasOnlineAccounts)
                                    <option value="online">Bayar Online (Transfer Bank / Portal)</option>
                                @endif
                                <option value="direct">Bayar Langsung di Sekolah (Loket TU / Offline)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Rekening / Kanal Tujuan</label>
                            <select name="payment_account_id" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                                <option value="">-- Pilih Rekening / Kanal --</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}" @selected(old('payment_account_id') == $account->id)>{{ $account->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Nama Pengirim / Pembayar *</label>
                            <input type="text" name="sender_name" value="{{ old('sender_name', $registration->full_name) }}" required
                                   class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        </div>

                        <div x-show="method === 'online'">
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Bank / E-Wallet Pengirim</label>
                            <input type="text" name="sender_bank" value="{{ old('sender_bank') }}" placeholder="Contoh: BRI / BCA / BSI / GoPay"
                                   class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Tanggal &amp; Jam Pembayaran *</label>
                            <input type="datetime-local" name="paid_at" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" required
                                   class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#163a75] mb-1">
                                Upload Bukti Pembayaran <span x-show="method === 'online'">*</span>
                                <span x-show="method === 'direct'" class="text-xs font-normal text-[#64748b]">(Opsional jika bayar di loket)</span>
                            </label>
                            <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png"
                                   class="block w-full text-xs text-[#163a75] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#1f4e9c] file:text-white hover:file:bg-[#163a75]">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-[#163a75] mb-1">Catatan Tambahan (Opsional)</label>
                            <textarea name="notes" rows="2" class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <button type="submit" class="cursor-pointer px-7 py-3 rounded-full bg-[#f7dc16] hover:bg-[#e5be00] text-[#163a75] text-sm font-extrabold shadow-sm transition">
                        Kirim Lapor Bayar
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
