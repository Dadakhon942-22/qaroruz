<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch($locale)
    {
        session(['locale' => $locale]);
        return redirect()->back();
    }
}