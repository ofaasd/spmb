@extends('layouts.app')

@section('title', 'Daftar Akun Calon Murid')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#f7dc16] p-8">
            <div class="mb-6 pb-4 border-b border-[#f3f6fb]">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-[#1f4e9c] text-white uppercase mb-2">
                    Registrasi Akun SPMB
                </span>
                <h1 class="text-2xl font-extrabold text-[#163a75]">Buat Akun Calon Murid</h1>
                <p class="text-sm text-[#64748b] mt-1">Satu akun digunakan untuk mengisi formulir dan memantau hasil seleksi.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-2xl bg-[#e74c3c] text-white p-3.5 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-bold text-[#163a75] mb-1">Nama Lengkap Calon Murid</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <div>
                    <label for="email" class="block text-sm font-bold text-[#163a75] mb-1">Email Aktif</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-bold text-[#163a75] mb-1">Nomor WhatsApp Orang Tua / Wali</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <div>
                    <label for="password" class="block text-sm font-bold text-[#163a75] mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-[#163a75] mb-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <button type="submit" class="w-full py-3 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white font-extrabold text-sm shadow-sm transition">
                    Buat Akun &amp; Lanjut Isi Formulir
                </button>
            </form>

            <p class="text-center text-sm text-[#64748b] mt-6 pt-4 border-t border-[#f3f6fb]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#163a75] hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
@endsection
