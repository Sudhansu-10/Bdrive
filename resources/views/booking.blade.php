@extends('layouts.app')

@section('title', 'Book ' . $touristPlace->name )

@section('content')

@php
    $unitPrice = (float) ($touristPlace->discount_price ?: $touristPlace->actual_price);
    $isStay    = $touristPlace->category === 'stay';
    $startPersons = (int) old('persons', $touristPlace->persons ?: 1);
@endphp

<style>

.booking-page{
    max-width:1150px;
    margin:50px auto;
    padding:0 20px;
}
.booking-page *{box-sizing:border-box}

.booking-header{
    text-align:center;
    margin-bottom:35px;
}

.booking-header h1{
    margin:0;
    color:#06265d;
    font-size:clamp(26px,4vw,34px);
    font-weight:900;
}

.booking-header p{
    color:#777;
    margin-top:8px;
}

.booking-container{
    display:grid;
    grid-template-columns:1fr 1fr;
    background:#fff;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 50px rgba(0,0,0,.10);
}

.booking-image{
    min-height:600px;
    position:relative;
    background:#eee;
}

.booking-image img{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
}

.booking-image-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,.65), transparent 55%);
}

.booking-place-info{
    position:absolute;
    bottom:30px;
    left:30px;
    right:30px;
    color:#fff;
}

.booking-place-info h2{
    margin:10px 0 8px;
    font-size:clamp(22px,3vw,30px);
    line-height:1.2;
}

.booking-category{
    display:inline-block;
    padding:7px 12px;
    border-radius:20px;
    background:#f58220;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
}

.booking-price{
    margin-top:15px;
    font-size:25px;
    font-weight:900;
}

.booking-price small{
    display:block;
    font-size:12px;
    font-weight:500;
    opacity:.85;
}

.booking-form-box{
    padding:45px;
}

.booking-form-box h2{
    margin:0 0 7px;
    color:#06265d;
    font-size:25px;
}

.form-subtitle{
    color:#888;
    font-size:13px;
    margin-bottom:25px;
}

.booking-form{
    display:grid;
    gap:16px;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
    min-width:0;
}

.form-group label{
    color:#333;
    font-size:12px;
    font-weight:800;
}

.form-group input{
    width:100%;
    padding:14px 15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    font-size:14px;
    font-family:inherit;
    transition:.25s;
}

.form-group input:focus{
    border-color:#f58220;
    box-shadow:0 0 0 3px rgba(245,130,32,.10);
}

.package-summary{
    padding:17px;
    background:#f8f9fb;
    border-radius:10px;
    margin-top:5px;
}

.summary-title{
    font-size:11px;
    font-weight:900;
    color:#888;
    text-transform:uppercase;
    margin-bottom:10px;
}

.summary-row{
    display:flex;
    justify-content:space-between;
    gap:15px;
    padding:6px 0;
    font-size:12px;
}

.summary-row span:first-child{
    color:#888;
    flex-shrink:0;
}

.summary-row span:last-child{
    color:#06265d;
    font-weight:800;
    text-align:right;
    overflow-wrap:anywhere;
}

.summary-total{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    margin-top:8px;
    padding-top:12px;
    border-top:1px dashed #d9dde5;
}

.summary-total span{
    font-size:13px;
    font-weight:800;
    color:#444;
}

.summary-total b{
    font-size:24px;
    font-weight:900;
    color:#d9610c;
}

.confirm-btn{
    width:100%;
    border:0;
    padding:16px;
    border-radius:9px;
    background:#f58220;
    color:#fff;
    font-size:14px;
    font-weight:900;
    cursor:pointer;
    transition:.3s;
    margin-top:5px;
    font-family:inherit;
}

.confirm-btn:hover{
    background:#06265d;
    transform:translateY(-2px);
}

.whatsapp-note{
    text-align:center;
    color:#888;
    font-size:11px;
    margin-top:10px;
    line-height:1.6;
}

.error-box{
    background:#fff0f0;
    color:#c62828;
    padding:12px;
    border-radius:8px;
    font-size:12px;
    margin-bottom:15px;
}

.error-box ul{
    margin:0;
    padding-left:18px;
}

@media(max-width:800px){

    .booking-page{
        margin:30px auto;
        padding:0 12px;
    }

    .booking-container{
        grid-template-columns:1fr;
    }

    .booking-image{
        min-height:320px;
    }

    .booking-form-box{
        padding:25px 20px;
    }

    .booking-place-info{
        left:20px;
        right:20px;
        bottom:22px;
    }
}

@media(max-width:480px){

    .form-row{
        grid-template-columns:minmax(0,1fr);
    }

    .booking-image{
        min-height:280px;
    }
}

</style>


