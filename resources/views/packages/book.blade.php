@extends('layouts.app')

@section('title', 'Book ' . $package->title)

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1200&q=75';
    $cover = $package->cover ?: $fallbackImg;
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
    width:100%;
    height:100%;
    object-fit:cover;
    position:absolute;
    inset:0;
}

.booking-image-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(0,0,0,.7), transparent 55%);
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

.booking-meta{
    font-size:14px;
    line-height:1.6;
    opacity:.95;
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

.booking-price del{
    display:block;
    font-size:14px;
    font-weight:500;
    opacity:.75;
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

.back-link{
    display:block;
    text-align:center;
    margin-top:14px;
    color:#06265d;
    font-size:13px;
    font-weight:700;
    text-decoration:none;
}

.back-link:hover{ color:#f58220; }

.whatsapp-note{
    text-align:center;
    color:#888;
    font-size:11px;
    margin-top:10px;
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
            Fill in your details and our team will contact you on WhatsApp.
        </p>

    </div>


    <div class="booking-container">


        {{-- IMAGE --}}
        <div class="booking-image">

            <img
                src="{{ $cover }}"
                alt="{{ $package->title }}"
                onerror="this.onerror=null;this.src='{{ $fallbackImg }}'"
            >

            <div class="booking-image-overlay"></div>

            <div class="booking-place-info">

                <span class="booking-category">
                    {{ $package->package_type }}
                </span>

                <h2>{{ $package->title }}</h2>

                <div class="booking-meta">
                    @if($package->route_text)
                        <div>{{ $package->route_text }}</div>
                    @endif

                    @if($package->duration)
                        <div>◷ {{ $package->duration }}</div>
                    @endif

                    @php
                        $loc = collect([$package->location, $package->district])->filter()->implode(', ');
                    @endphp
                    @if($loc)
                        <div>📍 {{ $loc }}</div>
                    @endif
                </div>

                @if($package->price)
                    <div class="booking-price">
                        @if($package->old_price)
                            <del>{{ $package->old_price }}</del>
                        @endif

                        {{ $package->price }}

                        @if($package->price_note)
                            <small>{{ $package->price_note }}</small>
                        @endif
                    </div>
                @endif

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
                action="{{ route('packages.book.store', $package) }}"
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
                            value="{{ old('persons', 1) }}"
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
                        <span>Package</span>
                        <span>{{ $package->title }}</span>
                    </div>

                    <div class="summary-row">
                        <span>Type</span>
                        <span>{{ $package->package_type }}</span>
                    </div>

                    @if($package->route_text)
                        <div class="summary-row">
                            <span>Route</span>
                            <span>{{ $package->route_text }}</span>
                        </div>
                    @endif

                    @if($package->duration)
                        <div class="summary-row">
                            <span>Duration</span>
                            <span>{{ $package->duration }}</span>
                        </div>
                    @endif

                    @if($package->price)
                        <div class="summary-row">
                            <span>Price</span>
                            <span>{{ $package->price }}{{ $package->price_note ? ' · ' . $package->price_note : '' }}</span>
                        </div>
                    @endif

                </div>


                <button type="submit" class="confirm-btn">
                    Confirm Booking &amp; Continue to WhatsApp
                </button>

                <div class="whatsapp-note">
                    Your details will be sent to our WhatsApp. Our team will confirm shortly.
                </div>

                <a href="{{ route('packages.show', $package) }}" class="back-link">← Back to package details</a>

            </form>

        </div>

    </div>

</div>

@endsection