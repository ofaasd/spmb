<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Registration;
use App\Models\RegistrationStep;
use App\Models\RegistrationWave;
use App\Models\SchoolProfile;
use App\Models\Slideshow;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Seeds\CitiesSeeder;
use Laravolt\Indonesia\Seeds\DistrictsSeeder;
use Laravolt\Indonesia\Seeds\ProvincesSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        if (Province::count() === 0) {
            $this->call([
                ProvincesSeeder::class,
                CitiesSeeder::class,
                DistrictsSeeder::class,
            ]);
        }

        $roles = [
            'super_admin',
            'panitia_verifikator',
            'tim_seleksi',
            'kepala_sekolah',
            'calon_murid',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $resources = [
            'Contact',
            'Payment',
            'PaymentAccount',
            'Registration',
            'RegistrationStep',
            'RegistrationWave',
            'Role',
            'SchoolProfile',
            'Slideshow',
        ];
        $actions = [
            'ViewAny',
            'View',
            'Create',
            'Update',
            'Delete',
            'DeleteAny',
            'Restore',
            'RestoreAny',
            'ForceDelete',
            'ForceDeleteAny',
            'Replicate',
            'Reorder',
        ];
        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "{$action}:{$resource}", 'guard_name' => 'web']);
            }
        }
        Permission::firstOrCreate(['name' => 'View:SpmbStatsOverview', 'guard_name' => 'web']);

        $allPermissions = Permission::pluck('name')->all();
        if (! empty($allPermissions)) {
            Role::findByName('super_admin')->syncPermissions($allPermissions);
            Role::findByName('panitia_verifikator')->syncPermissions(
                array_values(array_filter($allPermissions, fn (string $p) => in_array($p, [
                    'ViewAny:Registration',
                    'View:Registration',
                    'Update:Registration',
                    'ViewAny:Payment',
                    'View:Payment',
                    'Create:Payment',
                    'Update:Payment',
                    'ViewAny:PaymentAccount',
                    'View:PaymentAccount',
                    'ViewAny:RegistrationWave',
                    'View:RegistrationWave',
                    'View:SpmbStatsOverview',
                ])))
            );
            Role::findByName('tim_seleksi')->syncPermissions(
                array_values(array_filter($allPermissions, fn (string $p) => in_array($p, [
                    'ViewAny:Registration',
                    'View:Registration',
                    'Update:Registration',
                    'ViewAny:RegistrationWave',
                    'View:RegistrationWave',
                    'View:SpmbStatsOverview',
                ])))
            );
            Role::findByName('kepala_sekolah')->syncPermissions(
                array_values(array_filter($allPermissions, fn (string $p) => str_starts_with($p, 'ViewAny:') || str_starts_with($p, 'View:')))
            );
        }

        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@mahadislam.sch.id'],
            [
                'name' => 'Super Admin SPMB',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->syncRoles(['super_admin']);

        $verifikator = User::firstOrCreate(
            ['email' => 'verifikator@mahadislam.sch.id'],
            [
                'name' => 'Panitia Verifikator Berkas',
                'phone' => '081234567891',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $verifikator->syncRoles(['panitia_verifikator']);

        $timSeleksi = User::firstOrCreate(
            ['email' => 'penguji@mahadislam.sch.id'],
            [
                'name' => 'Tim Seleksi & Penguji',
                'phone' => '081234567892',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $timSeleksi->syncRoles(['tim_seleksi']);

        $kepsek = User::firstOrCreate(
            ['email' => 'kepsek@mahadislam.sch.id'],
            [
                'name' => 'Kepala Sekolah SMP Ma\'had Islam',
                'phone' => '081234567893',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $kepsek->syncRoles(['kepala_sekolah']);

        $calonMurid = User::firstOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'name' => 'Ahmad Fauzan',
                'phone' => '085612345678',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $calonMurid->syncRoles(['calon_murid']);

        SchoolProfile::firstOrCreate(
            ['npsn' => '20328888'],
            [
                'school_name' => "SMP Ma'had Islam Semarang",
                'accreditation' => 'A (Unggul)',
                'tagline' => 'Membentuk Generasi Qur\'ani, Berakhlak Mulia, dan Unggul dalam Prestasi',
                'academic_year' => '2027/2028',
                'principal_name' => 'H. Muhammad Arifin, S.Pd.I., M.Pd.',
                'principal_greeting' => '<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh.</p><p>Selamat datang di Portal Resmi Sistem Penerimaan Murid Baru (SPMB) <strong>SMP Ma\'had Islam Semarang</strong> Tahun Ajaran 2027/2028. Kami berkomitmen menyelenggarakan pendidikan terpadu yang memadukan kurikulum nasional dengan pembinaan karakter Islami, tahfidzul Qur\'an, serta penguasaan sains dan teknologi.</p><p>Wassalamu\'alaikum Warahmatullahi Wabarakatuh.</p>',
                'vision' => '<p>Terwujudnya peserta didik yang <strong>Beriman, Bertaqwa, Berakhlakul Karimah, Cerdas, Terampil, dan Berwawasan Global</strong> berlandaskan Al-Qur\'an dan As-Sunnah.</p>',
                'mission' => '<ul><li>Menyelenggarakan pembelajaran aktif, inovatif, dan berorientasi pada penguatan literasi dan numerasi.</li><li>Membiasakan ibadah harian, tahsin, dan tahfidz Al-Qur\'an secara terstruktur.</li><li>Mengembangkan potensi bakat dan minat siswa melalui ekstrakurikuler akademik, seni Islami, dan olahraga.</li><li>Menciptakan lingkungan sekolah yang aman, ramah anak, dan religius.</li></ul>',
                'history' => '<p>SMP Ma\'had Islam Semarang berdiri sebagai bagian dari ikhtiar Yayasan Ma\'had Islam dalam menyediakan pendidikan menengah pertama berkualitas bagi masyarakat Kota Semarang dan sekitarnya. Dengan tenaga pendidik profesional dan lingkungan belajar yang kondusif, SMP Ma\'had Islam terus melahirkan lulusan yang berprestasi di tingkat kota, provinsi, hingga nasional.</p>',
                'facilities' => '<ul><li>Ruang kelas ber-AC dan dilengkapi proyektor interaktif</li><li>Masjid sekolah yang luas dan nyaman</li><li>Laboratorium IPA &amp; Laboratorium Komputer</li><li>Perpustakaan digital &amp; ruang baca</li><li>Lapangan olahraga dan area parkir aman</li></ul>',
                'achievements' => '<ul><li>Juara 1 Musabaqah Hifdzil Qur\'an Tingkat Kota Semarang</li><li>Medali Perak Olimpiade Sains Nasional (OSN) IPA Tingkat Kota</li><li>Sekolah Adiwiyata &amp; Sekolah Ramah Anak</li></ul>',
                'logo' => 'school/logo-smp-mahad-islam.png',
                'latitude' => -6.9739000,
                'longitude' => 110.4368000,
                'max_zoning_distance_km' => 10.00,
                'is_active' => true,
            ]
        );

        if (Slideshow::count() === 0) {
            Slideshow::insert([
                [
                    'title' => "SPMB SMP Ma'had Islam Semarang 2027/2028",
                    'subtitle' => 'Pendaftaran Murid Baru kini lebih mudah, transparan, dan terintegrasi secara online. Mari bergabung bersama generasi Qur\'ani berprestasi.',
                    'badge_text' => 'Pendaftaran Dibuka',
                    'cta_text' => 'Daftar Sekarang',
                    'cta_url' => '/daftar',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Program Unggulan Tahfidz & Sains Terpadu',
                    'subtitle' => 'Memadukan pembinaan hafalan Al-Qur\'an bersanad dengan penguatan literasi sains, bahasa asing, dan teknologi digital.',
                    'badge_text' => 'Program Unggulan',
                    'cta_text' => 'Lihat Profil Sekolah',
                    'cta_url' => '/profil',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'title' => 'Jalur Prestasi, Tahfidz, Zonasi & Reguler',
                    'subtitle' => 'Tersedia berbagai jalur masuk sesuai potensi calon peserta didik. Simak tahapan pendaftaran dan siapkan berkas Anda.',
                    'badge_text' => '4 Jalur Pendaftaran',
                    'cta_text' => 'Cek Tahapan Pendaftaran',
                    'cta_url' => '/tahapan-pendaftaran',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (RegistrationStep::count() === 0) {
            RegistrationStep::insert([
                [
                    'step_number' => 1,
                    'title' => 'Buat Akun Calon Murid',
                    'summary' => 'Registrasi akun menggunakan email aktif dan nomor WhatsApp orang tua/wali.',
                    'content' => '<p>Calon murid baru atau orang tua/wali membuat akun melalui menu <strong>Login / Daftar Akun</strong> di pojok kanan atas.</p><ul><li>Pastikan alamat email aktif dan mudah diakses.</li><li>Simpan kata sandi dengan aman untuk login ke Portal Pendaftar.</li></ul>',
                    'icon' => 'user-plus',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'step_number' => 2,
                    'title' => 'Isi Formulir & Quisioner',
                    'summary' => 'Lengkapi biodata calon siswa, data orang tua/wali, serta quisioner pendaftaran.',
                    'content' => '<p>Masuk ke menu <strong>Form Pendaftaran</strong> dan lengkapi formulir bertahap:</p><ul><li>Isi Data Calon Siswa sesuai Akta Kelahiran dan Kartu Keluarga.</li><li>Isi Data Orang Tua / Wali dan Quisioner pendaftaran.</li></ul>',
                    'icon' => 'clipboard-document-list',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'step_number' => 3,
                    'title' => 'Unggah Berkas Persyaratan',
                    'summary' => 'Upload scan Ijazah/Rapor/SKHU, Pas Foto 3x4, KK, Akta Kelahiran, dan Kartu NISN.',
                    'content' => '<p>Siapkan dokumen dalam format <strong>PDF, JPG, atau PNG</strong> (maksimal 2 MB per berkas):</p><ul><li>FC. Ijazah / Rapor Kelas VI / SKHU</li><li>Pas Foto berwarna terbaru 3x4</li><li>FC. Kartu Keluarga (KK)</li><li>FC. Akta Kelahiran</li><li>FC. Kartu NISN</li></ul>',
                    'icon' => 'document-arrow-up',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'step_number' => 4,
                    'title' => 'Verifikasi Panitia (Siap Wawancara)',
                    'summary' => 'Panitia memeriksa kelengkapan berkas; jika terverifikasi, calon siswa siap mengikuti wawancara.',
                    'content' => '<p>Setelah formulir dikirim final, panitia verifikator akan memeriksa kesesuaian berkas Anda.</p><ul><li>Jika berkas dinyatakan <strong>Terverifikasi (Siap Wawancara)</strong>, jadwal dan ruang wawancara akan muncul di Portal Saya.</li><li>Jika ada catatan perbaikan, Anda dapat langsung memperbarui data melalui formulir.</li></ul>',
                    'icon' => 'check-badge',
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'step_number' => 5,
                    'title' => 'Cetak Kartu Pendaftaran, Ikuti Wawancara, Lihat & Unduh Hasil Pengumuman',
                    'summary' => 'Cetak kartu pendaftaran, ikuti sesi wawancara, lalu lihat dan unduh surat pengumuman kelulusan.',
                    'content' => '<p>Peserta mencetak <strong>Kartu Pendaftaran (PDF)</strong> melalui Portal Saya, kemudian mengikuti sesi wawancara sesuai jadwal yang ditetapkan panitia.</p><p>Hasil pengumuman kelulusan dapat dilihat langsung di Portal Saya dan peserta dapat mengunduh <strong>Surat Pengumuman Kelulusan (PDF)</strong> resmi.</p>',
                    'icon' => 'academic-cap',
                    'sort_order' => 5,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        Contact::firstOrCreate(
            ['label' => "Sekretariat Panitia SPMB SMP Ma'had Islam Semarang"],
            [
                'address' => 'Jl. Citarum Selatan No. 9 Bugangan - Semarang',
                'phone' => '(024) 3541642',
                'whatsapp' => '+6281230636719',
                'email' => 'mahadislam82@gmail.com',
                'operational_hours' => 'Senin - Sabtu, 07.30 - 14.00 WIB',
                'google_maps_embed' => 'https://maps.app.goo.gl/J92jEtyA5z2GXpoK9',
                'instagram_url' => 'https://instagram.com/smpmahadislam.semarang',
                'youtube_url' => 'https://youtube.com/@smpmahadislamsemarang',
                'website_url' => 'https://smp.mahadislam.sch.id',
                'is_primary' => true,
                'is_active' => true,
            ]
        );

        $wave1 = RegistrationWave::firstOrCreate(
            ['code' => 'GEL-1-2027'],
            [
                'name' => 'Gelombang 1 (Pendaftaran Umum)',
                'academic_year' => '2027/2028',
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(45)->toDateString(),
                'exam_date' => now()->addDays(50)->toDateString(),
                'announcement_date' => now()->addDays(55)->toDateString(),
                'quota' => 120,
                'tracks' => ['umum'],
                'registration_fee' => 50000,
                'description' => 'Pendaftaran murid baru gelombang pertama SMP Ma\'had Islam Semarang.',
                'is_active' => true,
            ]
        );

        RegistrationWave::firstOrCreate(
            ['code' => 'GEL-2-2027'],
            [
                'name' => 'Gelombang 2 (Pendaftaran Umum)',
                'academic_year' => '2027/2028',
                'start_date' => now()->addDays(46)->toDateString(),
                'end_date' => now()->addDays(90)->toDateString(),
                'exam_date' => now()->addDays(95)->toDateString(),
                'announcement_date' => now()->addDays(100)->toDateString(),
                'quota' => 80,
                'tracks' => ['umum'],
                'registration_fee' => 50000,
                'description' => 'Pendaftaran murid baru gelombang kedua SMP Ma\'had Islam Semarang.',
                'is_active' => true,
            ]
        );

        $bankAccount = PaymentAccount::firstOrCreate(
            ['name' => 'Bank Syariah Indonesia (BSI)'],
            [
                'type' => 'bank_transfer',
                'bank_name' => 'BSI',
                'account_number' => '7123456789',
                'account_holder' => "Panitia SPMB SMP Ma'had Islam Semarang",
                'instructions' => 'Transfer biaya formulir sebesar Rp 50.000, lalu unggah bukti transfer pada menu Lapor Bayar.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        PaymentAccount::firstOrCreate(
            ['name' => 'Loket Pembayaran Langsung (TU Sekolah)'],
            [
                'type' => 'cash_desk',
                'bank_name' => 'Tunai / Loket TU',
                'account_holder' => "SMP Ma'had Islam Semarang",
                'instructions' => 'Bayar langsung Rp 50.000 di Sekretariat SPMB Jl. Citarum Selatan No. 9 Bugangan - Semarang (Senin - Sabtu, 07.30 - 14.00 WIB).',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $sampleRegistration = Registration::firstOrCreate(
            ['user_id' => $calonMurid->id, 'registration_wave_id' => $wave1->id],
            [
                'registration_number' => 'SPMB-' . now()->format('Y') . '-0001',
                'track' => 'umum',
                'status' => 'verified',
                'verified_by' => $verifikator->id,
                'verified_at' => now()->subDay(),
                'submitted_at' => now()->subDays(2),
                'full_name' => 'Ahmad Fauzan',
                'nisn' => '0134567890',
                'nik' => '3374011205130001',
                'gender' => 'L',
                'birth_place' => 'Semarang',
                'birth_date' => '2014-05-12',
                'religion' => 'Islam',
                'child_order' => 1,
                'siblings_count' => 2,
                'previous_school' => 'SD Islam Terpadu Harapan Bunda Semarang',
                'previous_school_npsn' => '20328901',
                'phone' => '085612345678',
                'email' => 'siswa@example.com',
                'address' => 'Jl. Pandanaran No. 45, Mugassari',
                'rt_rw' => '003/004',
                'kelurahan' => 'Mugassari',
                'kecamatan' => 'Semarang Selatan',
                'city' => 'Semarang',
                'postal_code' => '50249',
                'latitude' => -6.9901000,
                'longitude' => 110.4152000,
                'distance_km' => 1.07,
                'father_name' => 'Hendra Wijaya',
                'father_job' => 'Wiraswasta',
                'father_phone' => '081223344556',
                'mother_name' => 'Siti Aminah',
                'mother_job' => 'Guru',
                'mother_phone' => '081223344557',
                'parent_income_range' => 'Rp 5.000.000 - Rp 10.000.000',
                'average_report_score' => 91.50,
                'quran_juz_memorized' => 3,
                'achievement_level' => 'kota',
                'achievement_description' => 'Juara 2 MHQ Tingkat Kota Semarang 2026',
                'exam_room' => 'Ruang Wawancara 1 (Lt. 1)',
                'exam_schedule' => now()->addDays(50)->setTime(8, 0),
                'verification_notes' => 'Berkas lengkap dan valid. Silakan cetak kartu pendaftaran dan ikuti wawancara sesuai jadwal.',
            ]
        );

        Payment::firstOrCreate(
            ['registration_id' => $sampleRegistration->id],
            [
                'user_id' => $calonMurid->id,
                'payment_account_id' => $bankAccount->id,
                'payment_method' => 'online',
                'amount' => 50000,
                'status' => 'verified',
                'sender_name' => 'Hendra Wijaya',
                'sender_bank' => 'BSI',
                'paid_at' => now()->subDays(2),
                'verified_by' => $verifikator->id,
                'verified_at' => now()->subDay(),
            ]
        );
    }
}
