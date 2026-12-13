<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Registration;
use App\Models\SchoolProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $registrations = $request->user()
            ->registrations()
            ->with(['wave', 'latestPayment'])
            ->latest('id')
            ->get();

        return view('student.dashboard', [
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
            'registrations' => $registrations,
        ]);
    }

    public function downloadProof(Request $request, Registration $registration): Response
    {
        $this->authorizeOwnerOrStaff($request, $registration);

        abort_if($registration->status === 'draft', 403, 'Formulir masih berstatus draft.');
        abort_unless($registration->isPaymentVerified(), 403, 'Bukti pendaftaran hanya dapat dicetak setelah pembayaran diverifikasi oleh panitia.');

        $pdf = Pdf::loadView('pdf.bukti-pendaftaran', [
            'registration' => $registration->load('wave'),
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
        ])->setPaper('a4');

        $filename = 'Bukti-Pendaftaran-' . ($registration->registration_number ?? $registration->id) . '.pdf';

        return $pdf->stream($filename);
    }

    public function downloadExamCard(Request $request, Registration $registration): Response
    {
        $this->authorizeOwnerOrStaff($request, $registration);

        abort_unless(
            in_array($registration->status, ['verified', 'accepted', 'not_accepted'], true),
            403,
            'Kartu pendaftaran hanya tersedia setelah berkas terverifikasi.'
        );

        $pdf = Pdf::loadView('pdf.kartu-ujian', [
            'registration' => $registration->load('wave'),
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
        ])->setPaper('a4');

        $filename = 'Kartu-Pendaftaran-' . ($registration->registration_number ?? $registration->id) . '.pdf';

        return $pdf->stream($filename);
    }

    public function downloadAnnouncement(Request $request, Registration $registration): Response
    {
        $this->authorizeOwnerOrStaff($request, $registration);

        abort_unless(
            in_array($registration->status, ['accepted', 'not_accepted'], true),
            403,
            'Surat pengumuman kelulusan belum diterbitkan.'
        );

        $pdf = Pdf::loadView('pdf.surat-kelulusan', [
            'registration' => $registration->load('wave'),
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
        ])->setPaper('a4');

        $filename = 'Surat-Kelulusan-' . ($registration->registration_number ?? $registration->id) . '.pdf';

        return $pdf->stream($filename);
    }

    private function authorizeOwnerOrStaff(Request $request, Registration $registration): void
    {
        $user = $request->user();
        $isOwner = $registration->user_id === $user->id;
        $isStaff = $user->hasAnyRole(['super_admin', 'panitia_verifikator', 'tim_seleksi', 'kepala_sekolah']);

        abort_unless($isOwner || $isStaff, 403);
    }
}
