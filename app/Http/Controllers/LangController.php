<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class LangController extends Controller
{
    public function langController($lang)
    {

        Session::put('langkey', $lang);

        return redirect()->back();
    }
}
