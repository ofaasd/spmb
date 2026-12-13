<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Pengumuman Kelulusan - {{ $registration->registration_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; line-height: 1.6; }
        .header { border-bottom: 3px solid #163a75; padding-bottom: 10px; margin-bottom: 18px; text-align: center; }
        .header h1 { margin: 0; font-size: 17px; color: #163a75; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; color: #475569; }
        .title { text-align: center; font-size: 14px; font-weight: bold; margin: 16px 0; text-decoration: underline; }
        .result-box { text-align: center; padding: 14px; margin: 16px 0; border-radius: 4px; font-size: 16px; font-weight: bold; }
        .accepted { background: #27ae60; color: #ffffff; border: 2px solid #1e8449; }
        .not-accepted { background: #e74c3c; color: #ffffff; border: 2px solid #c0392b; }
        table { width: 100%; border-collapse: collapse; margin: 12px 0; }
        td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; }
        td.label { width: 35%; font-weight: bold; }
        .signature { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        @if(file_exists(public_path('images/logo-smp-mahad-islam.png')))
            <img src="{{ public_path('images/logo-smp-mahad-islam.png') }}" alt="Logo" style="height: 54px; margin-bottom: 6px;">
        @endif
        <h1>{{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }}</h1>
        <p>{{ $contact?->address ?? 'Kota Semarang, Jawa Tengah' }}</p>
        <p>Telp: {{ $contact?->phone ?? '-' }} | Email: {{ $contact?->email ?? '-' }}</p>
    </div>

    <div class="title">SURAT PENGUMUMAN HASIL PENDAFTARAN SPMB</div>

    <p>Berdasarkan hasil verifikasi berkas dan wawancara SPMB Tahun Ajaran {{ $profile?->academic_year ?? '2027/2028' }}, Panitia SPMB {{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }} menerangkan bahwa:</p>

    <table>
        <tr><td class="label">Nomor Pendaftaran</td><td>{{ $registration->registration_number }}</td></tr>
        <tr><td class="label">Nama Lengkap</td><td><strong>{{ $registration->full_name }}</strong></td></tr>
        <tr><td class="label">NISN</td><td>{{ $registration->nisn ?? '-' }}</td></tr>
        <tr><td class="label">Asal Sekolah</td><td>{{ $registration->previous_school }}</td></tr>
        <tr><td class="label">Jalur Pendaftaran</td><td>{{ $registration->track_label }}</td></tr>
    </table>

    @if($registration->status === 'accepted')
        <div class="result-box accepted">DINYATAKAN: DITERIMA SEBAGAI MURID BARU</div>
        <p>Selamat! Silakan melakukan proses daftar ulang di Sekretariat SPMB {{ $profile?->school_name }} sesuai jadwal yang diumumkan oleh panitia.</p>
    @else
        <div class="result-box not-accepted">DINYATAKAN: BELUM DITERIMA</div>
        <p>Terima kasih telah berpartisipasi dalam seleksi SPMB {{ $profile?->school_name }}. Tetap semangat dan semoga sukses di jenjang pendidikan berikutnya.</p>
    @endif

    <div class="signature">
        <p>Semarang, {{ now()->format('d F Y') }}</p>
        <p>Kepala Sekolah,</p>
        <br><br>
        <p><strong>{{ $profile?->principal_name ?? 'Kepala Sekolah' }}</strong></p>
    </div>
</body>
</html>
