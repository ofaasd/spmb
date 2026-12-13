<?php

namespace App\Livewire;

use App\Models\Contact;
use App\Models\Registration;
use App\Models\RegistrationWave;
use App\Models\SchoolProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Formulir Pendaftaran SPMB')]
class RegistrationWizard extends Component
{
    use WithFileUploads;

    public int $step = 1;

    public ?int $registrationId = null;

    public ?string $registrationStatus = 'draft';

    public ?string $draftNotice = null;

    // Step 1: A. Data Calon Siswa
    public ?int $registration_wave_id = null;

    public string $track = 'umum';

    public string $full_name = '';

    public string $birth_place = '';

    public string $birth_date = '';

    public string $gender = 'L';

    public ?int $child_order = 1;

    public ?int $siblings_count = 1;

    public string $address = '';

    public string $province_code = '';

    public string $city_code = '';

    public string $district_code = '';

    public string $province = '';

    public string $kecamatan = '';

    public string $city = '';

    public ?float $latitude = null;

    public ?float $longitude = null;

    public ?float $distance_km = null;

    public string $phone = '';

    public string $email = '';

    public string $religion = 'Islam';

    public string $previous_school = '';

    public string $nisn = '';

    public string $previous_school_address = '';

    // Step 2: B. Data Orang Tua / Wali (termasuk usia, pendidikan, pekerjaan, penghasilan tanpa duplikasi)
    public string $father_name = '';

    public ?int $father_age = null;

    public string $father_education = '';

    public string $father_job = '';

    public string $father_income = '';

    public string $father_phone = '';

    public string $mother_name = '';

    public ?int $mother_age = null;

    public string $mother_education = '';

    public string $mother_job = '';

    public string $mother_income = '';

    public string $mother_phone = '';

    public string $parent_address = '';

    public string $parent_religion = 'Islam';

    // Step 3: C. Keterangan & Berkas
    public $upload_skl;

    public $upload_photo;

    public $upload_kk;

    public $upload_akta;

    public $upload_nisn;

    public $upload_achievement;

    public ?string $existing_skl = null;

    public ?string $existing_photo = null;

    public ?string $existing_kk = null;

    public ?string $existing_akta = null;

    public ?string $existing_nisn = null;

    public ?string $existing_achievement = null;

    public string $other_school_applied = '';

    // Step 4: Quisioner (Diisi oleh Calon Siswa atau Orang Tua / Wali)
    public ?int $dependents_schooling_count = 1;

    public ?int $dependents_not_schooling_count = 0;

    public string $info_source = '';

    public string $reason_choosing_school = '';

    public string $expectations = '';

    public array $worship_habits = [
        'sholat_5_waktu' => ['bapak' => 'Selalu', 'ibu' => 'Selalu'],
        'sholat_berjamaah' => ['bapak' => 'Kadang', 'ibu' => 'Kadang'],
        'sholat_sunnah' => ['bapak' => 'Kadang', 'ibu' => 'Kadang'],
        'puasa_sunnah' => ['bapak' => 'Kadang', 'ibu' => 'Kadang'],
        'tilawah_quran' => ['bapak' => 'Kadang', 'ibu' => 'Kadang'],
    ];

