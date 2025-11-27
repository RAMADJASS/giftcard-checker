<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function appstore()
    {
        return view('verificar.appstore');
    }

    public function transcash()
    {
        return view('verificar.transcash');
    }

    public function paysafecard()
    {
        return view('verificar.paysafecard');
    }

    public function steam()
    {
        return view('verificar.steam');
    }
}
