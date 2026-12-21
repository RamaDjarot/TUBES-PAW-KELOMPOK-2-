<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('profile.index', [
            'pageTitle' => 'Profil Saya',
            'user' => Auth::user(),
        ]);
    }
}
