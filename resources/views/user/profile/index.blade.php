@extends('layouts.app')

@section('title', 'My Profile | Beyond Drive+')
@section('body_class', 'solid')

@push('styles')
<style>
.pf{
    --navy:#0d2b45;
    --orange:#f47b20;
    --orange-d:#c85a0a;
    --ink:#1b2733;
    --muted:#66727f;
    --line:#e3e9ef;
    --bg:#f4f6f9;
    --card:#fff;
    --green:#16834e;
    --red:#c62828;
    --amber:#a86200;
    --gold:#ffc83d;
    background:var(--bg);
    min-height:80vh;
    padding:28px 20px 80px;
    color:var(--ink);
    overflow-x:clip
}
.pf *{box-sizing:border-box}
.pf a{text-decoration:none}
.pf :focus-visible{outline:3px solid var(--orange);outline-offset:2px}
.pf-wrap{max-width:1180px;margin:0 auto}

/* Identity band */
.pf-band{
    display:flex;
    align-items:center;
    gap:20px;
    padding:22px 26px;
    margin-bottom:24px;
    border-radius:18px;
    background:var(--navy);
    color:#fff
}
.pf-id{flex:1;min-width:0}
.pf-id h1{
    margin:0 0 6px;
    font-size:clamp(22px,3vw,28px);
    font-weight:800;
    line-height:1.2;
    color:#fff;
    overflow-wrap:anywhere
}
.pf-meta{
    display:flex;
    flex-wrap:wrap;
    gap:4px 18px;
    margin:0;
    padding:0;
    list-style:none;
    color:#cbd8e4;
    font-size:13px
}
.pf-meta li{overflow-wrap:anywhere}
.pf-meta li.coin{color:var(--gold);font-weight:800}
.pf-actions{display:flex;gap:10px;flex-shrink:0}
.pf-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:44px;
    padding:0 18px;
    border-radius:10px;
    font:800 13px/1 inherit;
    font-family:inherit;
    transition:background .2s,border-color .2s
}
.pf-btn.solid{background:var(--orange);color:#fff}
.pf-btn.solid:hover{background:var(--orange-d)}
.pf-btn.ghost{border:1.5px solid rgba(255,255,255,.4);color:#fff}
.pf-btn.ghost:hover{border-color:#fff}

/* Layout */
.pf-layout{
    display:grid;
    grid-template-columns:320px minmax(0,1fr);
    gap:24px;
    align-items:start
}
.pf-side{
    position:sticky;
    top:20px;
    display:flex;
    flex-direction:column;
    gap:16px
}
.pf-main{
    display:flex;
    flex-direction:column;
    gap:28px;
    min-width:0
}
.pf-panel{
    padding:22px;
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--card)
}
.pf-panel h2{
    margin:0 0 14px;
    font-size:17px;
    font-weight:800;
    color:var(--navy)
}

/* ===== COINS ===== */
.pf-coin{
    background:linear-gradient(135deg,#0d2b45 0%,#17406a 100%);
    border:0;
    color:#fff;
    box-shadow:0 12px 30px rgba(13,43,69,.25)
}
.pf-coin h2{color:#fff;margin-bottom:12px}
.pf-coin-top{display:flex;align-items:center;gap:14px}
.pf-coin-ico{
    flex-shrink:0;
    width:58px;
    height:58px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    background:radial-gradient(circle at 30% 28%,#ffe08a,#f4a400);
    box-shadow:0 6px 16px rgba(0,0,0,.3),inset 0 -3px 6px rgba(0,0,0,.15)
}
.pf-coin-num{font-size:36px;font-weight:800;line-height:1;color:#fff}
.pf-coin-num small{font-size:13px;color:#cbd8e4;font-weight:700;margin-left:4px}
.pf-coin-lbl{margin:4px 0 0;font-size:12px;color:#cbd8e4}
.pf-coin .pf-meter{background:rgba(255,255,255,.2);margin:16px 0 8px}
.pf-coin .pf-meter i{background:linear-gradient(90deg,#ffd76a,#f4a400)}
.pf-coin-foot{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    color:#cbd8e4
}
.pf-earn{
    list-style:none;
    margin:16px 0 0;
    padding:0;
    display:flex;
    flex-direction:column;
    gap:8px
}
.pf-earn li{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:10px 12px;
    border-radius:10px;
    background:rgba(255,255,255,.09);
    font-size:12.5px
}
.pf-earn li span{min-width:0}
.pf-earn li b{color:var(--gold);white-space:nowrap}
.pf-earn li.done b{color:#7be0a8}
.pf-reward{
    margin-top:14px;
    padding:13px 14px;
    border-radius:12px;
    font-size:12.5px;
    line-height:1.6
}
.pf-reward strong{display:block;font-size:14px;margin-bottom:2px}
.pf-reward.lock{background:rgba(255,255,255,.1);color:#e3ebf3}
.pf-reward.green{background:var(--green);color:#fff}

/* Profile completeness */
.pf-meter{
    height:8px;
    border-radius:8px;
    background:var(--line);
    overflow:hidden;
    margin:10px 0 8px
}
.pf-meter i{
    display:block;
    height:100%;
    background:var(--orange);
    border-radius:8px
}
.pf-prog{
    display:flex;
    justify-content:space-between;
    align-items:baseline;
    font-size:13px;
    font-weight:700
}
.pf-prog b{font-size:20px;color:var(--navy)}
.pf-hint{
    margin:0;
    color:var(--muted);
    font-size:12px;
    line-height:1.5
}
.pf-hint a{color:var(--orange-d);font-weight:700}

/* Personal details */
.pf-dl{margin:0;display:flex;flex-direction:column}
.pf-dl div{
    display:flex;
    justify-content:space-between;
    gap:14px;
    padding:10px 0;
    border-bottom:1px solid var(--line);
    font-size:13px
}
.pf-dl div:last-child{border-bottom:0;padding-bottom:0}
.pf-dl dt{color:var(--muted);flex-shrink:0}
.pf-dl dd{
    margin:0;
    font-weight:700;
    text-align:right;
    overflow-wrap:anywhere;
    min-width:0
}
.pf-sub{
    margin:18px 0 8px;
    font-size:13px;
    font-weight:800;
    color:var(--navy)
}
.pf-chips{display:flex;flex-wrap:wrap;gap:6px}
.pf-chips span{
    padding:5px 11px;
    border-radius:20px;
    background:#fff1e6;
    color:var(--orange-d);
    font-size:12px;
    font-weight:700
}
.pf-about{
    margin:0;
    color:#4a5866;
    font-size:13px;
    line-height:1.7;
    white-space:pre-line;
    overflow-wrap:anywhere
}

/* Statistics */
.pf-stats{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--card);
    overflow:hidden
}
.pf-stat{
    padding:18px 20px;
    border-right:1px solid var(--line);
    min-width:0
}
.pf-stat:last-child{border-right:0}
.pf-stat span{
    display:block;
    color:var(--muted);
    font-size:12px;
    margin-bottom:4px
}
.pf-stat strong{
    display:block;
    color:var(--navy);
    font-size:clamp(20px,2.2vw,26px);
    font-weight:800;
    line-height:1.2;
    overflow-wrap:anywhere
}

/* Bookings heading and filters */
.pf-head{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:14px;
    flex-wrap:wrap;
    margin-bottom:14px
}
.pf-head h2{
    margin:0;
    font-size:22px;
    font-weight:800;
    color:var(--navy)
}
.pf-head p{margin:3px 0 0;color:var(--muted);font-size:13px}
.pf-tabs{
    display:flex;
    gap:6px;
    overflow-x:auto;
    max-width:100%;
    padding-bottom:2px
}
.pf-tab{
    flex-shrink:0;
    border:1.5px solid var(--line);
    background:#fff;
    color:#4a5866;
    padding:7px 14px;
    border-radius:30px;
    font:700 13px/1 inherit;
    font-family:inherit;
    cursor:pointer;
    transition:background .2s,color .2s,border-color .2s
}
.pf-tab:hover{border-color:var(--orange);color:var(--orange-d)}
.pf-tab.on{
    background:var(--navy);
    border-color:var(--navy);
    color:#fff
}

/* ===== TICKET ===== */
.pf-list{display:flex;flex-direction:column;gap:18px}
.pf-ticket{
    border:1px solid var(--line);
    border-radius:14px;
    background:var(--card);
    overflow:hidden
}
.pf-ticket[data-kind="cancelled"]{opacity:.78}

/* package header (top of ticket) */
.pf-pk{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 18px;
    background:linear-gradient(90deg,#fff7ef,#fff);
    border-bottom:1px solid var(--line)
}
.pf-pk img{
    width:96px;
    height:72px;
    object-fit:cover;
    border-radius:10px;
    flex-shrink:0;
    background:#e9e4dc
}
.pf-pk-txt{flex:1;min-width:0}
.pf-pk-tags{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:5px}
.pf-pk-tags span{
    padding:3px 9px;
    border-radius:20px;
    background:#fff1e6;
    color:var(--orange-d);
    font-size:11px;
    font-weight:800
}
.pf-pk-tags span.t{background:transparent;padding:3px 0;text-transform:uppercase;letter-spacing:.5px}
.pf-pk h3{
    margin:0;
    font-size:19px;
    font-weight:800;
    line-height:1.3;
    color:var(--navy);
    overflow-wrap:anywhere
}
.pf-pk-route{margin:3px 0 0;font-size:12.5px;color:var(--muted);font-weight:600;overflow-wrap:anywhere}
.pf-pk-meta{display:flex;flex-wrap:wrap;gap:6px 14px;margin-top:6px;font-size:12px;color:#4a5866;font-weight:700}
.pf-pk-price{flex-shrink:0;text-align:right}
.pf-pk-price s{display:block;color:#999;font-size:12px}
.pf-pk-price b{display:block;color:var(--orange-d);font-size:20px;font-weight:800;line-height:1.2}
.pf-pk-price small{display:block;color:var(--muted);font-size:11px}

/* green reward tag */
.pf-greentag{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 18px;
    background:var(--green);
    color:#fff;
    font-size:13.5px;
    font-weight:800;
    line-height:1.4
}

.pf-tgrid{
    display:grid;
    grid-template-columns:96px minmax(0,1fr) 190px
}
.pf-date{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    padding:16px 8px;
    background:var(--navy);
    color:#fff;
    text-align:center
}
.pf-ticket[data-kind="past"] .pf-date{background:#5b6b7a}
.pf-ticket[data-kind="cancelled"] .pf-date{background:#8a8f95}
.pf-date b{font-size:34px;font-weight:800;line-height:1}
.pf-date span{margin-top:4px;font-size:13px;font-weight:700}
.pf-date small{margin-top:2px;font-size:11px;color:#c3d0dc}
.pf-date em{
    font-style:normal;
    font-size:12px;
    font-weight:700;
    line-height:1.3
}
.pf-info{
    padding:18px 20px;
    min-width:0;
    display:flex;
    flex-direction:column;
    gap:12px
}
.pf-title{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    flex-wrap:wrap
}
.pf-title h4{
    margin:0;
    font-size:15px;
    font-weight:800;
    color:var(--navy)
}
.pf-chipset{display:flex;gap:6px;flex-wrap:wrap}
.pf-status{
    flex-shrink:0;
    padding:4px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:800;
    text-transform:capitalize
}
.pf-status.pending{background:#fff4df;color:var(--amber)}
.pf-status.confirmed,
.pf-status.paid,
.pf-status.approved{background:#e6f6ec;color:var(--green)}
.pf-status.cancelled,
.pf-status.failed{background:#ffeaea;color:var(--red)}
.pf-sub2{
    display:flex;
    flex-wrap:wrap;
    gap:6px 14px;
    align-items:center;
    color:var(--muted);
    font-size:12px
}
.pf-facts{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:12px;
    margin:0
}
.pf-facts div{min-width:0}
.pf-facts dt{color:var(--muted);font-size:11px;margin-bottom:2px}
.pf-facts dd{
    margin:0;
    font-size:13px;
    font-weight:700;
    overflow-wrap:anywhere
}
.pf-stub{
    position:relative;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:10px;
    padding:18px;
    border-left:2px dashed var(--line);
    text-align:center;
    background:#fffaf5
}
.pf-stub::before,.pf-stub::after{
    content:"";
    position:absolute;
    left:-11px;
    width:20px;
    height:20px;
    border-radius:50%;
    background:var(--bg);
    border:1px solid var(--line)
}
.pf-stub::before{top:-11px}
.pf-stub::after{bottom:-11px}
.pf-stub small{display:block;color:var(--muted);font-size:11px}
.pf-stub b{font-size:22px;font-weight:800;color:var(--orange-d);overflow-wrap:anywhere}
.pf-earned{
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    font-size:11.5px;
    font-weight:800;
    background:#e6f6ec;
    color:var(--green)
}
.pf-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:38px;
    padding:0 14px;
    border-radius:9px;
    background:var(--navy);
    color:#fff;
    font-size:12px;
    font-weight:800;
    transition:background .2s
}
.pf-link:hover{background:var(--orange-d)}

/* Empty state */
.pf-empty{
    padding:44px 24px;
    border:1.5px dashed #cfd8e1;
    border-radius:14px;
    background:#fff;
    text-align:center
}
.pf-empty h3{
    margin:0 0 8px;
    font-size:21px;
    font-weight:800;
    color:var(--navy)
}
.pf-empty p{
    max-width:380px;
    margin:0 auto 20px;
    color:var(--muted);
    font-size:13px;
    line-height:1.7
}
.pf-none{
    display:none;
    padding:28px;
    text-align:center;
    color:var(--muted);
    font-weight:700;
    background:#fff;
    border-radius:14px;
    border:1.5px dashed #cfd8e1
}

/* Support */
.pf-support{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    padding:20px 24px;
    border-radius:14px;
    background:#fff;
    border:1px solid var(--line);
    border-left:5px solid var(--orange)
}
.pf-support h3{
    margin:0 0 3px;
    font-size:17px;
    font-weight:800;
    color:var(--navy)
}
.pf-support p{margin:0;color:var(--muted);font-size:13px}

/* Responsive */
@media(max-width:1000px){
    .pf-layout{grid-template-columns:1fr}
    .pf-side{position:static}
}
@media(max-width:760px){
    .pf-tgrid{grid-template-columns:76px minmax(0,1fr)}
    .pf-stub{
        grid-column:1 / -1;
        flex-direction:row;
        flex-wrap:wrap;
        justify-content:space-between;
        border-left:0;
        border-top:2px dashed var(--line);
        text-align:left
    }
    .pf-stub::before,.pf-stub::after{top:-11px;bottom:auto}
    .pf-stub::before{left:-11px}
    .pf-stub::after{left:auto;right:-11px}
    .pf-facts{grid-template-columns:repeat(2,minmax(0,1fr))}
    .pf-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
    .pf-stat:nth-child(2){border-right:0}
    .pf-stat:nth-child(-n+2){border-bottom:1px solid var(--line)}
    .pf-pk{flex-wrap:wrap}
    .pf-pk-price{text-align:left}
}
@media(max-width:600px){
    .pf{padding:18px 12px 55px}
    .pf-band{flex-wrap:wrap;padding:18px 16px;gap:14px}
    .pf-id{flex:1 1 100%}
    .pf-actions{width:100%}
    .pf-btn{flex:1}
    .pf-support{flex-direction:column;align-items:stretch}
    .pf-support .pf-btn{width:100%}
    .pf-coin-num{font-size:32px}
}
@media(max-width:480px){
    .pf-pk{flex-direction:column;align-items:flex-start}
    .pf-pk img{width:100%;height:160px}
    .pf-pk-price{width:100%}
}
@media(prefers-reduced-motion:reduce){
    .pf-btn,.pf-tab,.pf-link{transition:none}
}
</style>
@endpush

@section('content')

@php
    $today = \Illuminate\Support\Carbon::today();

    $genders = [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other'
    ];

    $location = collect([$user->city, $user->state])
        ->filter()
        ->implode(', ');

    // Profile completeness (profile image excluded)
    $checks = [
        'phone' => $user->phone,
        'date of birth' => $user->date_of_birth,
        'gender' => $user->gender,
        'city' => $user->city,
        'state' => $user->state,
        'travel interests' => $user->travel_interests,
        'about me' => $user->about_me,
    ];

    $missing = collect($checks)
        ->filter(fn ($v) => empty($v))
        ->keys();

    $complete = (int) round(
        (count($checks) - $missing->count()) / count($checks) * 100
    );

    // ===== PACKAGE BOOKINGS (loaded here, so the controller needs no change) =====
    $packageBookings = $packageBookings
        ?? \App\Models\PackageBooking::with('package')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);

                if (!empty($user->phone)) {
                    $q->orWhere('contact', $user->phone);
                }
            })
            ->latest()
            ->get();

    $rows = $packageBookings->map(function ($b) use ($today) {
        $d = $b->booking_date
            ? \Illuminate\Support\Carbon::parse($b->booking_date)
            : null;

        $status = $b->status ?: 'pending';

        return (object) [
            'b' => $b,
            'date' => $d,
            'status' => $status,
            'kind' => in_array($status, ['cancelled', 'failed'])
                ? 'cancelled'
                : (($d && $d->lt($today)) ? 'past' : 'upcoming')
        ];
    });

    $count = fn ($k) => $rows->where('kind', $k)->count();

    $totalBookings = $rows->count();
    $approvedCnt   = $rows->filter(fn ($r) => $r->b->approved_at)->count();
    $totalPersons  = (int) $rows->where('kind', '!=', 'cancelled')->sum(fn ($r) => (int) $r->b->persons);
    $upcomingCnt   = $count('upcoming');

    // ===== COINS =====
    // Login: +10 (this page needs a logged-in user)
    // Admin tick on a package booking: +90  => 100 coins total
    $loginPts = 10;
    $bookPts  = 90;
    $target   = 100;

    $coinRow    = $rows->first(fn ($r) => $r->b->approved_at && (int) $r->b->coins_awarded > 0);
    $earnedBook = (int) $rows->filter(fn ($r) => $r->b->approved_at)->sum(fn ($r) => (int) $r->b->coins_awarded);
    $hasBook    = $earnedBook > 0;
    $waiting    = $rows->first(fn ($r) => $r->kind !== 'cancelled' && !$r->b->approved_at);

    $coins      = min($target, $loginPts + $earnedBook);
    $coinPct    = min(100, (int) round($coins / $target * 100));
    $toGo       = max(0, $target - $coins);

    // green tag: only when the admin has ticked it
    $showReward = $coinRow && $coinRow->b->reward_visible && $coins >= $target;
@endphp

<div class="pf">
    <div class="pf-wrap">

        {{-- 1. Identity band --}}
        <header class="pf-band">
            <div class="pf-id">
                <h1>{{ $user->name ?: 'Traveller' }}</h1>

                <ul class="pf-meta">
                    <li>✉ {{ $user->email }}</li>

                    @if(!empty($user->phone))
                        <li>📞 {{ $user->phone }}</li>
                    @endif

                    @if($location)
                        <li>📍 {{ $location }}</li>
                    @endif

                    <li class="coin">🪙 {{ $coins }} coins</li>
                </ul>
            </div>

            <div class="pf-actions">
                <a class="pf-btn ghost" href="{{ route('profile.edit') }}">
                    Edit profile
                </a>

                <a class="pf-btn solid" href="{{ route('packages') }}">
                    Browse packages
                </a>
            </div>
        </header>

        <div class="pf-layout">

            {{-- 2. Sidebar --}}
            <aside class="pf-side">

                {{-- COINS --}}
                <section class="pf-panel pf-coin" aria-label="My coins">
                    <h2>My Coins</h2>

                    <div class="pf-coin-top">
                        <div class="pf-coin-ico" aria-hidden="true">🪙</div>
                        <div>
                            <div class="pf-coin-num">{{ $coins }}<small>/ {{ $target }}</small></div>
                            <p class="pf-coin-lbl">Beyond Drive+ reward coins</p>
                        </div>
                    </div>

                    <div class="pf-meter" role="progressbar"
                         aria-valuenow="{{ $coins }}" aria-valuemin="0" aria-valuemax="{{ $target }}">
                        <i style="width:{{ $coinPct }}%"></i>
                    </div>

                    <div class="pf-coin-foot">
                        <span>{{ $coinPct }}% to reward</span>
                        <span>{{ $toGo > 0 ? $toGo . ' coins to go' : 'Target reached' }}</span>
                    </div>

                    <ul class="pf-earn">
                        <li class="done">
                            <span>✔ Login bonus</span>
                            <b>+{{ $loginPts }}</b>
                        </li>
                        <li class="{{ $hasBook ? 'done' : '' }}">
                            <span>
                                @if($hasBook)
                                    ✔ Package booking approved
                                @elseif($waiting)
                                    ⏳ Waiting for approval
                                @else
                                    ○ Book a package
                                @endif
                            </span>
                            <b>+{{ $bookPts }}</b>
                        </li>
                    </ul>

                    @if($showReward)
                        <div class="pf-reward green">
                            <strong>🎉 Reward unlocked!</strong>
                            Now we serve something from Beyond Drive+, because you earned {{ $target }} coins.
                        </div>
                    @else
                        <div class="pf-reward lock">
                            <strong>🎁 Reach {{ $target }} coins</strong>
                            Book a package. Coins are added after our team approves your booking.
                        </div>
                    @endif
                </section>

                <section class="pf-panel" aria-label="Profile completeness">
                    <div class="pf-prog">
                        <span>Profile complete</span>
                        <b>{{ $complete }}%</b>
                    </div>

                    <div
                        class="pf-meter"
                        role="progressbar"
                        aria-valuenow="{{ $complete }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        <i style="width:{{ $complete }}%"></i>
                    </div>

                    @if($missing->isNotEmpty())
                        <p class="pf-hint">
                            Add your {{ $missing->take(3)->implode(', ') }}@if($missing->count() > 3) and more @endif to finish.
                            <a href="{{ route('profile.edit') }}">Update profile</a>
                        </p>
                    @else
                        <p class="pf-hint">Your profile is complete.</p>
                    @endif
                </section>

                <section class="pf-panel">
                    <h2>Personal details</h2>

                    <dl class="pf-dl">
                        <div>
                            <dt>Full name</dt>
                            <dd>{{ $user->name ?: '—' }}</dd>
                        </div>

                        <div>
                            <dt>Date of birth</dt>
                            <dd>
                                {{ $user->date_of_birth ? $user->date_of_birth->format('d M Y') : '—' }}
                            </dd>
                        </div>

                        <div>
                            <dt>Age</dt>
                            <dd>
                                {{ $user->date_of_birth ? $user->date_of_birth->age . ' years' : '—' }}
                            </dd>
                        </div>

                        <div>
                            <dt>Gender</dt>
                            <dd>
                                {{ $user->gender ? ($genders[$user->gender] ?? ucfirst($user->gender)) : '—' }}
                            </dd>
                        </div>

                        <div>
                            <dt>City</dt>
                            <dd>{{ $user->city ?: '—' }}</dd>
                        </div>

                        <div>
                            <dt>State</dt>
                            <dd>{{ $user->state ?: '—' }}</dd>
                        </div>

                        <div>
                            <dt>Member since</dt>
                            <dd>
                                {{ $user->created_at ? $user->created_at->format('d M Y') : '—' }}
                            </dd>
                        </div>
                    </dl>

                    @if(!empty($user->travel_interests))
                        <h3 class="pf-sub">Travel interests</h3>

                        <div class="pf-chips">
                            @foreach($user->travel_interests as $interest)
                                <span>{{ $interest }}</span>
                            @endforeach
                        </div>
                    @endif

                    @if(!empty($user->about_me))
                        <h3 class="pf-sub">About me</h3>
                        <p class="pf-about">{{ $user->about_me }}</p>
                    @endif
                </section>

            </aside>

            {{-- 3. Main content --}}
            <div class="pf-main">

                {{-- Statistics --}}
                <section class="pf-stats" aria-label="Package summary">
                    <div class="pf-stat">
                        <span>Packages booked</span>
                        <strong>{{ $totalBookings }}</strong>
                    </div>

                    <div class="pf-stat">
                        <span>Approved</span>
                        <strong>{{ $approvedCnt }}</strong>
                    </div>

                    <div class="pf-stat">
                        <span>Travellers</span>
                        <strong>{{ $totalPersons }}</strong>
                    </div>

                    <div class="pf-stat">
                        <span>Upcoming trips</span>
                        <strong>{{ $upcomingCnt }}</strong>
                    </div>
                </section>

                {{-- My package bookings --}}
                <section>
                    <div class="pf-head">
                        <div>
                            <h2>My package bookings</h2>
                            <p>Tour packages you have booked with Beyond Drive+</p>
                        </div>

                        @if($totalBookings > 0)
                            <div class="pf-tabs" role="tablist">
                                <button type="button" class="pf-tab on" data-f="all">
                                    All ({{ $totalBookings }})
                                </button>

                                <button type="button" class="pf-tab" data-f="upcoming">
                                    Upcoming ({{ $count('upcoming') }})
                                </button>

                                <button type="button" class="pf-tab" data-f="past">
                                    Past ({{ $count('past') }})
                                </button>

                                <button type="button" class="pf-tab" data-f="cancelled">
                                    Cancelled ({{ $count('cancelled') }})
                                </button>
                            </div>
                        @endif
                    </div>

                    @if($rows->isEmpty())
                        <div class="pf-empty">
                            <h3>No package bookings yet</h3>
                            <p>
                                Browse our tour packages and book your first trip.
                                Your booking will show up here.
                            </p>

                            <a class="pf-btn solid" href="{{ route('packages') }}">
                                Browse packages
                            </a>
                        </div>
                    @else
                        <div class="pf-list" id="pfList">

                            @foreach($rows as $r)
                                @php
                                    $b      = $r->b;
                                    $date   = $r->date;
                                    $pkg    = $b->package;
                                    $title  = $pkg->title ?? 'Package booking';
                                    $cover  = $pkg->cover ?? null;
                                    $loc    = collect([$pkg->location ?? null, $pkg->district ?? null])->filter()->unique()->implode(', ');
                                    $amount = (float) $b->amount;
                                    $isCoin = $coinRow && $coinRow->b->id === $b->id;
                                    $tag    = $isCoin && $showReward;
                                @endphp

                                <article class="pf-ticket" data-kind="{{ $r->kind }}">

                                    {{-- PACKAGE (top of the ticket) --}}
                                    <div class="pf-pk">
                                        @if($cover)
                                            <img src="{{ $cover }}" alt="{{ $title }}" loading="lazy"
                                                 onerror="this.style.display='none'">
                                        @endif

                                        <div class="pf-pk-txt">
                                            <div class="pf-pk-tags">
                                                @if(!empty($pkg->tag_label))<span class="t">{{ $pkg->tag_label }}</span>@endif
                                                @if(!empty($pkg->package_type))<span>{{ $pkg->package_type }}</span>@endif
                                            </div>

                                            <h3>{{ $title }}</h3>

                                            @if(!empty($pkg->route_text))
                                                <p class="pf-pk-route">{{ $pkg->route_text }}</p>
                                            @endif

                                            <div class="pf-pk-meta">
                                                @if(!empty($pkg->duration))<span>◷ {{ $pkg->duration }}</span>@endif
                                                @if($loc)<span>📍 {{ $loc }}</span>@endif
                                                @if(!empty($pkg->area))<span>{{ $pkg->area }}</span>@endif
                                            </div>
                                        </div>

                                        @if(!empty($pkg->price))
                                            <div class="pf-pk-price">
                                                @if(!empty($pkg->old_price))<s>{{ $pkg->old_price }}</s>@endif
                                                <b>{{ $pkg->price }}</b>
                                                @if(!empty($pkg->price_note))<small>{{ $pkg->price_note }}</small>@endif
                                            </div>
                                        @endif
                                    </div>

                                    {{-- GREEN TAG (only when admin has ticked) --}}
                                    @if($tag)
                                        <div class="pf-greentag">
                                            <span aria-hidden="true">🎉</span>
                                            Now we serve something from Beyond Drive+, because you earned {{ $target }} coins!
                                        </div>
                                    @endif

                                    {{-- BOOKING --}}
                                    <div class="pf-tgrid">

                                        <div class="pf-date">
                                            @if($date)
                                                <b>{{ $date->format('d') }}</b>
                                                <span>{{ $date->format('M') }}</span>
                                                <small>{{ $date->format('Y') }}</small>
                                            @else
                                                <em>Date not decided</em>
                                            @endif
                                        </div>

                                        <div class="pf-info">

                                            <div class="pf-title">
                                                <h4>Booking #{{ $b->id }}</h4>

                                                <div class="pf-chipset">
                                                    <span class="pf-status {{ $r->status }}">{{ $r->status }}</span>

                                                    @if($b->approved_at)
                                                        <span class="pf-status approved">✔ Approved</span>
                                                    @elseif($r->kind !== 'cancelled')
                                                        <span class="pf-status pending">Awaiting approval</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="pf-sub2">
                                                <span>
                                                    Booked {{ $b->created_at->format('d M Y, h:i A') }}
                                                </span>

                                                @if($b->paid_at)
                                                    <span>Paid {{ $b->paid_at->format('d M Y') }}</span>
                                                @endif
                                            </div>

                                            <dl class="pf-facts">
                                                <div>
                                                    <dt>Travellers</dt>
                                                    <dd>
                                                        {{ $b->persons }}
                                                        {{ $b->persons == 1 ? 'person' : 'people' }}
                                                    </dd>
                                                </div>

                                                <div>
                                                    <dt>Booked by</dt>
                                                    <dd>{{ $b->name }}</dd>
                                                </div>

                                                <div>
                                                    <dt>Contact</dt>
                                                    <dd>{{ $b->contact }}</dd>
                                                </div>

                                                @if($b->city)
                                                    <div>
                                                        <dt>Travelling from</dt>
                                                        <dd>{{ $b->city }}</dd>
                                                    </div>
                                                @endif

                                                @if($b->email)
                                                    <div>
                                                        <dt>Email</dt>
                                                        <dd>{{ $b->email }}</dd>
                                                    </div>
                                                @endif
                                            </dl>

                                        </div>

                                        <div class="pf-stub">
                                            @if($amount > 0)
                                                <div>
                                                    <small>Amount</small>
                                                    <b>₹{{ number_format($amount) }}</b>
                                                </div>
                                            @elseif(!empty($pkg->price))
                                                <div>
                                                    <small>Package price</small>
                                                    <b>{{ $pkg->price }}</b>
                                                </div>
                                            @endif

                                            @if($isCoin)
                                                <span class="pf-earned">🪙 +{{ (int) $b->coins_awarded }} coins earned</span>
                                            @endif

                                            @if($pkg)
                                                <a class="pf-link" href="{{ route('packages.show', $pkg) }}">
                                                    View package
                                                </a>
                                            @endif
                                        </div>

                                    </div>

                                </article>
                            @endforeach

                        </div>

                        <div class="pf-none" id="pfNone">
                            No bookings in this list.
                        </div>
                    @endif
                </section>

                {{-- Support --}}
                <section class="pf-support">
                    <div>
                        <h3>Need help with a booking?</h3>
                        <p>
                            Our travel team can help with bookings, coins and rewards.
                        </p>
                    </div>

                    <a class="pf-btn solid" href="tel:+917205804011">
                        Call support
                    </a>
                </section>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    var tabs = document.querySelectorAll('.pf-tab');

    if (!tabs.length) {
        return;
    }

    var cards = document.querySelectorAll('.pf-ticket');
    var none = document.getElementById('pfNone');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {

            tabs.forEach(function (item) {
                item.classList.remove('on');
            });

            tab.classList.add('on');

            var filter = tab.dataset.f;
            var shown = 0;

            cards.forEach(function (card) {
                var visible =
                    filter === 'all' ||
                    card.dataset.kind === filter;

                card.style.display = visible ? '' : 'none';

                if (visible) {
                    shown++;
                }
            });

            if (none) {
                none.style.display = shown ? 'none' : 'block';
            }
        });
    });
})();
</script>
@endpush

@endsection