@extends('layouts.app')

@section('title', 'Edit Package Booking')

@section('content')

@php
    $pkg = $booking->package;
    $on  = (bool) $booking->approved_at;
@endphp

<style>

.edit-booking-page{
    max-width:900px;
    margin:45px auto;
    padding:0 20px;
}

.edit-header{
    margin-bottom:25px;
}

.edit-header h1{
    margin:0;
    color:#06265d;
    font-size:30px;
    font-weight:900;
}

.edit-header p{
    color:#888;
    font-size:13px;
    margin-top:7px;
}


/* MAIN BOX */

.edit-box{
    background:#fff;
    border:1px solid #eee;
    border-radius:16px;
    box-shadow:0 12px 40px rgba(0,0,0,.07);
    overflow:hidden;
}


/* PACKAGE HEADER */

.package-header{
    padding:22px 25px;
    background:#06265d;
    color:#fff;
}

.package-header small{
    display:block;
    color:#bfc9db;
    font-size:10px;
    font-weight:700;
    text-transform:uppercase;
    margin-bottom:6px;
}

.package-header h2{
    margin:0;
    font-size:21px;
    font-weight:900;
}

.package-info{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:10px;
}

.package-tag{
    display:inline-flex;
    padding:6px 10px;
    border-radius:20px;
    background:rgba(255,255,255,.12);
    color:#fff;
    font-size:10px;
    font-weight:700;
}

.package-tag.ok{
    background:#16833b;
}


/* FORM */

.edit-form{
    padding:30px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
    min-width:0;
}

.form-group.full{
    grid-column:1 / -1;
}

.form-group label{
    color:#333;
    font-size:11px;
    font-weight:800;
}

.form-group input,
.form-group select{
    width:100%;
    box-sizing:border-box;
    padding:13px 14px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
    font-size:13px;
    font-family:inherit;
    transition:.25s;
}

.form-group input:focus,
.form-group select:focus{
    border-color:#f58220;
    box-shadow:0 0 0 3px rgba(245,130,32,.08);
}


/* APPROVAL */

.approve-box{
    grid-column:1 / -1;
    display:flex;
    align-items:center;
    gap:14px;
    padding:16px 18px;
    border:1.5px solid #e1e1e1;
    border-radius:11px;
    background:#fff;
    cursor:pointer;
    transition:.2s;
}

.approve-box.on{
    border-color:#16833b;
    background:#e9f8ee;
}

.approve-box input{
    width:22px;
    height:22px;
    accent-color:#16833b;
    cursor:pointer;
    margin:0;
    flex-shrink:0;
}

.approve-box strong{
    display:block;
    color:#06265d;
    font-size:13px;
    font-weight:900;
}

.approve-box span{
    display:block;
    margin-top:3px;
    color:#777;
    font-size:11px;
    line-height:1.5;
}


/* PACKAGE DETAILS */

.package-details{
    grid-column:1 / -1;
    padding:18px;
    background:#f8f9fb;
    border-radius:10px;
    margin-top:3px;
}

.package-details-title{
    color:#888;
    font-size:10px;
    font-weight:900;
    text-transform:uppercase;
    margin-bottom:12px;
}

.package-details-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
}

.package-detail{
    padding:12px;
    background:#fff;
    border:1px solid #eee;
    border-radius:8px;
    min-width:0;
}

.package-detail span{
    display:block;
    color:#999;
    font-size:9px;
    margin-bottom:5px;
}

.package-detail strong{
    color:#06265d;
    font-size:12px;
    overflow-wrap:anywhere;
}


/* BUTTONS */

.form-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
    padding-top:20px;
    border-top:1px solid #eee;
}

.cancel-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:13px 20px;
    border-radius:8px;
    background:#f2f2f2;
    color:#555;
    text-decoration:none;
    font-size:11px;
    font-weight:800;
}

.update-btn{
    border:0;
    padding:13px 24px;
    border-radius:8px;
    background:#f58220;
    color:#fff;
    font-size:11px;
    font-weight:900;
    cursor:pointer;
    transition:.25s;
}

.update-btn:hover{
    background:#06265d;
    transform:translateY(-2px);
}


/* ERROR */

.error-box{
    margin-bottom:20px;
    padding:14px;
    border-radius:8px;
    background:#fff0f0;
    color:#c62828;
    font-size:12px;
}

.error-box ul{
    margin:0;
    padding-left:18px;
}


/* RESPONSIVE */

