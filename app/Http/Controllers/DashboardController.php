<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [

            'tradeConfidence' => 92,

            'safeCountries' => 126,

            'highRiskCountries' => 18,

            'liveAlerts' => 7

        ]);
    }
}