    public function mount(): void
    {
        $user = Auth::user();
        $waves = RegistrationWave::currentlyOpen()->get();
        $defaultWave = $waves->first();

        $existing = Registration::where('user_id', $user->id)->latest('id')->first();

        if ($existing) {
            $this->registrationId = $existing->id;
            $this->registrationStatus = $existing->status;
            $this->registration_wave_id = $existing->registration_wave_id;
            $this->track = $existing->track ?: 'umum';
            $this->full_name = $existing->full_name ?? $user->name;
            $this->birth_place = $existing->birth_place ?? '';
            $this->birth_date = $existing->birth_date?->format('Y-m-d') ?? '';
            $this->gender = $existing->gender ?? 'L';
            $this->child_order = $existing->child_order ?? 1;
            $this->siblings_count = $existing->siblings_count ?? 1;
            $this->address = $existing->address ?? '';
            $this->province = $existing->province ?? '';
            $this->city = $existing->city ?? '';
            $this->kecamatan = $existing->kecamatan ?? '';
            if ($this->province) {
                $this->province_code = (string) (Province::where('name', $this->province)->value('code') ?? '');
            }
            if ($this->province_code && $this->city) {
                $this->city_code = (string) (City::where('province_code', $this->province_code)->where('name', $this->city)->value('code') ?? '');
            }
            if ($this->city_code && $this->kecamatan) {
                $this->district_code = (string) (District::where('city_code', $this->city_code)->where('name', $this->kecamatan)->value('code') ?? '');
            }
            $this->latitude = $existing->latitude;
            $this->longitude = $existing->longitude;
            $this->distance_km = $existing->distance_km;
            $this->phone = $existing->phone ?? ($user->phone ?? '');
            $this->email = $existing->email ?? $user->email;
            $this->religion = $existing->religion ?? 'Islam';
            $this->previous_school = $existing->previous_school ?? '';
            $this->nisn = $existing->nisn ?? '';
            $this->previous_school_address = $existing->previous_school_address ?? '';

            $this->father_name = $existing->father_name ?? '';
            $this->father_age = $existing->father_age;
            $this->father_education = $existing->father_education ?? '';
            $this->father_job = $existing->father_job ?? '';
            $this->father_income = $existing->father_income ?? '';
            $this->father_phone = $existing->father_phone ?? '';
            $this->mother_name = $existing->mother_name ?? '';
            $this->mother_age = $existing->mother_age;
            $this->mother_education = $existing->mother_education ?? '';
            $this->mother_job = $existing->mother_job ?? '';
            $this->mother_income = $existing->mother_income ?? '';
            $this->mother_phone = $existing->mother_phone ?? '';
            $this->parent_address = $existing->parent_address ?? '';
            $this->parent_religion = $existing->parent_religion ?? 'Islam';

            $this->existing_skl = $existing->doc_skl;
            $this->existing_photo = $existing->doc_photo;
            $this->existing_kk = $existing->doc_kk;
            $this->existing_akta = $existing->doc_akta;
            $this->existing_nisn = $existing->doc_nisn;
            $this->existing_achievement = $existing->doc_achievement;
            $this->other_school_applied = $existing->other_school_applied ?? '';

            $this->dependents_schooling_count = $existing->dependents_schooling_count ?? 1;
            $this->dependents_not_schooling_count = $existing->dependents_not_schooling_count ?? 0;
            $this->info_source = $existing->info_source ?? '';
            $this->reason_choosing_school = $existing->reason_choosing_school ?? '';
            $this->expectations = $existing->expectations ?? '';
            if (is_array($existing->worship_habits) && ! empty($existing->worship_habits)) {
                $this->worship_habits = array_merge($this->worship_habits, $existing->worship_habits);
            }
        } else {
            $this->registration_wave_id = $defaultWave?->id;
            $this->full_name = $user->name;
            $this->phone = $user->phone ?? '';
            $this->email = $user->email;
        }
    }

    public function updatedProvinceCode(string $value): void
    {
        $this->province = $value ? (Province::where('code', $value)->value('name') ?? '') : '';
        $this->city_code = '';
        $this->city = '';
        $this->district_code = '';
        $this->kecamatan = '';
    }

    public function updatedCityCode(string $value): void
    {
        $this->city = $value ? (City::where('code', $value)->value('name') ?? '') : '';
        $this->district_code = '';
        $this->kecamatan = '';
    }

    public function updatedDistrictCode(string $value): void
    {
        $this->kecamatan = $value ? (District::where('code', $value)->value('name') ?? '') : '';
    }

    public function updated(string $propertyName): void
    {
        if (array_key_exists($propertyName, $this->rulesForStep($this->step))) {
            $this->validateOnly($propertyName, $this->rulesForStep($this->step));
        }

        if (in_array($propertyName, ['latitude', 'longitude'], true)) {
            $this->recalculateDistance();
        }
    }

