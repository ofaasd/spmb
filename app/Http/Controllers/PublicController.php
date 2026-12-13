<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\RegistrationStep;
use App\Models\RegistrationWave;
use App\Models\SchoolProfile;
use App\Models\Slideshow;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'profile' => SchoolProfile::current(),
            'slideshows' => Slideshow::active()->get(),
            'waves' => RegistrationWave::active()->get(),
            'steps' => RegistrationStep::active()->take(4)->get(),
            'contact' => Contact::primary(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile', [
            'profile' => SchoolProfile::current(),
            'contact' => Contact::primary(),
        ]);
    }

    public function steps(): View
    {
        return view('public.steps', [
            'profile' => SchoolProfile::current(),
            'steps' => RegistrationStep::active()->get(),
            'waves' => RegistrationWave::active()->get(),
            'contact' => Contact::primary(),
        ]);
    }
}