@media(max-width:700px){

    .edit-booking-page{
        margin:25px auto;
        padding:0 12px;
    }

    .edit-header h1{
        font-size:24px;
    }

    .edit-form{
        padding:20px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .form-group.full,
    .approve-box,
    .package-details{
        grid-column:auto;
    }

    .package-details-grid{
        grid-template-columns:1fr;
    }

    .form-actions{
        flex-direction:column;
    }

    .cancel-btn,
    .update-btn{
        width:100%;
        box-sizing:border-box;
        text-align:center;
    }
}

</style>


<div class="edit-booking-page">


    {{-- HEADER --}}

    <div class="edit-header">

        <h1>
            Edit Package Booking #{{ $booking->id }}
        </h1>

        <p>
            Update customer information, travel date, persons, payment status and approval.
        </p>

    </div>


    <div class="edit-box">


        {{-- PACKAGE HEADER --}}

        <div class="package-header">

            <small>
                Selected Package
            </small>

            <h2>
                {{ $pkg->title ?? 'Package removed' }}
            </h2>

            <div class="package-info">

                @if(!empty($pkg->package_type))
                    <span class="package-tag">
                        {{ $pkg->package_type }}
                    </span>
                @endif

                @if((float) $booking->amount > 0)
                    <span class="package-tag">
                        ₹{{ number_format((float) $booking->amount) }}
                    </span>
                @elseif(!empty($pkg->price))
                    <span class="package-tag">
                        {{ $pkg->price }}
                    </span>
                @endif

                <span class="package-tag">
                    Booking #{{ $booking->id }}
                </span>

                @if($on)
                    <span class="package-tag ok">
                        ✔ Approved
                    </span>
                @endif

            </div>

        </div>


        {{-- FORM --}}

        <form
            action="{{ route('admin.package-bookings.update', $booking) }}"
            method="POST"
            class="edit-form"
        >

            @csrf

            @method('PUT')


            @if($errors->any())

                <div class="error-box">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <div class="form-grid">


                {{-- NAME --}}

                <div class="form-group">

                    <label>
                        CUSTOMER NAME *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $booking->name) }}"
                        maxlength="100"
                        required
                    >

                </div>


                {{-- CONTACT --}}

                <div class="form-group">

                    <label>
                        CONTACT NUMBER *
                    </label>

                    <input
                        type="text"
                        name="contact"
                        value="{{ old('contact', $booking->contact) }}"
                        maxlength="20"
                        required
                    >

                </div>


                {{-- EMAIL --}}

                <div class="form-group">

                    <label>
                        EMAIL
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $booking->email) }}"
                        maxlength="150"
                    >

                </div>


                {{-- CITY --}}

                <div class="form-group">

                    <label>
                        CITY *
                    </label>

                    <input
                        type="text"
                        name="city"
                        value="{{ old('city', $booking->city) }}"
                        maxlength="100"
                        required
                    >

                </div>


                {{-- PERSONS --}}

                <div class="form-group">

                    <label>
                        NUMBER OF PERSONS *
                    </label>

                    <input
                        type="number"
                        name="persons"
                        min="1"
                        max="100"
                        value="{{ old('persons', $booking->persons) }}"
                        required
                    >

                </div>


                {{-- DATE --}}

                <div class="form-group">

                    <label>
                        TRAVEL DATE *
                    </label>

                    <input
                        type="date"
                        name="booking_date"
                        value="{{ old(
                            'booking_date',
                            $booking->booking_date
                                ? $booking->booking_date->format('Y-m-d')
                                : ''
                        ) }}"
                        required
                    >

                </div>


                {{-- PAYMENT STATUS --}}

                <div class="form-group full">

                    <label>
                        PAYMENT STATUS *
                    </label>

                    <select name="status" required>

                        @foreach(['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'cancelled' => 'Cancelled'] as $val => $label)

                            <option value="{{ $val }}"
                                {{ old('status', $booking->status) == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- APPROVAL --}}

                <label class="approve-box {{ $on ? 'on' : '' }}">

                    <input
                        type="checkbox"
                        name="approved"
                        value="1"
                        {{ old('approved', $on) ? 'checked' : '' }}
                    >

                    <div>

                        <strong>Approve this booking &amp; give 100 coins</strong>

                        <span>
                            Tick: booking is approved and the user gets the 100-coin reward on their profile
                            (only if the user has an account).
                            Untick: approval and coins are removed.
                        </span>

                    </div>

                </label>


                {{-- PACKAGE DETAILS --}}

                <div class="package-details">

                    <div class="package-details-title">
                        Package Information
                    </div>


                    <div class="package-details-grid">


                        <div class="package-detail">

                            <span>
                                PACKAGE
                            </span>

                            <strong>
                                {{ $pkg->title ?? '-' }}
                            </strong>

                        </div>


                        <div class="package-detail">

                            <span>
                                TYPE
                            </span>

                            <strong>
                                {{ $pkg->package_type ?? '-' }}
                            </strong>

                        </div>


                        <div class="package-detail">

                            <span>
                                PACKAGE PRICE
                            </span>

                            <strong>
                                {{ $pkg->price ?? '-' }}
                            </strong>

                        </div>


                        @if(!empty($pkg->route_text))
                            <div class="package-detail">

                                <span>
                                    ROUTE
                                </span>

                                <strong>
                                    {{ $pkg->route_text }}
                                </strong>

                            </div>
                        @endif


                        @if(!empty($pkg->duration))
                            <div class="package-detail">

                                <span>
                                    DURATION
                                </span>

                                <strong>
                                    {{ $pkg->duration }}
                                </strong>

                            </div>
                        @endif


                        <div class="package-detail">

                            <span>
                                AMOUNT PAID / PAYABLE
                            </span>

                            <strong>
                                {{ (float) $booking->amount > 0 ? '₹' . number_format((float) $booking->amount) : '-' }}
                            </strong>

                        </div>


                    </div>

                </div>


            </div>


            {{-- ACTIONS --}}

            <div class="form-actions">

                <a
                    href="{{ route('admin.bookings.index', ['tab' => 'packages']) }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="update-btn"
                >
                    Update Booking
                </button>

            </div>


        </form>

    </div>

</div>

@endsection