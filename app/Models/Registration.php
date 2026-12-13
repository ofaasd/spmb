<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\URL;

class Registration extends Model
{
    public const TRACKS = [
        'umum' => 'Umum',
    ];

    public const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Menunggu Verifikasi',
        'revision_needed' => 'Perlu Perbaikan Berkas',
        'verified' => 'Terverifikasi (Siap Wawancara)',
        'accepted' => 'Diterima',
        'not_accepted' => 'Tidak Diterima',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'registration_number',
        'user_id',
        'registration_wave_id',
        'track',
        'status',
        'verification_notes',
        'verified_by',
        'verified_at',
        'submitted_at',
        'full_name',
        'nisn',
        'nik',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'child_order',
        'siblings_count',
        'previous_school',
        'previous_school_npsn',
        'previous_school_address',
        'phone',
        'email',
        'address',
        'rt_rw',
        'kelurahan',
        'kecamatan',
        'province',
        'city',
        'postal_code',
        'latitude',
        'longitude',
        'distance_km',
        'father_name',
        'father_age',
        'father_education',
        'father_nik',
        'father_job',
        'father_phone',
        'father_income',
        'mother_name',
        'mother_age',
        'mother_education',
        'mother_nik',
        'mother_job',
        'mother_phone',
        'mother_income',
        'guardian_name',
        'guardian_phone',
        'parent_income_range',
        'parent_address',
        'parent_religion',
        'average_report_score',
        'quran_juz_memorized',
        'achievement_level',
        'achievement_description',
        'doc_kk',
        'doc_akta',
        'doc_skl',
        'doc_photo',
        'doc_achievement',
        'doc_nisn',
        'other_school_applied',
        'dependents_schooling_count',
        'dependents_not_schooling_count',
        'info_source',
        'reason_choosing_school',
        'expectations',
        'worship_habits',
        'exam_room',
        'exam_schedule',
        'selection_score_academic',
        'selection_score_quran',
        'selection_score_interview',
        'selection_final_score',
        'selection_notes',
        'decided_by',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'verified_at' => 'datetime',
            'submitted_at' => 'datetime',
            'exam_schedule' => 'datetime',
            'decided_at' => 'datetime',
            'latitude' => 'float',
            'longitude' => 'float',
            'distance_km' => 'float',
            'average_report_score' => 'float',
            'quran_juz_memorized' => 'integer',
            'child_order' => 'integer',
            'siblings_count' => 'integer',
            'father_age' => 'integer',
            'mother_age' => 'integer',
            'dependents_schooling_count' => 'integer',
            'dependents_not_schooling_count' => 'integer',
            'worship_habits' => 'array',
            'selection_score_academic' => 'float',
            'selection_score_quran' => 'float',
            'selection_score_interview' => 'float',
            'selection_final_score' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(RegistrationWave::class, 'registration_wave_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function isPaymentVerified(): bool
    {
        return $this->payments()->where('status', 'verified')->exists();
    }

    public function getTrackLabelAttribute(): string
    {
        return self::TRACKS[$this->track] ?? ucfirst((string) $this->track);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function signedDocumentUrl(string $field): ?string
    {
        if (empty($this->{$field})) {
            return null;
        }

        return URL::temporarySignedRoute(
            'private.document',
            now()->addMinutes(30),
            ['registration' => $this->id, 'field' => $field]
        );
    }

    public static function generateNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "SPMB-{$year}-";
        $latest = static::whereNotNull('registration_number')
            ->where('registration_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('registration_number');

        $nextSeq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
    }
}
