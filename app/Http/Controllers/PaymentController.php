<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Registration;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function show(Request $request, Registration $registration): View
    {
        $this->authorizeOwner($request, $registration);

        $accounts = PaymentAccount::active()->get();
        $hasOnlineAccounts = $accounts->whereIn('type', ['bank_transfer', 'payment_portal'])->isNotEmpty();

        return view('student.payment', [
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
            'registration' => $registration->load(['wave', 'latestPayment.account']),
            'accounts' => $accounts,
            'hasOnlineAccounts' => $hasOnlineAccounts,
            'fee' => $registration->wave?->registration_fee ?: 50000,
        ]);
    }

    public function store(Request $request, Registration $registration): RedirectResponse
    {
        $this->authorizeOwner($request, $registration);

        $hasOnlineAccounts = PaymentAccount::active()
            ->whereIn('type', ['bank_transfer', 'payment_portal'])
            ->exists();

        if (! $hasOnlineAccounts && $request->input('payment_method') === 'online') {
            return back()
                ->withErrors(['payment_method' => 'Pembayaran online belum tersedia. Silakan lakukan pembayaran secara langsung (offline) di sekolah atau hubungi Call Center kami.'])
                ->withInput();
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:online,direct'],
            'payment_account_id' => ['nullable', 'exists:payment_accounts,id'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_bank' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['required', 'date'],
            'proof' => [
                $request->input('payment_method') === 'online' ? 'required' : 'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'proof.required' => 'Bukti transfer wajib diunggah untuk skema Bayar Online.',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payments/proofs', 'local');
        }

        Payment::create([
            'registration_id' => $registration->id,
            'user_id' => $request->user()->id,
            'payment_account_id' => $validated['payment_account_id'] ?? null,
            'payment_method' => $validated['payment_method'],
            'amount' => $registration->wave?->registration_fee ?: 50000,
            'status' => 'pending_verification',
            'sender_name' => $validated['sender_name'],
            'sender_bank' => $validated['sender_bank'] ?? null,
            'paid_at' => $validated['paid_at'],
            'proof_path' => $proofPath,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('student.payment.show', $registration)
            ->with('status', 'Laporan pembayaran berhasil dikirim! Menunggu verifikasi panitia.');
    }

    public function showProof(Request $request, Payment $payment): StreamedResponse
    {
        $user = $request->user();
        $isOwner = $payment->user_id === $user->id;
        $isStaff = $user->hasAnyRole(['super_admin', 'panitia_verifikator', 'tim_seleksi', 'kepala_sekolah']);
        abort_unless($isOwner || $isStaff, 403);

        abort_if(empty($payment->proof_path) || ! Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }

    private function authorizeOwner(Request $request, Registration $registration): void
    {
        abort_unless($registration->user_id === $request->user()->id, 403);
    }
}
