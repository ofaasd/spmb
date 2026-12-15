<?php

namespace Tests\Feature;

use App\Livewire\RegistrationWizard;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\SchoolProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Livewire\Livewire;
use Tests\TestCase;

class SpmbTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_and_hide_admin_url(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee("SMP Ma'had Islam Semarang");
        $home->assertDontSee('portal-panitia-mahad');

        $this->get('/profil')->assertOk()->assertSee('Visi Sekolah');
        $this->get('/tahapan-pendaftaran')->assertOk()->assertSee('Tata Cara Pendaftaran');
        $this->get('/login')->assertOk()->assertSee('Portal Calon Murid Baru');
        $this->get('/register')->assertOk()->assertSee('Buat Akun Calon Murid');
    }

    public function test_student_registration_redirects_to_livewire_form_without_error(): void
    {
        $response = $this->post('/register', [
            'name' => 'Calon Siswa Baru',
            'email' => 'calonbaru@example.com',
            'phone' => '081234560000',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('registration.form'));
        $this->followRedirects($response)
            ->assertOk()
            ->assertSee('A. Data Calon Siswa');
    }

    public function test_secret_admin_login_is_accessible_and_role_protected(): void
    {
        $this->get('/portal-panitia-mahad/login')
            ->assertOk()
            ->assertSee('Kembali ke Tampilan Depan');

        $student = User::where('email', 'siswa@example.com')->firstOrFail();
        $this->actingAs($student)->get('/portal-panitia-mahad')->assertForbidden();

        $admin = User::where('email', 'admin@mahadislam.sch.id')->firstOrFail();
        $adminPanel = $this->actingAs($admin)->get('/portal-panitia-mahad');
        $adminPanel->assertOk()
            ->assertSee('Kembali ke Tampilan Depan')
            ->assertSee('Data Pendaftar')
            ->assertSee('Gelombang Pendaftaran')
            ->assertSee('Slideshow')
            ->assertSee('Tata Cara Pendaftaran')
            ->assertSee('Kontak Sekolah')
            ->assertSee('Profil Sekolah');
    }

    public function test_livewire_wizard_draft_submit_without_zoning_or_track_selection(): void
    {
        $user = User::factory()->create();
        $user->assignRole('calon_murid');
        $wave = RegistrationWave::currentlyOpen()->firstOrFail();
        $futureWave = RegistrationWave::whereDate('start_date', '>', now()->toDateString())->firstOrFail();

        $province = Province::where('name', 'like', '%JAWA TENGAH%')->firstOrFail();
        $city = City::where('province_code', $province->code)->where('name', 'like', '%SEMARANG%')->firstOrFail();
        $district = District::where('city_code', $city->code)->firstOrFail();

        Livewire::actingAs($user)
            ->test(RegistrationWizard::class)
            ->assertSee($wave->name)
            ->assertDontSee($futureWave->name)
            ->assertDontSeeHtml('goToStep')
            ->call('nextStep')
            ->assertHasErrors(['birth_place', 'birth_date', 'address', 'province', 'city', 'kecamatan', 'previous_school'])
            ->assertSet('step', 1)
            ->set('registration_wave_id', $wave->id)
            ->set('full_name', 'Zayd Al-Fatih')
            ->set('gender', 'L')
            ->set('birth_place', 'Semarang')
            ->set('birth_date', now()->subYears(9)->toDateString())
            ->set('address', 'Jl. Pemuda No. 10')
            ->set('province_code', (string) $province->code)
            ->set('city_code', (string) $city->code)
            ->set('district_code', (string) $district->code)
            ->set('phone', '081299998888')
            ->set('religion', 'Islam')
            ->set('previous_school', 'SDIT Al-Azhar Semarang')
            ->call('nextStep')
            ->assertHasErrors(['birth_date'])
            ->set('birth_date', now()->subYears(17)->toDateString())
            ->call('nextStep')
            ->assertHasErrors(['birth_date'])
            ->set('birth_date', now()->subYears(12)->toDateString())
            ->set('previous_school_address', 'Jl. Thamrin Semarang')
            ->call('nextStep')
            ->assertSet('step', 2)
            ->set('father_name', 'Budi Santoso')
            ->set('father_age', 42)
            ->set('father_phone', '081211112222')
            ->set('mother_name', 'Aminah')
            ->set('mother_age', 39)
            ->call('nextStep')
            ->assertSet('step', 3)
            ->set('other_school_applied', 'Tidak ada')
            ->call('nextStep')
            ->assertSet('step', 4)
            ->set('dependents_schooling_count', 2)
            ->set('info_source', 'Website Sekolah')
            ->set('reason_choosing_school', 'Lingkungan Islami dan pembinaan akhlak')
            ->call('submitFinal')
            ->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user->id,
            'full_name' => 'Zayd Al-Fatih',
            'track' => 'umum',
            'info_source' => 'Website Sekolah',
            'status' => 'submitted',
        ]);

        $newRegistration = Registration::where('user_id', $user->id)->firstOrFail();

        // Sebelum pembayaran diverifikasi, tombol cetak bukti pendaftaran tidak muncul & akses PDF ditolak (403)
        $this->actingAs($user)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Bayar &amp; Lapor Bayar (Rp 50.000)', false)
            ->assertDontSee('Cetak Bukti Pendaftaran (PDF)');

        $this->actingAs($user)
            ->get(route('student.pdf.proof', $newRegistration))
            ->assertForbidden();

        // User melaporkan pembayaran via form Lapor Bayar
        $account = PaymentAccount::firstOrFail();
        $this->actingAs($user)
            ->post(route('student.payment.store', $newRegistration), [
                'payment_method' => 'direct',
                'payment_account_id' => $account->id,
                'sender_name' => 'Budi Santoso',
                'paid_at' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('student.payment.show', $newRegistration));

        // Masih pending verifikasi -> bukti pendaftaran masih belum bisa dicetak
        $this->actingAs($user)
            ->get(route('student.pdf.proof', $newRegistration))
            ->assertForbidden();

        // Admin memverifikasi (atau bypass) pembayaran -> bukti pendaftaran langsung bisa dicetak
        $payment = Payment::where('registration_id', $newRegistration->id)->firstOrFail();
        $payment->update(['status' => 'verified', 'verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Cetak Bukti Pendaftaran (PDF)');

        $this->actingAs($user)
            ->get(route('student.pdf.proof', $newRegistration))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_empty_payment_accounts_restricts_to_offline_and_shows_call_center(): void
    {
        PaymentAccount::query()->delete();

        $user = User::factory()->create();
        $user->assignRole('calon_murid');
        $wave = RegistrationWave::currentlyOpen()->firstOrFail();

        $reg = Registration::create([
            'user_id' => $user->id,
            'registration_wave_id' => $wave->id,
            'registration_number' => 'SPMB-2026-9999',
            'track' => 'umum',
            'status' => 'submitted',
            'full_name' => 'Siswa Offline',
        ]);

        $this->actingAs($user)
            ->get(route('student.payment.show', $reg))
            ->assertOk()
            ->assertSee('Pembayaran Hanya Tersedia Secara Offline / Melalui Call Center')
            ->assertSee('WhatsApp Call Center');

        $this->actingAs($user)
            ->post(route('student.payment.store', $reg), [
                'payment_method' => 'online',
                'sender_name' => 'Siswa Offline',
                'paid_at' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors('payment_method');

        $this->actingAs($user)
            ->post(route('student.payment.store', $reg), [
                'payment_method' => 'direct',
                'sender_name' => 'Siswa Offline',
                'paid_at' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('student.payment.show', $reg));
    }

    public function test_private_document_requires_signed_route_and_pdf_downloads_work(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('registrations/kk/sample.txt', 'kk-content');

        $student = User::where('email', 'siswa@example.com')->firstOrFail();
        $registration = Registration::where('user_id', $student->id)->firstOrFail();
        $registration->update(['doc_kk' => 'registrations/kk/sample.txt']);

        $this->actingAs($student)
            ->get("/berkas-private/{$registration->id}/doc_kk")
            ->assertForbidden();

        $signedUrl = $registration->signedDocumentUrl('doc_kk');
        $this->actingAs($student)
            ->get($signedUrl)
            ->assertOk();

        $this->actingAs($student)
            ->get(route('student.pdf.proof', $registration))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($student)
            ->get(route('student.pdf.exam-card', $registration))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_interview_dates_can_be_empty_in_database_and_views(): void
    {
        $wave = RegistrationWave::create([
            'name' => 'Gelombang Fleksibel',
            'code' => 'GEL-FLEX-01',
            'academic_year' => '2027/2028',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'exam_date' => null,
            'announcement_date' => null,
            'quota' => 50,
            'tracks' => ['umum'],
            'registration_fee' => 0,
            'is_active' => true,
        ]);

        $this->assertNull($wave->fresh()->exam_date);

        $student = User::where('email', 'siswa@example.com')->firstOrFail();
        $registration = Registration::where('user_id', $student->id)->firstOrFail();
        $registration->update([
            'registration_wave_id' => $wave->id,
            'exam_schedule' => null,
            'exam_room' => null,
        ]);

        $this->assertNull($registration->fresh()->exam_schedule);

        $this->get('/')
            ->assertOk()
            ->assertSee('Fleksibel');

        $html = view('pdf.kartu-ujian', [
            'registration' => $registration->fresh(['wave']),
            'profile' => SchoolProfile::current(),
        ])->render();

        $this->assertStringContainsString('Fleksibel (saat orang tua &amp; murid hadir di sekolah)', $html);
        $this->assertStringNotContainsString('Menyusul WIB', $html);
    }
}
