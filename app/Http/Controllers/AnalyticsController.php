<?php

namespace App\Http\Controllers;

class AnalyticsController extends Controller
{
    public function spk()
    {
        return view('spk.index');
    }

    public function ba()
    {
        return view('ba.index');
    }
}