    public function copyStudentAddress(): void
    {
        $this->parent_address = $this->address;
    }

    public function setCoordinates(float $lat, float $lng): void
    {
        $this->latitude = round($lat, 7);
        $this->longitude = round($lng, 7);
        $this->recalculateDistance();
        $this->saveDraft(silent: true);
    }

    public function recalculateDistance(): void
    {
        $profile = SchoolProfile::current();
        if ($profile) {
            $this->distance_km = $profile->distanceKmTo($this->latitude, $this->longitude);
        }
    }

    public function nextStep(): void
    {
        $this->validate($this->rulesForStep($this->step));
        $this->saveDraft();
        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function prevStep(): void
    {
        $this->saveDraft(silent: true);
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function saveDraft(bool $silent = false): void
    {
        if (! $this->registration_wave_id) {
            return;
        }

        $this->recalculateDistance();

        $data = [
            'user_id' => Auth::id(),
            'registration_wave_id' => $this->registration_wave_id,
            'track' => $this->track,
            'full_name' => $this->full_name ?: Auth::user()->name,
            'birth_place' => $this->birth_place ?: null,
            'birth_date' => $this->birth_date ?: null,
            'gender' => $this->gender ?: 'L',
            'child_order' => $this->child_order,
            'siblings_count' => $this->siblings_count,
            'address' => $this->address ?: null,
            'province' => $this->province ?: null,
            'kecamatan' => $this->kecamatan ?: null,
            'city' => $this->city ?: null,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'distance_km' => $this->distance_km,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'religion' => $this->religion ?: 'Islam',
            'previous_school' => $this->previous_school ?: null,
            'nisn' => $this->nisn ?: null,
            'previous_school_address' => $this->previous_school_address ?: null,
            'father_name' => $this->father_name ?: null,
            'father_age' => $this->father_age,
            'father_education' => $this->father_education ?: null,
            'father_job' => $this->father_job ?: null,
            'father_income' => $this->father_income ?: null,
            'father_phone' => $this->father_phone ?: null,
            'mother_name' => $this->mother_name ?: null,
            'mother_age' => $this->mother_age,
            'mother_education' => $this->mother_education ?: null,
            'mother_job' => $this->mother_job ?: null,
            'mother_income' => $this->mother_income ?: null,
            'mother_phone' => $this->mother_phone ?: null,
            'parent_address' => $this->parent_address ?: null,
            'parent_religion' => $this->parent_religion ?: 'Islam',
            'other_school_applied' => $this->other_school_applied ?: null,
            'dependents_schooling_count' => $this->dependents_schooling_count,
            'dependents_not_schooling_count' => $this->dependents_not_schooling_count,
            'info_source' => $this->info_source ?: null,
            'reason_choosing_school' => $this->reason_choosing_school ?: null,
            'expectations' => $this->expectations ?: null,
            'worship_habits' => $this->worship_habits,
        ];

        $this->handleUploads($data);

        if ($this->registrationId) {
            $record = Registration::where('user_id', Auth::id())->findOrFail($this->registrationId);
            $record->update($data);
        } else {
            $data['status'] = 'draft';
            $record = Registration::create($data);
            $this->registrationId = $record->id;
            $this->registrationStatus = $record->status;
        }

        if (! $silent) {
            $this->draftNotice = 'Draft tersimpan otomatis pada ' . now()->format('H:i:s');
        }
    }

    public function submitFinal(): void
    {
        for ($s = 1; $s <= 4; $s++) {
            $this->validate($this->rulesForStep($s));
        }

        $this->saveDraft(silent: true);

        $record = Registration::where('user_id', Auth::id())->findOrFail($this->registrationId);
        $record->update([
            'registration_number' => $record->registration_number ?? Registration::generateNumber(),
            'status' => 'submitted',
            'submitted_at' => $record->submitted_at ?? now(),
        ]);

        session()->flash('status', 'Pendaftaran berhasil dikirim! Nomor pendaftaran Anda: ' . $record->registration_number);
        $this->redirect(route('student.dashboard'));
    }

    private function handleUploads(array &$data): void
    {
        $map = [
            'upload_skl' => ['doc_skl', 'existing_skl', 'registrations/skl'],
            'upload_photo' => ['doc_photo', 'existing_photo', 'registrations/photo'],
            'upload_kk' => ['doc_kk', 'existing_kk', 'registrations/kk'],
            'upload_akta' => ['doc_akta', 'existing_akta', 'registrations/akta'],
            'upload_nisn' => ['doc_nisn', 'existing_nisn', 'registrations/nisn'],
            'upload_achievement' => ['doc_achievement', 'existing_achievement', 'registrations/achievement'],
        ];

        foreach ($map as $uploadProp => [$dbCol, $existingProp, $dir]) {
            if ($this->{$uploadProp}) {
                if ($this->{$existingProp}) {
                    Storage::disk('local')->delete($this->{$existingProp});
                }
                $path = $this->{$uploadProp}->store($dir, 'local');
                $data[$dbCol] = $path;
                $this->{$existingProp} = $path;
                $this->{$uploadProp} = null;
            }
        }
    }

    private function rulesForStep(int $step): array
    {
        return match ($step) {
            1 => [
                'registration_wave_id' => ['required', 'exists:registration_waves,id'],
                'track' => ['required', 'string', 'max:30'],
                'full_name' => ['required', 'string', 'max:255'],
                'birth_place' => ['required', 'string', 'max:100'],
                'birth_date' => [
                    'required',
                    'date',
                    function (string $attribute, mixed $value, \Closure $fail): void {
                        $age = Carbon::parse($value)->age;
                        if ($age < 11 || $age > 15) {
                            $fail('Usia calon siswa harus berada pada rentang 11 - 15 tahun (usia SMP).');
                        }
                    },
                ],
                'gender' => ['required', 'in:L,P'],
                'address' => ['required', 'string', 'max:500'],
                'province' => ['required', 'string', 'max:100'],
                'city' => ['required', 'string', 'max:100'],
                'kecamatan' => ['required', 'string', 'max:100'],
                'phone' => ['required', 'string', 'max:30'],
                'religion' => ['required', 'string', 'max:30'],
                'previous_school' => ['required', 'string', 'max:255'],
            ],
            2 => [
                'father_name' => ['required', 'string', 'max:255'],
                'father_phone' => ['required', 'string', 'max:30'],
                'mother_name' => ['required', 'string', 'max:255'],
            ],
            3 => [
                'upload_skl' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
                'upload_photo' => ['nullable', 'image', 'max:2048'],
                'upload_kk' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
                'upload_akta' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
                'upload_nisn' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
                'upload_achievement' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            ],
            4 => [
                'dependents_schooling_count' => ['nullable', 'integer', 'min:0', 'max:20'],
                'dependents_not_schooling_count' => ['nullable', 'integer', 'min:0', 'max:20'],
            ],
            default => [],
        };
    }

    public function render()
    {
        $profile = SchoolProfile::current();
        $contact = Contact::primary();

        $provinces = Province::orderBy('name')->pluck('name', 'code');
        $cities = $this->province_code
            ? City::where('province_code', $this->province_code)->orderBy('name')->pluck('name', 'code')
            : collect();
        $districts = $this->city_code
            ? District::where('city_code', $this->city_code)->orderBy('name')->pluck('name', 'code')
            : collect();

        return view('livewire.registration-wizard', [
            'waves' => RegistrationWave::currentlyOpen()->get(),
            'provinces' => $provinces,
            'cities' => $cities,
            'districts' => $districts,
            'profile' => $profile,
            'contact' => $contact,
        ])->layoutData([
            'profile' => $profile,
            'contact' => $contact,
        ]);
    }
}
