<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

class Payment extends Model
{
    public const METHODS = [
        'online' => 'Bayar Online (Transfer / Portal)',
        'direct' => 'Bayar Langsung di Sekolah',
    ];

    public const STATUSES = [
        'pending_verification' => 'Menunggu Verifikasi Pembayaran',
        'verified' => 'Lunas (Terverifikasi)',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'registration_id',
        'user_id',
        'payment_account_id',
        'payment_method',
        'amount',
        'status',
        'sender_name',
        'sender_bank',
        'paid_at',
        'proof_path',
        'notes',
        'admin_notes',
        'is_bypass',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
            'is_bypass' => 'boolean',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class, 'payment_account_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->payment_method] ?? ucfirst((string) $this->payment_method);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function signedProofUrl(): ?string
    {
        if (empty($this->proof_path)) {
            return null;
        }

        return URL::temporarySignedRoute(
            'payment.proof',
            now()->addMinutes(30),
            ['payment' => $this->id]
        );
    }
}
