<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Pendaftaran - {{ $registration->registration_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .card { border: 2px solid #163a75; padding: 18px; border-radius: 4px; }
        .header { border-bottom: 2px solid #163a75; padding-bottom: 10px; margin-bottom: 14px; text-align: center; }
        .header h1 { margin: 0; font-size: 16px; color: #163a75; }
        .header p { margin: 2px 0; font-size: 11px; }
        .subtitle { text-align: center; font-weight: bold; font-size: 14px; background: #1f4e9c; color: #ffffff; padding: 6px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        td.label { width: 35%; font-weight: bold; }
        .note { margin-top: 16px; padding: 10px; background: #fef9e7; border: 1px solid #f7dc16; font-size: 11px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            @if(file_exists(public_path('images/logo-smp-mahad-islam.png')))
                <img src="{{ public_path('images/logo-smp-mahad-islam.png') }}" alt="Logo" style="height: 50px; margin-bottom: 6px;">
            @endif
            <h1>{{ $profile?->school_name ?? "SMP Ma'had Islam Semarang" }}</h1>
            <p>PANITIA SISTEM PENERIMAAN MURID BARU (SPMB) {{ $profile?->academic_year ?? '2027/2028' }}</p>
        </div>

        <div class="subtitle">KARTU PENDAFTARAN &amp; JADWAL WAWANCARA</div>

        <table>
            <tr><td class="label">Nomor Pendaftaran</td><td><strong>{{ $registration->registration_number }}</strong></td></tr>
            <tr><td class="label">Nama Lengkap</td><td>{{ $registration->full_name }}</td></tr>
            <tr><td class="label">NISN</td><td>{{ $registration->nisn ?? '-' }}</td></tr>
            <tr><td class="label">Asal Sekolah</td><td>{{ $registration->previous_school }}</td></tr>
            <tr><td class="label">Jalur Pendaftaran</td><td>{{ $registration->track_label }}</td></tr>
            <tr><td class="label">Ruang Wawancara</td><td><strong>{{ $registration->exam_room ?? 'Ditentukan Panitia' }}</strong></td></tr>
            <tr>
                <td class="label">Jadwal Wawancara</td>
                <td>
                    <strong>
                        @if($registration->exam_schedule)
                            {{ $registration->exam_schedule->format('d F Y, H:i') }} WIB
                        @elseif($registration->wave?->exam_date)
                            {{ $registration->wave->exam_date->format('d F Y') }}
                        @else
                            Fleksibel (saat orang tua &amp; murid hadir di sekolah)
                        @endif
                    </strong>
                </td>
            </tr>
        </table>

        <div class="note">
            <strong>Ketentuan Wawancara:</strong>
            <ol style="margin: 4px 0 0 16px; padding: 0;">
                <li>Calon siswa wajib hadir 15 menit sebelum jadwal wawancara dimulai dengan berpakaian rapi dan sopan.</li>
                <li>Membawa Kartu Pendaftaran ini saat hadir di sekolah.</li>
                <li>Calon siswa didampingi oleh orang tua / wali pada sesi wawancara.</li>
            </ol>
        </div>
    </div>
</body>
</html>
