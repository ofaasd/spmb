@extends('layouts.app')

@section('title', 'Login Calon Murid')

@section('content')
    <div class="max-w-md mx-auto px-4 py-12">
        <div data-reveal class="bg-white rounded-3xl border border-[#cbd5e1]/80 shadow-sm border-t-4 border-t-[#1f4e9c] p-8">
            <div class="mb-6 pb-4 border-b border-[#f3f6fb]">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold bg-[#f7dc16] text-[#163a75] uppercase mb-2">
                    Portal Calon Murid Baru
                </span>
                <h1 class="text-2xl font-extrabold text-[#163a75]">Masuk ke Akun Anda</h1>
                <p class="text-sm text-[#64748b] mt-1">Lanjutkan pengisian formulir atau cek status pendaftaran.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-2xl bg-[#e74c3c] text-white p-3.5 text-sm font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-bold text-[#163a75] mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <div>
                    <label for="password" class="block text-sm font-bold text-[#163a75] mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl border border-[#cbd5e1] px-4 py-2.5 text-sm focus:border-[#1f4e9c] focus:ring-[#1f4e9c]">
                </div>
                <label class="flex items-center gap-2 text-sm text-[#1e3a6e]">
                    <input type="checkbox" name="remember" class="rounded border-[#cbd5e1] text-[#1f4e9c] focus:ring-[#1f4e9c]">
                    Ingat saya
                </label>
                <button type="submit" class="w-full py-3 rounded-full bg-[#1f4e9c] hover:bg-[#163a75] text-white font-extrabold text-sm shadow-sm transition">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-[#64748b] mt-6 pt-4 border-t border-[#f3f6fb]">
                Belum punya akun calon murid?
                <a href="{{ route('register') }}" class="font-bold text-[#163a75] hover:underline">Daftar Akun Baru</a>
            </p>
        </div>
    </div>
@endsection
