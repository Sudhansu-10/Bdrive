@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')

<style>
.ok-page{max-width:640px;margin:60px auto;padding:0 20px}
.ok-page *{box-sizing:border-box}
.ok-card{background:#fff;border-radius:20px;padding:36px 30px;text-align:center;box-shadow:0 15px 50px rgba(0,0,0,.10)}
.ok-ic{width:76px;height:76px;margin:0 auto 16px;border-radius:50%;background:#eaf8ef;color:#16833b;display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:900}
.ok-card h1{margin:0;color:#06265d;font-size:clamp(24px,4vw,30px);font-weight:900}
.ok-card p{margin:8px 0 22px;color:#777;font-size:14px;line-height:1.6}
.ok-sum{text-align:left;background:#f8f9fb;border-radius:12px;padding:16px;margin-bottom:22px}
.ok-row{display:flex;justify-content:space-between;gap:14px;padding:7px 0;font-size:13px;border-bottom:1px dashed #e3e6ec}
.ok-row:last-child{border-bottom:0}
.ok-row span:first-child{color:#888;flex-shrink:0}
.ok-row span:last-child{color:#06265d;font-weight:800;text-align:right;overflow-wrap:anywhere}
.ok-btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:15px;border-radius:11px;font-size:15px;font-weight:800;text-decoration:none;margin-top:10px;transition:.2s}
.ok-btn.wa{background:#25d366;color:#fff}
.ok-btn.wa:hover{background:#1ebe5b}
.ok-btn.ghost{background:#eef3fb;color:#06265d}
.ok-btn.ghost:hover{background:#06265d;color:#fff}
@media(max-width:600px){
    .ok-page{margin:30px auto;padding:0 12px}
    .ok-card{padding:28px 18px}
}
</style>

<div class="ok-page">
    <div class="ok-card">

        <div class="ok-ic">✓</div>

        <h1>Payment Successful!</h1>
        <p>Dhanyavad {{ $booking->name }} ji! Aapki booking confirm ho gayi hai. Hamari team jaldi aapse contact karegi.</p>

        <div class="ok-sum">
            <div class="ok-row"><span>Booking ID</span><span>{{ strtoupper(substr($booking->public_id, 0, 8)) }}</span></div>
            <div class="ok-row"><span>Payment ID</span><span>{{ $booking->razorpay_payment_id }}</span></div>
            <div class="ok-row"><span>Package</span><span>{{ $package->title }}</span></div>
            <div class="ok-row"><span>Persons</span><span>{{ $booking->persons }}</span></div>
            <div class="ok-row"><span>Travel date</span><span>{{ $booking->booking_date->format('d M Y') }}</span></div>
            <div class="ok-row"><span>Amount paid</span><span>₹{{ number_format($booking->amount, 2) }}</span></div>
        </div>

        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ok-btn wa">💬 Send confirmation on WhatsApp</a>
        <a href="{{ route('packages') }}" class="ok-btn ghost">Browse more packages</a>
        <a href="{{ route('home') }}" class="ok-btn ghost">Back to Home</a>

    </div>
</div>

@endsection