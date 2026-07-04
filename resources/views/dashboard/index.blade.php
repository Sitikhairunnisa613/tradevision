@extends('layouts.app')

@section('content')

<div class="hero">

    <h1>

        Analyze Before You Import

    </h1>

    <p>

        TradeVision membantu perusahaan mengambil keputusan impor dengan
        menganalisis kondisi ekonomi, cuaca, nilai tukar mata uang,
        geopolitik, dan berita internasional sebelum melakukan transaksi.

    </p>

</div>

<div class="kpi-grid">

    <div class="card-modern kpi-card">

        <span>

            Trade Confidence

        </span>

        <h2>

            {{ $tradeConfidence }}%

        </h2>

    </div>

    <div class="card-modern kpi-card">

        <span>

            Safe Countries

        </span>

        <h2>

            {{ $safeCountries }}

        </h2>

    </div>

    <div class="card-modern kpi-card">

        <span>

            High Risk

        </span>

        <h2>

            {{ $highRiskCountries }}

        </h2>

    </div>

    <div class="card-modern kpi-card">

        <span>

            Live Alerts

        </span>

        <h2>

            {{ $liveAlerts }}

        </h2>

    </div>

</div>

@endsection