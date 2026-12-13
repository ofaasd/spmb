<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentController extends Controller
{
    private const ALLOWED_FIELDS = [
        'doc_kk',
        'doc_akta',
        'doc_skl',
        'doc_photo',
        'doc_achievement',
        'doc_nisn',
    ];

    public function show(Request $request, Registration $registration, string $field): StreamedResponse
    {
        abort_unless(in_array($field, self::ALLOWED_FIELDS, true), 404);

        $user = $request->user();
        $isOwner = $registration->user_id === $user->id;
        $isStaff = $user->hasAnyRole(['super_admin', 'panitia_verifikator', 'tim_seleksi', 'kepala_sekolah']);
        abort_unless($isOwner || $isStaff, 403);

        $path = $registration->{$field};
        abort_if(empty($path) || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }
}
