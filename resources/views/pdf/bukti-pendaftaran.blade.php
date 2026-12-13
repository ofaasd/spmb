@php
    $habits = $registration->worship_habits ?? [];
    $worshipItems = [
        'sholat_5_waktu' => 'a. Sholat 5 Waktu',
        'sholat_berjamaah' => "b. Sholat berjama'ah di Masjid",
        'sholat_sunnah' => 'c. Sholat Sunnah',
        'puasa_sunnah' => 'd. Puasa Sunnah',
        'tilawah_quran' => "e. Tilawah Al Qur'an",
    ];
    $worshipCols = ['Selalu', 'Kadang', 'Tidak Pernah'];
    $dateLabel = ($registration->submitted_at ?? now())->format('d F Y');
    $logoPath = public_path('images/logo-smp-mahad-islam.png');

    $photoDataUri = null;
    if ($registration->doc_photo && \Illuminate\Support\Facades\Storage::disk('local')->exists($registration->doc_photo)) {
        $ext = strtolower(pathinfo($registration->doc_photo, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
            $photoDataUri = 'data:' . $mime . ';base64,' . base64_encode(\Illuminate\Support\Facades\Storage::disk('local')->get($registration->doc_photo));
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Formulir Pendaftaran - {{ $registration->registration_number }}</title>
    <style>
        @page { margin: 22px 32px; }
        body {
            font-family: "DejaVu Serif", "DejaVu Sans", serif;
            font-size: 10.5px;
            color: #111827;
            line-height: 1.35;
        }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .kop-logo { width: 68px; vertical-align: middle; text-align: left; }
        .kop-logo img { width: 58px; height: auto; }
        .kop-text { text-align: center; vertical-align: middle; padding-right: 40px; }
        .kop-text .line1 { font-size: 13px; font-weight: bold; letter-spacing: 0.3px; }
        .kop-text .line2 { font-size: 15px; font-weight: bold; margin: 1px 0; }
        .kop-text .line3 { font-size: 9.5px; }
        .kop-text .line4 { font-size: 10.5px; font-weight: bold; margin-top: 2px; }
        .double-line { border-top: 2px solid #000; border-bottom: 1px solid #000; height: 2px; margin-bottom: 10px; }
        .doc-title { text-align: center; font-size: 12.5px; font-weight: bold; text-decoration: underline; margin-bottom: 2px; }
        .reg-no { text-align: center; font-size: 10.5px; margin-bottom: 10px; }
        .sec-title { font-weight: bold; font-size: 11px; margin: 8px 0 4px 0; }
        .field-table { width: 100%; border-collapse: collapse; margin-left: 12px; }
        .field-table td { padding: 2px 3px; vertical-align: top; }
        .field-num { width: 18px; }
        .field-label { width: 175px; }
        .field-colon { width: 10px; text-align: center; }
        .field-val { border-bottom: 1px dotted #4b5563; }
        .check-table { width: 100%; border-collapse: collapse; margin: 4px 0 4px 16px; }
        .check-table td { padding: 2px 4px; vertical-align: middle; }
        .checkbox-box {
            display: inline-block;
            width: 14px;
            height: 11px;
            border: 1px solid #000;
            text-align: center;
            line-height: 11px;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9px;
            font-weight: bold;
        }
        .sig-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .sig-table td { vertical-align: top; }
        .photo-box {
            width: 72px;
            height: 92px;
            border: 1px solid #166534;
            margin: 0 auto;
            text-align: center;
            vertical-align: middle;
            font-size: 9.5px;
            line-height: 92px;
            overflow: hidden;
        }
        .photo-box img { width: 72px; height: 92px; object-fit: cover; }
        .sig-line { margin-top: 42px; border-top: 1px solid #000; width: 155px; padding-top: 2px; font-size: 8.5px; }
        .page-break { page-break-before: always; }
        .worship-table { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 9.5px; }
        .worship-table th, .worship-table td { border: 1px solid #000; padding: 3px 5px; }
        .worship-table th { text-align: center; font-weight: bold; background: #f3f4f6; }
        .worship-mark { text-align: center; font-family: "DejaVu Sans", sans-serif; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>
    {{-- HALAMAN 1: FORMULIR PENDAFTARAN --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo">
                @endif
            </td>
            <td class="kop-text">
                <div class="line1">PANITIA SISTEM PENERIMAAN MURID BARU</div>
                <div class="line2">{{ strtoupper($profile?->school_name ?? "SMP MA'HAD ISLAM") }}</div>
                <div class="line3">{{ $contact?->address ?? 'Jl. Citarum Selatan No. 9 Bugangan - Semarang' }} Telp {{ $contact?->phone ?? '(024) 3541642' }}</div>
                <div class="line4">TAHUN AJARAN {{ str_replace('/', ' - ', $profile?->academic_year ?? '2027/2028') }}</div>
            </td>
        </tr>
    </table>
    <div class="double-line"></div>

    <div class="doc-title">FORMULIR PENDAFTARAN</div>
    <div class="reg-no">Nomor Pendaftaran : <strong>{{ $registration->registration_number }}</strong></div>

    <div class="sec-title">A. DATA CALON SISWA</div>
    <table class="field-table">
        <tr>
            <td class="field-num">1.</td>
            <td class="field-label">Nama Lengkap</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->full_name }}</td>
        </tr>
        <tr>
            <td class="field-num">2.</td>
            <td class="field-label">Tempat / Tanggal Lahir</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->birth_place }}, {{ $registration->birth_date?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="field-num">3.</td>
            <td class="field-label">Alamat Tempat Tinggal</td>
            <td class="field-colon">:</td>
            <td class="field-val">
                {{ $registration->address }}
                @if($registration->kecamatan || $registration->city || $registration->province)
                    , Kec. {{ $registration->kecamatan }}, {{ $registration->city }}{{ $registration->province ? ', ' . $registration->province : '' }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="field-num"></td>
            <td class="field-label">Telp / HP</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">4.</td>
            <td class="field-label">Agama</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->religion ?? 'Islam' }}</td>
        </tr>
        <tr>
            <td class="field-num">5.</td>
            <td class="field-label">Asal Sekolah</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->previous_school ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">6.</td>
            <td class="field-label">NISN</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->nisn ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">7.</td>
            <td class="field-label">Alamat Asal Sekolah (SD)</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->previous_school_address ?? '-' }}</td>
        </tr>
    </table>

    <div class="sec-title">B. DATA ORANG TUA / WALI</div>
    <table class="field-table">
        <tr>
            <td class="field-num">1.</td>
            <td class="field-label">Nama Lengkap (Ayah / Ibu)</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->father_name ?? '-' }} / {{ $registration->mother_name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">2.</td>
            <td class="field-label">Alamat Tempat Tinggal</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->parent_address ?: ($registration->address ?? '-') }}</td>
        </tr>
        <tr>
            <td class="field-num"></td>
            <td class="field-label">Telp/WA</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->father_phone ?? $registration->mother_phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">3.</td>
            <td class="field-label">Agama</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->parent_religion ?? 'Islam' }}</td>
        </tr>
        <tr>
            <td class="field-num">4.</td>
            <td class="field-label">Pekerjaan</td>
            <td class="field-colon">:</td>
            <td class="field-val">Ayah: {{ $registration->father_job ?? '-' }} &nbsp;|&nbsp; Ibu: {{ $registration->mother_job ?? '-' }}</td>
        </tr>
    </table>

    <div class="sec-title">C. KETERANGAN</div>
    <div style="margin-left: 12px;">
        1. Berkas yang dilampirkan ( Beri tanda (&#10003;) pada kotak yang sesuai )
    </div>
    <table class="check-table">
        <tr>
            <td style="width: 24px;"><span class="checkbox-box">{!! $registration->doc_skl ? '&#10003;' : '&nbsp;' !!}</span></td>
            <td style="width: 260px;">FC. Ijazah / rapor kelas VI / SKHU</td>
            <td>( 1 lembar )</td>
        </tr>
        <tr>
            <td><span class="checkbox-box">{!! $registration->doc_photo ? '&#10003;' : '&nbsp;' !!}</span></td>
            <td>Pas foto 3 x 4</td>
            <td>( 2 lembar )</td>
        </tr>
        <tr>
            <td><span class="checkbox-box">{!! $registration->doc_kk ? '&#10003;' : '&nbsp;' !!}</span></td>
            <td>FC. Kartu Keluarga</td>
            <td>( 1 lembar )</td>
        </tr>
        <tr>
            <td><span class="checkbox-box">{!! $registration->doc_akta ? '&#10003;' : '&nbsp;' !!}</span></td>
            <td>FC. Akta Kelahiran</td>
            <td>( 1 lembar )</td>
        </tr>
        <tr>
            <td><span class="checkbox-box">{!! $registration->doc_nisn ? '&#10003;' : '&nbsp;' !!}</span></td>
            <td>FC. Kartu NISN</td>
            <td>( 1 lembar )</td>
        </tr>
    </table>

    <div style="margin-left: 16px; margin-top: 4px;">
        Selain mendaftar di sekolah ini juga mendaftar di :<br>
        SMP / MTs : <span style="border-bottom: 1px dotted #4b5563; display: inline-block; min-width: 280px;">{{ $registration->other_school_applied ?? '-' }}</span> ( sebutkan bila ada )
    </div>

    <div style="text-align: right; margin-top: 10px; margin-right: 14px;">
        Semarang, {{ $dateLabel }}
    </div>

    <table class="sig-table">
        <tr>
            <td style="width: 36%; padding-left: 14px;">
                <div>Petugas Pendaftar</div>
                <div class="sig-line">
                    Nama terang &amp; tanda tangan<br>
                    Serta bubuhkan stempel panitia
                </div>
            </td>
            <td style="width: 28%; text-align: center;">
                <div class="photo-box">
                    @if($photoDataUri)
                        <img src="{{ $photoDataUri }}" alt="3 x 4">
                    @else
                        3 x 4
                    @endif
                </div>
            </td>
            <td style="width: 36%; padding-left: 28px;">
                <div>Calon Siswa</div>
                <div class="sig-line">
                    <strong>{{ $registration->full_name }}</strong><br>
                    Nama &amp; tanda tangan
                </div>
            </td>
        </tr>
    </table>

    {{-- HALAMAN 2: QUISIONER --}}
    <div class="page-break"></div>

    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo">
                @endif
            </td>
            <td class="kop-text">
                <div class="line1">PANITIA SISTEM PENERIMAAN MURID BARU</div>
                <div class="line2">{{ strtoupper($profile?->school_name ?? "SMP MA'HAD ISLAM") }}</div>
                <div class="line4">TAHUN AJARAN {{ str_replace('/', ' - ', $profile?->academic_year ?? '2027/2028') }}</div>
            </td>
        </tr>
    </table>
    <div class="double-line"></div>

    <div class="doc-title" style="margin-bottom: 8px;">QUISIONER</div>

    <div class="sec-title" style="margin-bottom: 6px;">&#10070; DIISI OLEH CALON SISWA ATAU ORANG TUA / WALI</div>

    <table class="field-table" style="margin-left: 4px;">
        <tr>
            <td class="field-num">1.</td>
            <td class="field-label">Urutan Anak dalam Keluarga</td>
            <td class="field-colon">:</td>
            <td class="field-val">Anak ke {{ $registration->child_order ?? '-' }} dari {{ $registration->siblings_count ?? '-' }} bersaudara</td>
        </tr>
        <tr>
            <td class="field-num">2.</td>
            <td class="field-label">Usia &amp; Pendidikan Orang Tua</td>
            <td class="field-colon">:</td>
            <td class="field-val">
                Bapak: {{ $registration->father_age ?? '-' }} th ({{ $registration->father_education ?? '-' }}) &nbsp;|&nbsp;
                Ibu: {{ $registration->mother_age ?? '-' }} th ({{ $registration->mother_education ?? '-' }})
            </td>
        </tr>
        <tr>
            <td class="field-num">3.</td>
            <td class="field-label">Rata-rata Penghasilan / Bulan</td>
            <td class="field-colon">:</td>
            <td class="field-val">
                Bapak: {{ $registration->father_income ?? '-' }} &nbsp;|&nbsp;
                Ibu: {{ $registration->mother_income ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="field-num">4.</td>
            <td class="field-label">Tanggungan Keluarga</td>
            <td class="field-colon">:</td>
            <td class="field-val">
                Anak yang sekolah: {{ $registration->dependents_schooling_count ?? '-' }} &nbsp;|&nbsp;
                Belum sekolah: {{ $registration->dependents_not_schooling_count ?? '-' }}
            </td>
        </tr>
        <tr>
            <td class="field-num">5.</td>
            <td class="field-label">Sumber Informasi Sekolah</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->info_source ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">6.</td>
            <td class="field-label">Alasan Memilih SMP Ma'had Islam</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->reason_choosing_school ?? '-' }}</td>
        </tr>
        <tr>
            <td class="field-num">7.</td>
            <td class="field-label">Harapan terhadap SMP Ma'had Islam</td>
            <td class="field-colon">:</td>
            <td class="field-val">{{ $registration->expectations ?? '-' }}</td>
        </tr>
    </table>

    <div style="margin-top: 8px; margin-left: 4px;">
        <strong>8. Penjelasan Ibadah</strong> ( beri tanda &#10003; pada kolom yang sesuai )
        <table class="worship-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 36%;">Jenis Ibadah</th>
                    <th colspan="3">Bapak</th>
                    <th colspan="3">Ibu</th>
                </tr>
                <tr>
                    <th>Selalu</th>
                    <th>Kadang</th>
                    <th>Tidak Pernah</th>
                    <th>Selalu</th>
                    <th>Kadang</th>
                    <th>Tidak Pernah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($worshipItems as $key => $label)
                    @php
                        $bapakVal = $habits[$key]['bapak'] ?? '';
                        $ibuVal = $habits[$key]['ibu'] ?? '';
                    @endphp
                    <tr>
                        <td>{{ $label }}</td>
                        @foreach($worshipCols as $col)
                            <td class="worship-mark">{!! $bapakVal === $col ? '&#10003;' : '&nbsp;' !!}</td>
                        @endforeach
                        @foreach($worshipCols as $col)
                            <td class="worship-mark">{!! $ibuVal === $col ? '&#10003;' : '&nbsp;' !!}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p style="margin-top: 14px; font-size: 10px;">
        Demikian semua data dan keterangan di atas dibuat dengan sebenar-benarnya.
    </p>

    <div style="text-align: right; margin-top: 18px; margin-right: 18px;">
        <div>Semarang, {{ $dateLabel }}</div>
        <div>Calon Siswa / Orang Tua / Wali,</div>
        <div style="margin-top: 44px; font-weight: bold;">( ................................................ )</div>
    </div>
</body>
</html>