<div class="booking-page">

    <div class="booking-header">

        <h1>Complete Your Booking</h1>

        <p>
            Fill in your details, then pay securely online to confirm your booking.
        </p>

    </div>


    <div class="booking-container">


        {{-- IMAGE --}}
        <div class="booking-image">

            @if($touristPlace->place_image_1)

                <img
                    src="{{ asset('storage/' . $touristPlace->place_image_1) }}"
                    alt="{{ $touristPlace->name }}"
                >

            @elseif($touristPlace->activity_image_1)

                <img
                    src="{{ asset('storage/' . $touristPlace->activity_image_1) }}"
                    alt="{{ $touristPlace->name }}"
                >

            @else

                <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#999;">
                    No Image
                </div>

            @endif

            <div class="booking-image-overlay"></div>

            <div class="booking-place-info">

                <span class="booking-category">
                    {{ ucfirst($touristPlace->category) }}
                </span>

                <h2>{{ $touristPlace->name }}</h2>

                <div>
                    📍
                    {{ $touristPlace->area ? $touristPlace->area . ', ' : '' }}
                    {{ $touristPlace->city }}
                </div>

                <div class="booking-price">

                    @if($unitPrice > 0)
                        ₹{{ number_format($unitPrice) }}
                        <small>{{ $isStay ? 'per stay package' : 'per person' }}</small>
                    @else
                        Price on request
                    @endif

                </div>

            </div>

        </div>


        {{-- FORM --}}
        <div class="booking-form-box">

            <h2>Booking Details</h2>

            <div class="form-subtitle">
                Enter your information below.
            </div>


            @if($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form
                action="{{ route('booking.store', $touristPlace->id) }}"
                method="POST"
                class="booking-form"
            >

                @csrf

                {{-- NAME --}}
                <div class="form-group">
                    <label for="name">FULL NAME *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', auth()->user()->name ?? '') }}"
                        placeholder="Enter your full name"
                        maxlength="100"
                        required
                    >
                </div>

                {{-- CONTACT + EMAIL --}}
                <div class="form-row">

                    <div class="form-group">
                        <label for="contact">CONTACT NUMBER *</label>
                        <input
                            type="tel"
                            id="contact"
                            name="contact"
                            value="{{ old('contact') }}"
                            placeholder="Mobile number"
                            maxlength="20"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">EMAIL</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            placeholder="Email address"
                            maxlength="150"
                        >
                    </div>

                </div>

                {{-- CITY --}}
                <div class="form-group">
                    <label for="city">YOUR CITY *</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        placeholder="Which city are you travelling from?"
                        maxlength="100"
                        required
                    >
                </div>

                {{-- PERSONS + DATE --}}
                <div class="form-row">

                    <div class="form-group">
                        <label for="persons">NUMBER OF PERSONS *</label>
                        <input
                            type="number"
                            id="persons"
                            name="persons"
                            min="1"
                            max="100"
                            value="{{ $startPersons }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="booking_date">BOOKING DATE *</label>
                        <input
                            type="date"
                            id="booking_date"
                            name="booking_date"
                            value="{{ old('booking_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                    </div>

                </div>


                {{-- SELECTED PACKAGE SUMMARY --}}
                <div class="package-summary">

                    <div class="summary-title">Selected Package</div>

                    <div class="summary-row">
                        <span>Place</span>
                        <span>{{ $touristPlace->name }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Category</span>
                        <span>{{ ucfirst($touristPlace->category) }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Price</span>
                        <span>
                            @if($unitPrice > 0)
                                ₹{{ number_format($unitPrice) }} {{ $isStay ? '(per stay package)' : '(per person)' }}
                            @else
                                On request
                            @endif
                        </span>
                    </div>

                    <div class="summary-row">
                        <span>Persons</span>
                        <span id="sumPersons">{{ $startPersons }}</span>
                    </div>

                    <div class="summary-total">
                        <span>Total payable</span>
                        <b id="sumTotal">
                            @if($unitPrice > 0)
                                ₹{{ number_format($isStay ? $unitPrice : $unitPrice * $startPersons) }}
                            @else
                                —
                            @endif
                        </b>
                    </div>

                </div>


                <button type="submit" class="confirm-btn">
                    @if($unitPrice > 0)
                        Confirm Booking &amp; Proceed to Payment
                    @else
                        Confirm Booking &amp; Continue to WhatsApp
                    @endif
                </button>

                <div class="whatsapp-note">
                    @if($unitPrice > 0)
                        Agle step mein Razorpay se secure payment hoga. UPI, Card aur Net Banking chalenge.
                    @else
                        Is place ka price tay nahi hai. Aapki details hamare WhatsApp par jayengi.
                    @endif
                </div>

            </form>

        </div>

    </div>

</div>

<script>
(function () {
    var unit   = @json($unitPrice);
    var isStay = @json($isStay);

    var persons = document.getElementById('persons');
    var sumP    = document.getElementById('sumPersons');
    var sumT    = document.getElementById('sumTotal');

    function inr(n) {
        return '₹' + Number(n).toLocaleString('en-IN', { maximumFractionDigits: 0 });
    }

    function update() {
        var n = parseInt(persons.value, 10);
        if (!n || n < 1) n = 1;
        if (n > 100) n = 100;

        sumP.textContent = n;

        if (unit > 0) {
            sumT.textContent = inr(isStay ? unit : unit * n);
        }
    }

    persons.addEventListener('input', update);
    update();
})();
</script>

@endsection