@extends('layouts.app')

@section('title', 'Odisha Tour Packages | Beyond Drive+ ')

@section('meta_description', 'Explore Odisha tour packages covering Puri, Konark, Bhitarkanika, Similipal, Daringbadi and more. Find Odisha holiday packages and send your booking enquiry on WhatsApp.')

@section('content')

@php
    $isLoggedIn = auth()->check();

    // Guest clicks "Login to book" -> after login Laravel sends them back to this page
    if (!$isLoggedIn) {
        session(['url.intended' => url()->current() . '#odisha-packages']);
    }
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap');

.odp{
    --blue:#f97316;--blue-d:#ea580c;--ink:#171717;--text:#404040;--muted:#737373;--line:#e5e5e5;--bg:#ffffff;--green:#15803d;--red:#dc2626;--tint:#fff2e8;
    --btn:linear-gradient(100deg,#fb923c,#ea580c);
    font-family:'Lato',system-ui,sans-serif;background:#fff;color:var(--ink);min-height:100vh;padding-bottom:0;overflow-x:clip
}
.odp *{box-sizing:border-box}
.odp :focus-visible{outline:3px solid var(--blue);outline-offset:2px}
.odp .container{width:min(1180px,94%);margin:auto}

/* ---------- HERO ---------- */
.odp-hero{position:relative;padding:44px 0 86px;color:#fff;
    background:linear-gradient(100deg,rgba(0,0,0,.82),rgba(30,30,30,.62),rgba(234,88,12,.42)),url('{{ asset('images/odisha-hero.jpg') }}') center/cover,#171717}
.odp-hero h1{margin:0 0 10px;font-size:clamp(28px,4.6vw,48px);line-height:1.12;font-weight:900;max-width:760px}
.odp-hero p{margin:0;max-width:620px;font-size:clamp(14px,1.6vw,16px);line-height:1.7;color:rgba(255,255,255,.9)}

/* search card overlapping hero */
.odp-searchcard{position:relative;z-index:5;margin-top:-52px;background:#fff;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,.18);padding:14px;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:10px;align-items:center}
.odp-search{position:relative;min-width:0}
.odp-search input{width:100%;height:54px;padding:0 16px 0 46px;border:2px solid transparent;border-radius:8px;background:var(--bg);font:700 15px 'Lato',sans-serif;color:var(--ink);outline:0;transition:.2s}
.odp-search input:focus{border-color:var(--blue);background:#fff}
.odp-search-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);font-size:20px;color:var(--blue);pointer-events:none}
.odp-sort{height:54px;border:2px solid transparent;border-radius:8px;background:var(--bg);padding:0 14px;font:700 14px 'Lato',sans-serif;color:var(--ink);cursor:pointer;outline:0}
.odp-sort:focus{border-color:var(--blue)}

/* ---------- LISTING LAYOUT ---------- */
.odp-listing{padding:22px 0 50px}
.odp-layout{display:grid;grid-template-columns:240px minmax(0,1fr);gap:18px;align-items:start}

/* login notice */
.odp-login-note{display:flex;align-items:center;gap:14px;flex-wrap:wrap;justify-content:space-between;margin-bottom:16px;padding:14px 20px;border-radius:8px;background:#fff7ed;border:1px solid #fed7aa;font-size:14px;color:var(--text)}
.odp-login-note b{color:var(--ink)}
.odp-login-note a{color:var(--blue-d);font-weight:900;text-decoration:underline}

/* sidebar */
.odp-side{background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,.12);padding:18px 16px;position:sticky;top:84px}
.odp-side h3{margin:0 0 10px;font-size:15px;font-weight:900}
.odp-block{padding-bottom:16px;margin-bottom:16px;border-bottom:1px solid var(--line)}
.odp-block:last-of-type{border-bottom:0;margin-bottom:0;padding-bottom:0}
.odp-opt{display:flex;align-items:center;gap:10px;padding:6px 0;font-size:14px;color:var(--text);cursor:pointer}
.odp-opt input{width:16px;height:16px;accent-color:var(--blue);margin:0;cursor:pointer}
.odp-reset{display:block;width:100%;margin-top:14px;border:0;background:none;color:var(--blue);font:900 13px 'Lato',sans-serif;cursor:pointer;text-align:center}
.odp-toggle{display:none}

/* heading */
.odp-head{display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:14px}
.odp-head h2{margin:0;font-size:clamp(20px,2.6vw,26px);font-weight:900}
.odp-head span{font-size:14px;color:var(--muted)}
.odp-head b{color:var(--ink)}

/* ---------- CARD ---------- */
.odp-grid{display:flex;flex-direction:column;gap:14px}
.odp-card{display:grid;grid-template-columns:240px minmax(0,1fr) 210px;background:#fff;border-radius:14px;border:1px solid #ededed;box-shadow:0 5px 20px rgba(0,0,0,.06);overflow:hidden;transition:border-color .2s,box-shadow .2s,transform .2s;min-width:0}
.odp-card:hover{border-color:#fb923c;box-shadow:0 10px 28px rgba(0,0,0,.10);transform:translateY(-2px)}

.odp-photo{position:relative;margin:12px 0 12px 12px;border-radius:8px;overflow:hidden;background:#ddd;min-height:200px}
.odp-photo img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.odp-photo-label{position:absolute;top:8px;left:8px;z-index:2;background:var(--blue-d);color:#fff;border-radius:4px;padding:4px 9px;font-size:11px;font-weight:700;max-width:80%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.odp-arrow{position:absolute;top:50%;z-index:3;transform:translateY(-50%);width:34px;height:34px;display:grid;place-items:center;border:0;border-radius:50%;background:rgba(255,255,255,.94);color:var(--ink);box-shadow:0 2px 8px rgba(0,0,0,.25);cursor:pointer;font-size:22px;line-height:1;transition:.2s}
.odp-arrow:hover{background:var(--blue);color:#fff}
.odp-prev{left:8px}.odp-next{right:8px}
.odp-photo-count{position:absolute;right:8px;bottom:8px;z-index:2;padding:4px 10px;border-radius:14px;background:rgba(0,0,0,.65);color:#fff;font-size:11px;font-weight:700}

.odp-info{padding:14px 16px;min-width:0;display:flex;flex-direction:column;gap:8px}
.odp-badges{display:flex;gap:8px;flex-wrap:wrap}
.odp-b{font-size:11px;font-weight:700;padding:3px 8px;border-radius:3px;background:#e9e9e9;color:#555}
.odp-b.type{background:var(--tint);color:var(--blue-d)}
.odp-info h3{margin:0;font-size:20px;font-weight:900;line-height:1.25;overflow-wrap:anywhere}
.odp-stops{display:flex;flex-wrap:wrap;align-items:center;gap:6px 4px;font-size:13px;color:var(--text)}
.odp-stops i{font-style:normal;color:var(--blue);font-weight:900;margin:0 2px}
.odp-stops b{color:var(--ink)}
.odp-tags{display:flex;flex-wrap:wrap;gap:8px}
.odp-tag{font-size:12px;font-weight:700;border:1px solid #bbb;color:#555;border-radius:3px;padding:3px 8px}
.odp-description{margin:0;font-size:13px;line-height:1.6;color:var(--text)}

.odp-pricecol{border-left:1px solid var(--line);padding:14px 16px;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;text-align:right;gap:2px}
.odp-small{font-size:12px;color:var(--muted)}
.odp-range{font-size:13px;color:var(--muted);text-decoration:line-through}
.odp-now{font-size:27px;font-weight:900;line-height:1.15}

/* buttons */
.odp-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:0 20px;border:0;border-radius:6px;font:900 13px 'Lato',sans-serif;text-decoration:none;cursor:pointer;transition:.2s;white-space:nowrap}
.odp-book{margin-top:12px;background:var(--btn);color:#fff;text-transform:uppercase;letter-spacing:.3px;box-shadow:0 3px 10px rgba(234,88,12,.25)}
.odp-book:hover{filter:brightness(1.08);color:#fff}
.odp-book.odp-login{background:#fff;color:var(--blue);box-shadow:inset 0 0 0 1.5px var(--blue);text-transform:none}
.odp-book.odp-login:hover{background:var(--tint);filter:none;color:var(--blue)}

.odp-empty{display:none;background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,.12);padding:56px 24px;text-align:center}
.odp-empty.show{display:block}
.odp-empty h3{margin:0 0 8px;font-size:22px;font-weight:900}
.odp-empty p{margin:0;color:var(--muted)}

/* ---------- CTA + FOOTER ---------- */
.odp-cta{padding:38px 0;color:#fff;background:linear-gradient(90deg,rgba(0,0,0,.86),rgba(35,35,35,.68),rgba(234,88,12,.48)),url('{{ asset('images/odisha-cta.jpg') }}') center/cover,#171717}
.odp-cta-inner{display:flex;align-items:center;justify-content:space-between;gap:22px;flex-wrap:wrap}
.odp-cta h2{margin:0 0 6px;font-size:clamp(22px,3vw,28px);font-weight:900}
.odp-cta p{margin:0;font-size:14px;line-height:1.7;color:rgba(255,255,255,.9)}
.odp-cta .odp-btn{background:#fff;color:var(--blue-d);min-height:48px;padding:0 26px}
.odp-footer{padding:18px 12px;background:#fff;border-top:1px solid var(--line);color:var(--muted);text-align:center;font-size:12px;line-height:1.6}

/* ---------- MODAL ---------- */
.odp-modal{display:none;position:fixed;inset:0;z-index:99999;align-items:center;justify-content:center;padding:15px;background:rgba(0,0,0,.62)}
.odp-modal.open{display:flex}
.odp-modal-box{width:min(620px,100%);max-height:94vh;overflow-y:auto;border-radius:10px;background:#fff;box-shadow:0 20px 70px rgba(0,0,0,.3)}
.odp-modal-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 22px;border-bottom:1px solid var(--line);background:var(--tint);position:sticky;top:0;z-index:2}
.odp-modal-header h2{margin:0 0 4px;font-size:20px;font-weight:900;overflow-wrap:anywhere}
.odp-modal-header p{margin:0;color:var(--text);font-size:13px}
.odp-close{flex-shrink:0;width:36px;height:36px;border:0;border-radius:50%;background:#fff;cursor:pointer;font-size:24px;line-height:1;box-shadow:0 1px 4px rgba(0,0,0,.15)}
.odp-close:hover{background:var(--blue);color:#fff}
.odp-form{padding:20px 22px 24px}
.odp-selected{padding:12px 14px;margin-bottom:18px;border:1px solid #fed7aa;border-radius:8px;background:#fffaf5}
.odp-selected strong{display:block;font-size:15px}
.odp-selected span{display:block;margin-top:4px;color:var(--text);font-size:12px;line-height:1.7;overflow-wrap:anywhere}
.odp-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.odp-field{min-width:0}
.odp-field.full{grid-column:1/-1}
.odp-field label{display:block;margin-bottom:6px;font-size:12px;font-weight:900;color:var(--text)}
.odp-field input,.odp-field select{width:100%;min-height:46px;padding:10px 12px;border:1px solid #ccc;border-radius:6px;outline:0;background:#fff;font:400 14px 'Lato',sans-serif;color:var(--ink)}
.odp-field input:focus,.odp-field select:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(249,115,22,.15)}
.odp-error{display:none;margin-top:5px;color:var(--red);font-size:12px}
.odp-note{margin:16px 0;color:var(--muted);font-size:12px;line-height:1.7}
.odp-submit{width:100%;min-height:50px;font-size:14px;background:var(--btn);color:#fff;text-transform:uppercase;letter-spacing:.3px;box-shadow:0 3px 10px rgba(234,88,12,.25)}
.odp-submit:hover{filter:brightness(1.08)}

/* ---------- RESPONSIVE ---------- */
@media(max-width:1000px){
    .odp-layout{grid-template-columns:minmax(0,1fr)}
    .odp-side{position:static;display:none;margin-bottom:4px}
    .odp-side.open{display:block}
    .odp-toggle{display:inline-flex;align-items:center;gap:8px;margin-bottom:12px;padding:10px 18px;border:1.5px solid var(--blue);background:#fff;color:var(--blue);border-radius:6px;font:900 14px 'Lato',sans-serif;cursor:pointer}
    .odp-card{grid-template-columns:210px minmax(0,1fr) 180px}
    .odp-now{font-size:24px}
}
@media(max-width:760px){
    .odp-hero{padding:32px 0 78px}
    .odp-searchcard{grid-template-columns:minmax(0,1fr);padding:10px;margin-top:-46px}
    .odp-search input,.odp-sort{height:50px}
    .odp-card{grid-template-columns:minmax(0,1fr)}
    .odp-photo{margin:0;border-radius:0;min-height:0;height:220px}
    .odp-info{padding:14px}
    .odp-info h3{font-size:18px}
    .odp-pricecol{border-left:0;border-top:1px dashed var(--line);flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between;text-align:left;padding:12px 14px;gap:8px 12px}
    .odp-book{margin:0;flex:0 0 auto}
    .odp-login-note{padding:12px 14px;font-size:13px}
    .odp-cta-inner{flex-direction:column;align-items:flex-start}
    .odp-cta .odp-btn{width:100%}
}
@media(max-width:600px){
    .odp-modal{align-items:flex-end;padding:0}
    .odp-modal-box{max-height:94vh;border-radius:16px 16px 0 0}
    .odp-modal-header,.odp-form{padding-left:16px;padding-right:16px}
    .odp-form-grid{grid-template-columns:minmax(0,1fr);gap:12px}
    .odp-field.full{grid-column:auto}
    .odp-field input,.odp-field select{font-size:16px} /* stops iOS zoom on focus */
}
@media(max-width:380px){
    .odp-photo{height:190px}
    .odp-pricecol{flex-direction:column;align-items:stretch;text-align:left}
    .odp-book{width:100%}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition-duration:.01ms!important}}
</style>

<div class="odp">

    {{-- HERO --}}
    <section class="odp-hero">
        <div class="container">
            <h1>Explore Odisha, One Journey at a Time</h1>
            <p>
                Discover Odisha tour packages featuring beaches, ancient temples, wildlife, waterfalls
                and scenic hill stations. Choose a package and send your travel enquiry directly on WhatsApp.
            </p>
        </div>
    </section>

    <section class="odp-listing" id="odisha-packages">
        <div class="container">

            {{-- SEARCH CARD --}}
            <div class="odp-searchcard">
                <div class="odp-search">
                    <span class="odp-search-icon" aria-hidden="true">⌕</span>
                    <input type="search" id="odpSearch"
                           placeholder="Search by city, district or destination..."
                           aria-label="Search Odisha tour packages">
                </div>
                <select class="odp-sort" id="odpSort" aria-label="Sort packages">
                    <option value="pop">Sort: Popular</option>
                    <option value="low">Price: Low to High</option>
                    <option value="high">Price: High to Low</option>
                </select>
            </div>

            <div style="height:18px"></div>

            @guest
                <div class="odp-login-note">
                    <span><b>Login to unlock deals &amp; manage your bookings!</b> You can browse all packages, login is needed only to book.</span>
                    <span>
                        <a href="{{ route('login') }}">Login</a> or
                        <a href="{{ route('register') }}">Sign up</a>
                    </span>
                </div>
            @endguest

            <button type="button" class="odp-toggle" id="odpToggle">⚙ Filters</button>

            <div class="odp-layout">

                {{-- SIDEBAR FILTERS --}}
                <aside class="odp-side" id="odpSide">
                    <div class="odp-block">
                        <h3>Duration</h3>
                        <label class="odp-opt"><input type="radio" name="dur" value="" checked> Any duration</label>
                        <label class="odp-opt"><input type="radio" name="dur" value="3"> 3 days / 2 nights</label>
                        <label class="odp-opt"><input type="radio" name="dur" value="4"> 4 days / 3 nights</label>
                    </div>

                    <div class="odp-block">
                        <h3>Price per person</h3>
                        <label class="odp-opt"><input type="radio" name="bud" value="" checked> Any budget</label>
                        <label class="odp-opt"><input type="radio" name="bud" value="0-7499"> Up to ₹7,499</label>
                        <label class="odp-opt"><input type="radio" name="bud" value="7500-8499"> ₹7,500 – ₹8,499</label>
                        <label class="odp-opt"><input type="radio" name="bud" value="8500-99999"> ₹8,500 and above</label>
                    </div>

                    <div class="odp-block">
                        <h3>Trip type</h3>
                        <label class="odp-opt"><input type="radio" name="typ" value="" checked> All types</label>
                        <label class="odp-opt"><input type="radio" name="typ" value="temple|heritage|spiritual|culture|buddhist"> Temples &amp; heritage</label>
                        <label class="odp-opt"><input type="radio" name="typ" value="beach|coast|lake"> Beach &amp; coast</label>
                        <label class="odp-opt"><input type="radio" name="typ" value="wildlife|nature|eco"> Wildlife &amp; nature</label>
                        <label class="odp-opt"><input type="radio" name="typ" value="waterfall|hill|adventure"> Hills &amp; waterfalls</label>
                    </div>

                    <button type="button" class="odp-reset" id="odpReset">Clear all filters</button>
                </aside>

                {{-- RESULTS --}}
                <main>
                    <div class="odp-head">
                        <h2>Showing Odisha Tour Packages</h2>
                        <span><b id="odpCount">19 packages</b> found</span>
                    </div>

                    <div class="odp-grid" id="odpGrid"></div>

                    <div class="odp-empty" id="odpEmpty">
                        <h3>No matching package found</h3>
                        <p>Try searching for Puri, Cuttack, Daringbadi or clear your filters.</p>
                    </div>
                </main>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="odp-cta">
        <div class="container odp-cta-inner">
            <div>
                <h2>Plan Your Next Odisha Getaway</h2>
                <p>Share your travel dates and group size. Our team can help you with the next steps.</p>
            </div>
            <a class="odp-btn" href="#odisha-packages">Choose a package</a>
        </div>
    </section>

    <div class="odp-footer">
        Travel Tech Hub · Odisha Tour Enquiries · Final prices and availability are confirmed before booking.
    </div>
</div>

{{-- BOOKING FORM MODAL (only usable when logged in) --}}
<div class="odp-modal" id="odpModal" role="dialog" aria-modal="true"
     aria-labelledby="odpModalTitle" aria-hidden="true">
    <div class="odp-modal-box">
        <div class="odp-modal-header">
            <div>
                <h2 id="odpModalTitle">Book Your Trip</h2>
                <p>Fill in your details to prepare your WhatsApp enquiry.</p>
            </div>
            <button type="button" class="odp-close" id="odpClose" aria-label="Close">&times;</button>
        </div>

        <form class="odp-form" id="odpForm">
            <div class="odp-selected">
                <strong id="odpSelectedName"></strong>
                <span id="odpSelectedInfo"></span>
            </div>

            <input type="hidden" id="odpPackageId">

            <div class="odp-form-grid">
                <div class="odp-field">
                    <label for="odpName">Full Name *</label>
                    <input id="odpName" type="text" required minlength="2" maxlength="80"
                           autocomplete="name" placeholder="Enter your full name"
                           value="{{ auth()->check() ? e(auth()->user()->name ?? '') : '' }}">
                </div>

                <div class="odp-field">
                    <label for="odpPhone">Phone Number *</label>
                    <input id="odpPhone" type="tel" required maxlength="16"
                           autocomplete="tel" inputmode="tel" placeholder="Enter mobile number">
                    <div class="odp-error" id="odpPhoneError">Enter a valid Indian mobile number.</div>
                </div>

                <div class="odp-field">
                    <label for="odpFrom">Travel From *</label>
                    <input id="odpFrom" type="date" required>
                </div>

                <div class="odp-field">
                    <label for="odpTo">Travel To *</label>
                    <input id="odpTo" type="date" required>
                    <div class="odp-error" id="odpDateError">End date must be on or after start date.</div>
                </div>

                <div class="odp-field">
                    <label for="odpMembers">Total Members *</label>
                    <select id="odpMembers" required>
                        <option value="1">1 member</option>
                        <option value="2" selected>2 members</option>
                        <option value="3">3 members</option>
                        <option value="4">4 members</option>
                        <option value="5">5 members</option>
                        <option value="6">6 members</option>
                        <option value="7">7 members</option>
                        <option value="8">8 members</option>
                        <option value="9">9 members</option>
                        <option value="10">10 members</option>
                        <option value="11+">11+ members</option>
                    </select>
                </div>

                <div class="odp-field">
                    <label for="odpPickup">Pickup City *</label>
                    <select id="odpPickup" required>
                        <option value="">Select pickup city</option>
                        <option>Cuttack</option>
                        <option>Kendrapara</option>
                        <option>Bhubaneswar</option>
                        <option>Puri</option>
                        <option>Keonjhar</option>
                        <option>Balasore</option>
                        <option>Berhampur</option>
                        <option>Sambalpur</option>
                        <option>Other / Discuss with team</option>
                    </select>
                </div>

                <div class="odp-field full">
                    <label for="odpNotes">Additional Requirements (Optional)</label>
                    <input id="odpNotes" type="text" maxlength="250"
                           placeholder="Hotel preference or special requests">
                </div>
            </div>

            <p class="odp-note">
                Your WhatsApp app will open with your package and travel details filled in.
                Please review the message and press Send. This form does not confirm a booking automatically.
            </p>

            <button type="submit" class="odp-btn odp-submit">Send details to WhatsApp ↗</button>
        </form>
    </div>
</div>

<script>
(function () {
    'use strict';

    // Login state comes from Laravel
    const IS_LOGGED_IN = @json($isLoggedIn);
    const LOGIN_URL = @json(route('login'));

    // WhatsApp number in international format without +, spaces or dashes.
    const WHATSAPP = '917077689719';

    // Local images: save these files inside public/images/
    const IMAGE_BASE = @json(asset('images'));
    const POOL = [
        'bhubaneswar.jpg','cuttack.jpg','kendrapara.jpg','keonjhar.jpg',
        'mayurbhanj.jpg','balasore.jpg','bhadrak.jpg','jajpur.jpg','dhenkanal.jpg','angul.jpg',
        'sambalpur.jpg','bargarh.jpg','sundargarh.jpg','kandhamal.jpg','ganjam.jpg','gajapati.jpg',
        'koraput.jpg','rayagada.jpg','nabarangpur.jpg'
        
    ];
    const SECONDARY_POOL = [
        'bhubaneswar1.jpg','cuttack1.png','kendrapara1.jpg','keonjhar1.jpg',
        'mayurbhanj1.jpg','balasore1.jpg','bhadrak1.jpg','jajpur1.jpg','dhenkanal1.jpg','angul1.jpg',
        'sambalpur1.jpg','bargarh1.jpg','sundargarh1.jpg','kandhamal1.jpg','ganjam1.jpg','gajapati1.jpg',
        'koraput1.jpg','rayagada1.jpg','nabarangpur1.jpg'


    ];
    const localImage = filename => `${IMAGE_BASE}/${filename}`;
    const images = POOL.map((filename, i) => [
        localImage(filename),
        localImage(SECONDARY_POOL[i])
    ]);

    const packages = [
        {id:1,name:'Odisha Golden Triangle',price:7999,max:9499,duration:'4 days / 3 nights',route:'Bhubaneswar → Puri → Konark → Pipili',places:'Bhubaneswar Puri Konark Pipili',type:'Temples & Beach'},
        {id:2,name:'Cuttack Heritage Tour',price:7000,max:8500,duration:'3 days / 2 nights',route:'Cuttack → Bhubaneswar → Dhauli → Udayagiri–Khandagiri',places:'Cuttack Bhubaneswar Dhauli Udayagiri Khandagiri',type:'Heritage'},
        {id:3,name:'Kendrapara Wildlife Tour',price:8999,max:11999,duration:'3 days / 2 nights',route:'Kendrapara → Bhitarkanika → Dangmal → Gupti',places:'Kendrapara Bhitarkanika Dangmal Gupti',type:'Wildlife'},
        {id:4,name:'Keonjhar Waterfall Tour',price:7499,max:9499,duration:'3 days / 2 nights',route:'Keonjhar → Sanaghagara → Badaghagara → Gonasika',places:'Keonjhar Sanaghagara Badaghagara Gonasika',type:'Waterfalls'},
        {id:5,name:'Mayurbhanj Nature Escape',price:8999,max:11999,duration:'4 days / 3 nights',route:'Baripada → Similipal → Barehipani → Jashipur',places:'Mayurbhanj Baripada Similipal Barehipani Jashipur',type:'Nature & Wildlife'},
        {id:6,name:'Balasore Coastal Tour',price:7499,max:9499,duration:'3 days / 2 nights',route:'Balasore → Chandipur → Panchalingeswar → Talsari',places:'Balasore Chandipur Panchalingeswar Talsari',type:'Beach & Hills'},
        {id:7,name:'Bhadrak Coastal & Temple Tour',price:7000,max:8500,duration:'3 days / 2 nights',route:'Bhadrak → Akhandalamani → Chandbali → Dhamra',places:'Bhadrak Akhandalamani Chandbali Dhamra',type:'Temples & Coast'},
        {id:8,name:'Jajpur Buddhist Heritage',price:7499,max:9499,duration:'3 days / 2 nights',route:'Jajpur → Ratnagiri → Udayagiri → Lalitgiri',places:'Jajpur Ratnagiri Udayagiri Lalitgiri',type:'Buddhist Heritage'},
        {id:9,name:'Dhenkanal Spiritual Tour',price:7000,max:8500,duration:'3 days / 2 nights',route:'Dhenkanal → Kapilash → Joranda → Saptasajya',places:'Dhenkanal Kapilash Joranda Saptasajya',type:'Spiritual & Nature'},
        {id:10,name:'Angul Adventure Tour',price:8499,max:10499,duration:'3 days / 2 nights',route:'Angul → Satkosia → Tikarpada → Talcher',places:'Angul Satkosia Tikarpada Talcher',type:'Adventure'},
        {id:11,name:'Sambalpur Nature & Culture',price:7999,max:9999,duration:'3 days / 2 nights',route:'Sambalpur → Hirakud Dam → Samaleswari Temple → Huma',places:'Sambalpur Hirakud Samaleswari Huma',type:'Culture & Nature'},
        {id:12,name:'Bargarh Eco Tour',price:8499,max:10499,duration:'4 days / 3 nights',route:'Bargarh → Debrigarh → Hirakud → Nrusinghanath',places:'Bargarh Debrigarh Hirakud Nrusinghanath',type:'Eco Tourism'},
        {id:13,name:'Sundargarh Waterfall Tour',price:8499,max:10999,duration:'3 days / 2 nights',route:'Rourkela → Khandadhar → Vedvyas → Mandira Dam',places:'Sundargarh Rourkela Khandadhar Vedvyas Mandira',type:'Waterfalls'},
        {id:14,name:'Kandhamal Hill Escape',price:8499,max:10499,duration:'4 days / 3 nights',route:'Phulbani → Daringbadi → Belghar → Putudi Waterfall',places:'Kandhamal Phulbani Daringbadi Belghar Putudi',type:'Hills & Waterfalls'},
        {id:15,name:'Ganjam Beach & Lake Tour',price:7499,max:9499,duration:'3 days / 2 nights',route:'Berhampur → Gopalpur → Tampara Lake → Taptapani',places:'Ganjam Berhampur Gopalpur Tampara Taptapani',type:'Beach & Nature'},
        {id:16,name:'Gajapati Hills & Culture',price:8499,max:10499,duration:'4 days / 3 nights',route:'Paralakhemundi → Mahendragiri → Jiranga → Chandragiri',places:'Gajapati Paralakhemundi Mahendragiri Jiranga Chandragiri',type:'Hills & Culture'},
        {id:17,name:'Koraput Tribal & Hill Tour',price:9499,max:11999,duration:'4 days / 3 nights',route:'Koraput → Deomali → Duduma Waterfall → Gupteswar',places:'Koraput Deomali Duduma Gupteswar',type:'Hills & Adventure'},
        {id:18,name:'Rayagada Nature & Heritage',price:8499,max:10999,duration:'4 days / 3 nights',route:'Rayagada → Chatikona → Minajhola → Majhighariani Temple',places:'Rayagada Chatikona Minajhola Majhighariani',type:'Nature & Heritage'},
        {id:19,name:'Nabarangpur Regional Escape',price:8499,max:10999,duration:'3 days / 2 nights',route:'Nabarangpur → Papadahandi → Umerkote → local sightseeing',places:'Nabarangpur Papadahandi Umerkote',type:'Local Discovery'}
    ];

    const grid   = document.getElementById('odpGrid');
    const search = document.getElementById('odpSearch');
    const sortEl = document.getElementById('odpSort');
    const modal  = document.getElementById('odpModal');
    const form   = document.getElementById('odpForm');
    const side   = document.getElementById('odpSide');
    let previousFocus = null;

    function esc(value) {
        return String(value).replace(/[&<>"']/g, c => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
        }[c]));
    }

    const radio = name => (document.querySelector('input[name="' + name + '"]:checked') || {}).value || '';

    function cardHTML(p) {
        const photo = images[p.id - 1];

        const bookButton = IS_LOGGED_IN
            ? `<button type="button" class="odp-btn odp-book" data-book="${p.id}">Book this now</button>`
            : `<a href="${LOGIN_URL}" class="odp-btn odp-book odp-login">🔒 Login to book</a>`;

        const stops = p.route.split('→').map(s => s.trim()).filter(Boolean)
            .map(s => `<b>${esc(s)}</b>`).join('<i>→</i>');

        return `
        <article class="odp-card">
            <div class="odp-photo" data-index="0" data-package="${p.id}">
                <img src="${photo[0]}" alt="${esc(p.name)} Odisha tour photo" loading="lazy" decoding="async"
                     onerror="this.onerror=null;this.src='${IMAGE_BASE}/bhubaneswar.jpg';">
                <span class="odp-photo-label">${esc(p.type)}</span>
                <button type="button" class="odp-arrow odp-prev" data-dir="-1" aria-label="Previous photo">‹</button>
                <button type="button" class="odp-arrow odp-next" data-dir="1" aria-label="Next photo">›</button>
                <span class="odp-photo-count">1 / 2</span>
            </div>

            <div class="odp-info">
                <div class="odp-badges">
                    <span class="odp-b type">Odisha Tour ${String(p.id).padStart(2,'0')}</span>
                </div>
                <h3>${esc(p.name)}</h3>
                <div class="odp-stops">${stops}</div>
                <div class="odp-tags"><span class="odp-tag">◷ ${esc(p.duration)}</span></div>
                <p class="odp-description">
                    Explore ${esc(p.places.split(' ').slice(0,4).join(', '))}
                    and nearby attractions with this regional Odisha tour.
                </p>
            </div>

            <div class="odp-pricecol">
                <div>
                    <div class="odp-range">up to ₹${p.max.toLocaleString('en-IN')}</div>
                    <div class="odp-now">₹${p.price.toLocaleString('en-IN')}</div>
                    <div class="odp-small">Estimated price / person</div>
                </div>
                ${bookButton}
            </div>
        </article>`;
    }

    function render() {
        const q   = search.value.trim().toLowerCase();
        const dur = radio('dur');
        const bud = radio('bud');
        const typ = radio('typ');
        const srt = sortEl.value;

        let list = packages.filter(p => {
            const hay = (p.name + ' ' + p.route + ' ' + p.places + ' ' + p.type).toLowerCase();
            if (q && !hay.includes(q)) return false;
            if (dur && parseInt(p.duration, 10) !== Number(dur)) return false;
            if (bud) {
                const [lo, hi] = bud.split('-').map(Number);
                if (p.price < lo || p.price > hi) return false;
            }
            if (typ && !new RegExp(typ, 'i').test(p.type + ' ' + p.name)) return false;
            return true;
        });

        if (srt === 'low')  list = list.slice().sort((a, b) => a.price - b.price);
        if (srt === 'high') list = list.slice().sort((a, b) => b.price - a.price);

        grid.innerHTML = list.map(cardHTML).join('');
        document.getElementById('odpCount').textContent =
            `${list.length} package${list.length === 1 ? '' : 's'}`;

        document.getElementById('odpEmpty').classList.toggle('show', list.length === 0);
        grid.style.display = list.length ? 'flex' : 'none';
    }

    function openModal(id) {
        if (!IS_LOGGED_IN) { window.location.href = LOGIN_URL; return; }

        const p = packages.find(item => item.id === Number(id));
        if (!p) return;

        previousFocus = document.activeElement;

        document.getElementById('odpPackageId').value = p.id;
        document.getElementById('odpSelectedName').textContent = p.name;
        document.getElementById('odpSelectedInfo').textContent =
            `${p.route} | ${p.duration} | Estimated ₹${p.price.toLocaleString('en-IN')}–₹${p.max.toLocaleString('en-IN')} per person`;
        document.getElementById('odpModalTitle').textContent = 'Book ' + p.name;

        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        document.getElementById('odpName').focus();
    }

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (previousFocus) previousFocus.focus();
    }

    grid.addEventListener('click', function (e) {
        const arrow = e.target.closest('.odp-arrow');

        if (arrow) {
            const photoBox = arrow.closest('.odp-photo');
            const id = Number(photoBox.dataset.package);
            const list = images[id - 1];
            const nextIndex = (Number(photoBox.dataset.index) + Number(arrow.dataset.dir) + 2) % 2;

            photoBox.dataset.index = nextIndex;

            const img = photoBox.querySelector('img');
            img.onerror = function () { this.onerror = null; this.src = IMAGE_BASE + '/bhubaneswar.jpg'; };
            img.src = list[nextIndex];
            img.alt = packages[id - 1].name + ' - photo ' + (nextIndex + 1);
            photoBox.querySelector('.odp-photo-count').textContent = `${nextIndex + 1} / 2`;
            return;
        }

        const book = e.target.closest('[data-book]');
        if (book) openModal(book.dataset.book);
    });

    /* filters */
    search.addEventListener('input', render);
    sortEl.addEventListener('change', render);
    document.querySelectorAll('#odpSide input[type=radio]').forEach(el => el.addEventListener('change', render));
    document.getElementById('odpReset').addEventListener('click', function () {
        ['dur', 'bud', 'typ'].forEach(n => {
            const first = document.querySelector('input[name="' + n + '"]');
            if (first) first.checked = true;
        });
        search.value = '';
        sortEl.value = 'pop';
        render();
    });
    document.getElementById('odpToggle').addEventListener('click', () => side.classList.toggle('open'));

    /* modal */
    document.getElementById('odpClose').addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) closeModal(); });

    document.getElementById('odpFrom').addEventListener('change', function () {
        const to = document.getElementById('odpTo');
        to.min = this.value;
        if (to.value && to.value < this.value) to.value = '';
        document.getElementById('odpDateError').style.display = 'none';
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!IS_LOGGED_IN) { window.location.href = LOGIN_URL; return; }

        const p = packages.find(item => item.id === Number(document.getElementById('odpPackageId').value));

        const name    = document.getElementById('odpName').value.trim();
        const phone   = document.getElementById('odpPhone').value.trim();
        const from    = document.getElementById('odpFrom').value;
        const to      = document.getElementById('odpTo').value;
        const members = document.getElementById('odpMembers').value;
        const pickup  = document.getElementById('odpPickup').value;
        const notes   = document.getElementById('odpNotes').value.trim();

        const normalisedPhone = phone.replace(/[\s()-]/g, '');
        const phoneError = document.getElementById('odpPhoneError');
        const dateError  = document.getElementById('odpDateError');

        phoneError.style.display = 'none';
        dateError.style.display = 'none';

        if (!/^(?:\+91|91)?[6-9]\d{9}$/.test(normalisedPhone)) {
            phoneError.style.display = 'block';
            document.getElementById('odpPhone').focus();
            return;
        }

        if (!from || !to || to < from) {
            dateError.style.display = 'block';
            document.getElementById('odpTo').focus();
            return;
        }

        if (!p || !name || !pickup) return;

        const fmtDate = value => {
            const [y, m, d] = value.split('-');
            return `${d}-${m}-${y}`;
        };

        const message = [
            '🌿 *NEW ODISHA TOUR BOOKING ENQUIRY*',
            '',
            '*Selected Package:* ' + p.name,
            '*Route:* ' + p.route,
            '*Duration:* ' + p.duration,
            '*Estimated Price Per Person:* ₹' + p.price.toLocaleString('en-IN') + '–₹' + p.max.toLocaleString('en-IN'),
            '',
            '*Customer Name:* ' + name,
            '*Customer Phone:* ' + phone,
            '*Travel From:* ' + fmtDate(from),
            '*Travel To:* ' + fmtDate(to),
            '*Total Members:* ' + members,
            '*Pickup City:* ' + pickup,
            '*Additional Requirements:* ' + (notes || 'None'),
            '',
            'Please confirm availability, final price and package inclusions.',
            'Source: Travel Tech Hub website'
        ].join('\n');

        const whatsappURL = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(message);

        const opened = window.open(whatsappURL, '_blank');
        if (opened) { opened.opener = null; } else { window.location.href = whatsappURL; }
    });

    render();
})();
</script>

@endsection