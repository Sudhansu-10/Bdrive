@extends('layouts.app')

@section('title', 'Pay for ' . $booking->place_name)

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1200&q=75';

    $cover = $fallbackImg;
    if ($place) {
        $first = $place->place_image_1 ?: $place->activity_image_1;
        if ($first) {
            $cover = asset('storage/' . ltrim($first, '/'));
        }
    }

    $unit = (float) $booking->price;
@endphp

<style>
.pay-page{max-width:1050px;margin:50px auto;padding:0 20px}
.pay-page *{box-sizing:border-box}
.pay-head{text-align:center;margin-bottom:30px}
.pay-head h1{margin:0;color:#06265d;font-size:clamp(26px,4vw,34px);font-weight:900}
.pay-head p{color:#777;margin-top:8px}

.pay-box{display:grid;grid-template-columns:1fr 1fr;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 15px 50px rgba(0,0,0,.10)}
.pay-img{position:relative;min-height:480px;background:#eee}
.pay-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.pay-img::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7),transparent 55%)}
.pay-img-info{position:absolute;z-index:2;left:26px;right:26px;bottom:26px;color:#fff}
.pay-tag{display:inline-block;padding:6px 12px;border-radius:20px;background:#f58220;font-size:11px;font-weight:800;text-transform:uppercase}
.pay-img-info h2{margin:10px 0 6px;font-size:clamp(20px,3vw,28px);line-height:1.2}
.pay-img-info div{font-size:14px;opacity:.95}

.pay-form{padding:40px}
.pay-form h2{margin:0 0 6px;color:#06265d;font-size:24px}
.pay-sub{color:#888;font-size:13px;margin-bottom:22px}

.pay-sum{background:#f8f9fb;border-radius:12px;padding:16px;margin-bottom:18px}
.pay-row{display:flex;justify-content:space-between;gap:14px;padding:7px 0;font-size:13px}
.pay-row span:first-child{color:#888;flex-shrink:0}
.pay-row span:last-child{color:#06265d;font-weight:800;text-align:right;overflow-wrap:anywhere}
.pay-total{display:flex;justify-content:space-between;align-items:center;margin-top:8px;padding-top:12px;border-top:1px dashed #d9dde5}
.pay-total span{font-size:13px;font-weight:800;color:#444}
.pay-total b{font-size:28px;font-weight:900;color:#d9610c}

.pay-btn{width:100%;border:0;border-radius:10px;padding:16px;background:#f58220;color:#fff;font-size:15px;font-weight:900;cursor:pointer;font-family:inherit;transition:.25s}
.pay-btn:hover{background:#06265d;transform:translateY(-2px)}
.pay-btn:disabled{background:#ccc;cursor:not-allowed;transform:none}
.pay-note{margin-top:12px;text-align:center;color:#888;font-size:12px;line-height:1.6}
.pay-back{display:block;margin-top:14px;text-align:center;color:#06265d;font-size:13px;font-weight:700;text-decoration:none}
.pay-back:hover{color:#f58220}

.pay-msg{display:none;margin-bottom:14px;padding:12px 14px;border-radius:9px;font-size:13px;font-weight:700}
.pay-msg.err{display:block;background:#fff0f0;color:#c62828}
.pay-msg.info{display:block;background:#fff8e6;color:#8a5a00}

@media(max-width:800px){
    .pay-page{margin:28px auto;padding:0 12px}
    .pay-box{grid-template-columns:minmax(0,1fr)}
    .pay-img{min-height:240px}
    .pay-form{padding:24px 18px}
}
</style>

<div class="pay-page">

    <div class="pay-head">
        <h1>Complete Your Payment</h1>
        <p>Aapki booking save ho gayi hai. Payment poori hote hi booking confirm ho jayegi.</p>
    </div>

    <div class="pay-box">

        <div class="pay-img">
            <img src="{{ $cover }}" alt="{{ $booking->place_name }}" onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
            <div class="pay-img-info">
                <span class="pay-tag">{{ ucfirst($booking->category) }}</span>
                <h2>{{ $booking->place_name }}</h2>
                @if($place && ($place->city || $place->area))
                    <div>📍 {{ collect([$place->area, $place->city])->filter()->implode(', ') }}</div>
                @endif
            </div>
        </div>

        <div class="pay-form">

            <h2>Payment Summary</h2>
            <div class="pay-sub">Booking ID: #{{ $booking->id }}</div>

            @if($errors->any())
                <div class="pay-msg err" style="display:block">{{ $errors->first() }}</div>
            @endif

            <div class="pay-msg" id="payMsg"></div>

            <div class="pay-sum">
                <div class="pay-row"><span>Name</span><span>{{ $booking->name }}</span></div>
                <div class="pay-row"><span>Contact</span><span>{{ $booking->contact }}</span></div>
                <div class="pay-row"><span>Date</span><span>{{ $booking->booking_date->format('d M Y') }}</span></div>
                <div class="pay-row">
                    <span>Price</span>
                    <span>₹{{ number_format($unit) }} {{ $booking->category === 'stay' ? '(per stay package)' : '(per person)' }}</span>
                </div>
                <div class="pay-row"><span>Persons</span><span>{{ $booking->persons }}</span></div>

                <div class="pay-total">
                    <span>Total payable</span>
                    <b>₹{{ number_format($booking->amount, 2) }}</b>
                </div>
            </div>

            <button type="button" class="pay-btn" id="payBtn">Pay ₹{{ number_format($booking->amount, 2) }} Securely</button>

            <div class="pay-note">
                🔒 Payment Razorpay ke secure gateway se hoga.<br>
                UPI, Card, Net Banking aur Wallet chalenge.
            </div>

            @if($place)
                <a href="{{ route('destination.show', $place->id) }}" class="pay-back">← Back to destination</a>
            @endif

        </div>

    </div>

</div>

{{-- Payment ke baad ye form apne aap submit hota hai --}}
<form id="verifyForm" method="POST" action="{{ route('booking.pay.verify', $booking->public_id) }}" style="display:none">
    @csrf
    <input type="hidden" name="razorpay_payment_id" id="f_pid">
    <input type="hidden" name="razorpay_order_id"   id="f_oid">
    <input type="hidden" name="razorpay_signature"  id="f_sig">
</form>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var btn = document.getElementById('payBtn');
    var msg = document.getElementById('payMsg');

    function show(text, cls) {
        msg.className = 'pay-msg ' + cls;
        msg.textContent = text;
    }

    var options = {
        key: @json($keyId),
        amount: @json($amountPaise),
        currency: 'INR',
        name: 'Beyond Drive+',
        description: @json($booking->place_name),
        order_id: @json($booking->razorpay_order_id),
        prefill: {
            name: @json($booking->name),
            email: @json($booking->email ?? ''),
            contact: @json($booking->contact)
        },
        notes: { booking: @json($booking->public_id) },
        theme: { color: '#f58220' },
        handler: function (r) {
            btn.disabled = true;
            btn.textContent = 'Verifying payment...';
            document.getElementById('f_pid').value = r.razorpay_payment_id;
            document.getElementById('f_oid').value = r.razorpay_order_id;
            document.getElementById('f_sig').value = r.razorpay_signature;
            document.getElementById('verifyForm').submit();
        },
        modal: {
            ondismiss: function () {
                show('Payment poora nahi hua. Neeche button se dobara try kar sakte hain.', 'info');
            }
        }
    };

    var rzp = new Razorpay(options);

    rzp.on('payment.failed', function (resp) {
        var d = resp && resp.error && resp.error.description ? resp.error.description : 'Payment fail ho gaya.';
        show(d + ' Kripya dobara try karein.', 'err');
    });

    function open() { rzp.open(); }

    btn.addEventListener('click', open);

    // Page khulte hi popup apne aap khule
    window.addEventListener('load', function () { setTimeout(open, 500); });
})();
</script>

@endsection