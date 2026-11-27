@extends('layouts.app')

@section('title', 'Explore Odisha | Beyond Drive+ ')

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=75';

    $imageFields = [
        'place_image_1', 'place_image_2', 'place_image_3', 'place_image_4', 'place_image_5',
        'activity_image_1', 'activity_image_2', 'activity_image_3',
    ];

    // Har place ki pehli available image; na mile toh fallback
    $coverOf = function ($p) use ($imageFields, $fallbackImg) {
        foreach ($imageFields as $f) {
            if (!empty($p->{$f})) return asset('storage/' . $p->{$f});
        }
        return $fallbackImg;
    };

    // Card ki chhoti description (description -> highlights -> things_to_do -> default line)
    $excerptOf = function ($p) {
        $text = $p->description ?: ($p->highlights ?: $p->things_to_do);
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));
        return $text !== ''
            ? \Illuminate\Support\Str::limit($text, 110)
            : 'Discover this place in Odisha and plan your visit with Beyond Drive+.';
    };

    // Active filters (chips with remove link)
    $active = [];
    if (request('district'))         $active['district']         = request('district');
    if (request('area'))             $active['area']             = request('area');
    if (request('destination_type')) $active['destination_type'] = request('destination_type');
    if (request('city'))             $active['city']             = request('city');
    if (request('category'))         $active['category']         = $categories[request('category')] ?? request('category');
    if (request('name'))             $active['name']             = '"' . request('name') . '"';
    if (request('min_price'))        $active['min_price']        = 'Min ₹' . number_format((float) request('min_price'));
    if (request('max_price'))        $active['max_price']        = 'Max ₹' . number_format((float) request('max_price'));
    $hasFilters = count($active) > 0;
@endphp

<style>


/* ---------- PAGINATION: centered & aligned (CSS only) ---------- */
.dp-pager{margin-top:40px;overflow:visible;display:flex;justify-content:center}
.dp-pager nav{width:100%;display:flex;flex-direction:column;align-items:center;gap:12px}
.dp-pager svg{width:18px!important;height:18px!important;flex-shrink:0;display:block}

/* desktop block: buttons on top, "Showing x to y" below */
.dp-pager nav > div:first-child{display:none!important}
.dp-pager nav > div:last-child{display:flex!important;flex-direction:column-reverse;align-items:center;justify-content:center;gap:12px;width:100%}
.dp-pager nav > div:last-child p{margin:0!important;font-size:12.5px!important;color:var(--muted)!important;text-align:center}
.dp-pager nav > div:last-child > div:last-child > span{display:flex!important;flex-wrap:wrap;justify-content:center;align-items:center;gap:8px;box-shadow:none!important;border-radius:0!important}

/* every page button (Tailwind + Bootstrap pagination views) */
.dp-pager nav a,
.dp-pager nav span[aria-current] > span,
.dp-pager nav span[aria-disabled] > span,
.dp-pager .page-link{
    display:inline-flex!important;align-items:center;justify-content:center;
    min-width:44px;height:44px;padding:0 14px!important;margin:0!important;
    border:1.5px solid #e2d8c7!important;border-radius:12px!important;
    background:#fff!important;color:var(--ink)!important;
    font-size:14px!important;font-weight:800!important;line-height:1!important;
    box-shadow:0 2px 8px rgba(27,20,14,.05)!important;transition:.22s;text-decoration:none
}
.dp-pager nav a:hover,.dp-pager .page-link:hover{
    background:#fff3e8!important;border-color:var(--orange)!important;color:var(--orange-d)!important;
    transform:translateY(-2px);box-shadow:0 8px 18px rgba(244,123,32,.22)!important
}
/* current page */
.dp-pager nav span[aria-current] > span,
.dp-pager .page-item.active .page-link{
    background:linear-gradient(135deg,var(--orange-l),var(--orange) 50%,var(--orange-d))!important;
    border-color:var(--orange)!important;color:#fff!important;box-shadow:0 8px 20px rgba(244,123,32,.4)!important
}
/* disabled prev/next and "..." */
.dp-pager nav span[aria-disabled] > span,
.dp-pager .page-item.disabled .page-link{opacity:.5;cursor:not-allowed;background:#f6f1e8!important;box-shadow:none!important}
.dp-pager .pagination{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin:0;padding:0;list-style:none}
.dp-pager .page-item{margin:0}

/* mobile: show only  [Previous]  [Next]  full width */
@media(max-width:640px){
    .dp-pager nav > div:last-child{display:none!important}
    .dp-pager nav > div:first-child{display:flex!important;justify-content:space-between;gap:10px;width:100%}
    .dp-pager nav > div:first-child > a,
    .dp-pager nav > div:first-child > span{flex:1;display:flex!important;align-items:center;justify-content:center;
        height:46px;margin:0!important;border:1.5px solid #e2d8c7;border-radius:12px;background:#fff;
        color:var(--ink);font-size:13.5px;font-weight:800;text-decoration:none}
    .dp-pager nav > div:first-child > span{opacity:.5;background:#f6f1e8}
    .dp-pager nav > div:first-child > a:hover{border-color:var(--orange);color:var(--orange-d)}
}



.dp{--orange:#f47b20;--orange-d:#d9610c;--orange-l:#ff9c4a;--ink:#1b140e;--muted:#6f6458;--line:#eadfce;--sand:#fbf7f1;--green:#16803c;
    font-family:var(--body);color:var(--ink);background:linear-gradient(180deg,#f6f2ea,#fff 420px);padding-bottom:70px}
.dp *{box-sizing:border-box}
.dp a{text-decoration:none;color:inherit}
.dp button,.dp input,.dp select{font-family:inherit}
.dp-wrap{width:min(1280px,100% - 40px);margin-inline:auto}

/* ---------- HEADER BAND ---------- */
.dp-top{position:relative;overflow:hidden;color:#fff;padding:54px 0 62px;
    background:radial-gradient(circle at 85% 10%,rgba(244,123,32,.45),transparent 50%),radial-gradient(circle at 5% 100%,rgba(244,123,32,.2),transparent 45%),linear-gradient(135deg,#2a1608,#0d0a07 80%)}
.dp-top h1{margin:0 0 8px;font-family:var(--head);font-size:clamp(28px,5vw,52px);line-height:1.05;letter-spacing:-1.4px;font-weight:800;animation:dpUp .7s cubic-bezier(.2,.7,.2,1) both}
.dp-top p{margin:0;max-width:560px;font-size:clamp(13.5px,1.6vw,16px);line-height:1.6;color:rgba(255,255,255,.82);animation:dpUp .7s .1s cubic-bezier(.2,.7,.2,1) both}
.dp-crumb{display:flex;align-items:center;gap:8px;margin-bottom:14px;font-size:12.5px;font-weight:700;color:rgba(255,255,255,.7);animation:dpUp .6s both}
.dp-crumb a:hover{color:var(--orange-l)}
@keyframes dpUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}

/* ---------- DISTRICT SCROLLER ---------- */
.dp-dist{position:relative;margin-top:-34px;z-index:5;background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 14px 40px rgba(27,20,14,.12);padding:16px 18px 14px}
.dp-dist-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
.dp-dist-head b{font-size:13px;font-weight:800;letter-spacing:.4px}
.dp-dist-head span{font-size:12px;color:var(--muted)}
.dp-dist-arrows{display:flex;gap:6px}
.dp-dist-arrows button{width:32px;height:32px;border:1.5px solid #ddd2c0;border-radius:50%;background:#fff;font-size:17px;line-height:1;cursor:pointer;transition:.2s}
.dp-dist-arrows button:hover{background:var(--orange);border-color:var(--orange);color:#fff}
.dp-chips{display:flex;gap:8px;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none;padding:2px 2px 6px}
.dp-chips::-webkit-scrollbar{display:none}
.dp-chip{flex:0 0 auto;display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border:1px solid #e6dccb;border-radius:30px;background:var(--sand);font-size:13px;font-weight:700;white-space:nowrap;transition:.25s}
.dp-chip small{padding:1px 7px;border-radius:20px;background:#fff;font-size:11px;font-weight:800;color:var(--orange-d)}
.dp-chip:hover{border-color:var(--orange);color:var(--orange-d);transform:translateY(-2px)}
.dp-chip.on{background:var(--orange);border-color:var(--orange);color:#fff;box-shadow:0 8px 20px rgba(244,123,32,.38)}
.dp-chip.on small{background:rgba(255,255,255,.25);color:#fff}
.dp-chip.empty{opacity:.55}

/* ---------- FILTERS ---------- */
.dp-filter{margin-top:18px;background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 8px 28px rgba(27,20,14,.06)}
.dp-ftoggle{display:none;width:100%;align-items:center;justify-content:space-between;gap:10px;padding:14px 16px;border:0;background:transparent;font-size:14px;font-weight:800;cursor:pointer;color:var(--ink)}
.dp-ftoggle i{font-style:normal;transition:transform .3s}
.dp-filter.open .dp-ftoggle i{transform:rotate(180deg)}
.dp-fbody{padding:18px}
.dp-fgrid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.dp-fgrid label{display:block;margin-bottom:5px;font-size:11.5px;font-weight:800;color:#4a4036}
.dp-fgrid input,.dp-fgrid select{width:100%;height:44px;padding:0 12px;border:1.5px solid #e2d8c7;border-radius:10px;background:#fff;font-size:13.5px;color:var(--ink);outline:none;transition:.2s}
.dp-fgrid input:focus,.dp-fgrid select:focus{border-color:var(--orange);box-shadow:0 0 0 4px rgba(244,123,32,.14)}
.dp-fact{display:flex;gap:10px;margin-top:16px;flex-wrap:wrap}
.dp-apply{height:46px;padding:0 28px;border:0;border-radius:12px;background:linear-gradient(135deg,var(--orange-l),var(--orange) 50%,var(--orange-d));color:#fff;font-size:14px;font-weight:800;cursor:pointer;box-shadow:0 10px 22px rgba(244,123,32,.38);transition:.2s}
.dp-apply:hover{transform:translateY(-2px)}
.dp-reset{display:inline-flex;align-items:center;height:46px;padding:0 22px;border-radius:12px;background:#f0e9dd;font-size:13.5px;font-weight:800;transition:.2s}
.dp-reset:hover{background:#e6dccb}

/* ---------- RESULT BAR ---------- */
.dp-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin:26px 0 18px}
.dp-count{margin:0;font-family:var(--head);font-size:clamp(18px,2.4vw,24px);font-weight:800;letter-spacing:-.4px}
.dp-count span{color:var(--orange-d)}
.dp-active{display:flex;gap:8px;flex-wrap:wrap}
.dp-active a{display:inline-flex;align-items:center;gap:7px;padding:6px 12px;border-radius:30px;background:#fff3e8;border:1px solid #ffd9b8;color:var(--orange-d);font-size:12.5px;font-weight:800;transition:.2s}
.dp-active a b{display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:50%;background:var(--orange);color:#fff;font-size:11px;line-height:1}
.dp-active a:hover{background:var(--orange);color:#fff}
.dp-active a:hover b{background:#fff;color:var(--orange)}

/* ---------- CARD GRID: 4 desktop / 3 laptop / 2 tablet + mobile ---------- */
.dp-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px;align-items:stretch}
.pc{display:flex;flex-direction:column;height:100%;background:#fff;border:1px solid var(--line);border-radius:20px;overflow:hidden;box-shadow:0 8px 26px rgba(27,20,14,.07);
    transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,border-color .35s}
.pc:hover{transform:translateY(-8px);box-shadow:0 24px 48px rgba(27,20,14,.18);border-color:var(--orange)}
.js .pc{opacity:0;transform:translateY(26px)}
.js .pc.in{opacity:1;transform:none;transition:opacity .6s var(--d,0ms),transform .6s var(--d,0ms) cubic-bezier(.2,.7,.2,1),box-shadow .35s,border-color .35s}
.js .pc.in:hover{transform:translateY(-8px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,border-color .35s}

.pc-img{position:relative;display:block;aspect-ratio:4/3;overflow:hidden;background:linear-gradient(110deg,#ece4d6 8%,#f6f0e6 18%,#ece4d6 33%);background-size:200% 100%;animation:shine 1.4s linear infinite}
@keyframes shine{to{background-position-x:-200%}}
.pc-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.7,.2,1)}
.pc:hover .pc-img img{transform:scale(1.1)}
.pc-img::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.55),transparent 55%);opacity:.55;transition:opacity .35s}
.pc:hover .pc-img::after{opacity:1}
.pc-type{position:absolute;z-index:2;left:10px;top:10px;max-width:calc(100% - 90px);padding:4px 11px;border-radius:20px;background:var(--orange);color:#fff;font-size:11px;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;box-shadow:0 4px 12px rgba(0,0,0,.22)}
.pc-off{position:absolute;z-index:2;right:10px;top:10px;padding:4px 9px;border-radius:6px;background:#fff;color:var(--green);font-size:11px;font-weight:800}
.pc-quick{position:absolute;z-index:2;left:50%;bottom:14px;padding:8px 18px;border-radius:30px;background:#fff;color:var(--ink);font-size:12px;font-weight:800;white-space:nowrap;transform:translate(-50%,14px);opacity:0;transition:.35s cubic-bezier(.2,.7,.2,1)}
.pc:hover .pc-quick{transform:translate(-50%,0);opacity:1}

.pc-body{display:flex;flex-direction:column;flex:1;padding:15px 16px 16px;gap:7px}
.pc-tags{display:flex;gap:6px;overflow:hidden;white-space:nowrap}
.pc-tags span{flex:0 1 auto;min-width:0;overflow:hidden;text-overflow:ellipsis;padding:3px 9px;border-radius:20px;background:#f3ede2;font-size:10.5px;font-weight:800;color:#5a5046}
.pc-name{margin:2px 0 0;min-height:2.6em;font-size:17px;line-height:1.3;font-weight:800;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;transition:color .25s}
.pc:hover .pc-name{color:var(--orange-d)}
.pc-loc{margin:0;font-size:12.5px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pc-desc{margin:0;min-height:4.8em;font-size:13px;line-height:1.6;color:#5f554a;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.pc-price{margin-top:auto;padding-top:10px;border-top:1px dashed #e6dccb}
.pc-amt{display:flex;align-items:baseline;gap:7px;flex-wrap:wrap}
.pc-amt strong{font-size:20px;font-weight:800;color:var(--orange-d);letter-spacing:-.3px}
.pc-amt del{font-size:12.5px;color:#a79d90}
.pc-amt em{font-style:normal;font-size:12px;font-weight:800;color:var(--muted)}
.pc-per{display:block;margin-top:2px;font-size:11.5px;color:var(--muted)}
.pc-ask{font-size:14px;font-weight:800;color:var(--muted)}
.pc-btn{display:flex;align-items:center;justify-content:center;gap:7px;margin-top:12px;height:44px;border-radius:12px;background:var(--ink);color:#fff;font-size:13.5px;font-weight:800;transition:background .3s}
.dp .pc-btn{color:#fff}
.pc-btn b{display:inline-block;font-weight:800;transition:transform .3s}
.pc:hover .pc-btn{background:var(--orange)}
.pc:hover .pc-btn b{transform:translateX(6px)}

.dp-empty{padding:60px 20px;text-align:center;background:#fff;border:1px dashed #d8cdbb;border-radius:20px}
.dp-empty div{font-size:42px;margin-bottom:8px}
.dp-empty h3{margin:0 0 6px;font-family:var(--head);font-size:22px}
.dp-empty p{margin:0 0 18px;color:var(--muted);font-size:14px}
.dp-empty a{display:inline-block;padding:12px 26px;border-radius:12px;background:var(--orange);color:#fff;font-weight:800;font-size:14px}
.dp-pager{margin-top:36px;overflow-x:auto;display:flex;justify-content:center}

/* ---------- RESPONSIVE ---------- */
@media(max-width:1150px){
    .dp-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
}
@media(max-width:900px){
    .dp-fgrid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .dp-ftoggle{display:flex}
    .dp-fbody{display:none;padding-top:4px;border-top:1px solid var(--line)}
    .dp-filter.open .dp-fbody{display:block;animation:dpUp .35s both}
}
@media(max-width:780px){
    /* mobile: 2 cards in a row, same size */
    .dp-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .pc{border-radius:16px}
    .pc-img{aspect-ratio:1/1}
    .pc-quick{display:none}
    .pc-body{padding:11px 11px 12px;gap:5px}
    .pc-name{font-size:14px;min-height:2.6em}
    .pc-loc{font-size:11.5px}
    .pc-desc{font-size:12px;-webkit-line-clamp:2;min-height:3.2em;line-height:1.6}
    .pc-tags span:nth-child(2){display:none}
    .pc-amt strong{font-size:16px}
    .pc-amt del{font-size:11px}
    .pc-per{font-size:10.5px}
    .pc-btn{height:38px;font-size:12px;margin-top:9px;border-radius:10px}
    .pc-type{font-size:10px;padding:3px 9px;left:8px;top:8px}
    .pc-off{right:8px;top:8px;font-size:10px}
    .pc-price{padding-top:8px}
}
@media(max-width:640px){
    .dp-wrap{width:calc(100% - 28px)}
    .dp-top{padding:38px 0 54px}
    .dp-dist{padding:14px 14px 12px;border-radius:16px}
    .dp-dist-arrows{display:none}
    .dp-fgrid{grid-template-columns:minmax(0,1fr)}
    .dp-fact .dp-apply,.dp-fact .dp-reset{flex:1;justify-content:center}
}
@media(max-width:360px){
    .pc-body{padding:9px 9px 10px}
    .pc-name{font-size:13px}
    .pc-amt strong{font-size:15px}
}
@media(prefers-reduced-motion:reduce){
    .dp-top h1,.dp-top p,.dp-crumb,.dp-filter.open .dp-fbody,.pc-img{animation:none}
    .js .pc{opacity:1;transform:none}
    .pc,.pc-img img,.pc-btn b,.pc-quick{transition:none}
    .dp-chips{scroll-behavior:auto}
}
</style>

<div class="dp" id="dp">

    {{-- ===== HEADER ===== --}}
    <header class="dp-top">
        <div class="dp-wrap">
            <div class="dp-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Destinations</span></div>
            <h1>Explore Odisha</h1>
            <p>Pick a district or destination type and find temples, heritage sites, beaches and experiences to book with Beyond Drive+.</p>
        </div>
    </header>

    <div class="dp-wrap">

        {{-- ===== DISTRICTS ===== --}}
        <section class="dp-dist" aria-label="Select district">
            <div class="dp-dist-head">
                <div><b>SELECT DISTRICT</b> <span>&nbsp;{{ $districts->count() }} districts</span></div>
                <div class="dp-dist-arrows">
                    <button type="button" id="dpPrev" aria-label="Scroll districts left">‹</button>
                    <button type="button" id="dpNext" aria-label="Scroll districts right">›</button>
                </div>
            </div>
            <div class="dp-chips" id="dpChips">
                <a class="dp-chip {{ request('district') ? '' : 'on' }}"
                   href="{{ route('destinations', request()->except('district', 'page')) }}">All Odisha</a>

                @foreach($districts as $dName => $dCount)
                    <a class="dp-chip {{ request('district') === $dName ? 'on' : '' }} {{ $dCount ? '' : 'empty' }}"
                       href="{{ route('destinations', array_merge(request()->except('page'), ['district' => $dName])) }}">
                        {{ $dName }} <small>{{ $dCount }}</small>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- ===== FILTERS ===== --}}
        <form method="GET" action="{{ route('destinations') }}" class="dp-filter {{ $hasFilters ? 'open' : '' }}" id="dpFilter">
            <button type="button" class="dp-ftoggle" id="dpFtoggle" aria-expanded="{{ $hasFilters ? 'true' : 'false' }}">
                <span>⚙️ Filters @if($hasFilters)({{ count($active) }})@endif</span><i>▾</i>
            </button>

            <div class="dp-fbody">
                <div class="dp-fgrid">

                    <div>
                        <label for="district">District</label>
                        <select name="district" id="district" onchange="this.form.submit()">
                            <option value="">All Districts</option>
                            @foreach($districts as $dName => $dCount)
                                <option value="{{ $dName }}" {{ request('district') === $dName ? 'selected' : '' }}>{{ $dName }} ({{ $dCount }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="area">Region</label>
                        <select name="area" id="area" onchange="this.form.submit()">
                            <option value="">All Regions</option>
                            @foreach($areas as $a)
                                <option value="{{ $a }}" {{ request('area') === $a ? 'selected' : '' }}>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="destination_type">Destination Type</label>
                        <select name="destination_type" id="destination_type" onchange="this.form.submit()">
                            <option value="">All Types</option>
                            @foreach($destinationTypes as $t)
                                <option value="{{ $t }}" {{ request('destination_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="city">City</label>
                        <select name="city" id="city" onchange="this.form.submit()">
                            <option value="">All Cities</option>
                            @foreach($cities as $c)
                                <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="category">Category</label>
                        <select name="category" id="category" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" value="{{ request('name') }}" placeholder="Lingaraj...">
                    </div>

                    <div>
                        <label for="min_price">Min Price (₹)</label>
                        <input type="number" id="min_price" name="min_price" min="0" inputmode="numeric" value="{{ request('min_price') }}">
                    </div>

                    <div>
                        <label for="max_price">Max Price (₹)</label>
                        <input type="number" id="max_price" name="max_price" min="0" inputmode="numeric" value="{{ request('max_price') }}">
                    </div>

                </div>

                <div class="dp-fact">
                    <button type="submit" class="dp-apply">Apply Filters</button>
                    <a href="{{ route('destinations') }}" class="dp-reset">Reset</a>
                </div>
            </div>
        </form>

        {{-- ===== RESULT BAR ===== --}}
        <div class="dp-bar">
            <h2 class="dp-count">
                <span>{{ $places->total() }}</span> {{ $places->total() === 1 ? 'destination' : 'destinations' }} found
                @if(request('district')) in {{ request('district') }} @endif
            </h2>

            @if($hasFilters)
                <div class="dp-active">
                    @foreach($active as $key => $label)
                        <a href="{{ route('destinations', request()->except($key, 'page')) }}" title="Remove filter">{{ $label }} <b>×</b></a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ===== CARDS ===== --}}
        @if($places->count())

            <div class="dp-grid" id="dpGrid">
                @foreach($places as $place)
                    @php
                        $actual   = (float) $place->actual_price;
                        $discount = (float) $place->discount_price;
                        $priceNow = $discount > 0 ? $discount : ($actual > 0 ? $actual : null);
                        $off      = ($discount > 0 && $actual > $discount) ? (int) round((1 - $discount / $actual) * 100) : 0;
                        $show     = route('destination.show', $place->id);
                    @endphp

                    <article class="pc" style="--d:{{ ($loop->index % 4) * 80 }}ms">

                        <a class="pc-img" href="{{ $show }}" aria-label="{{ $place->name }}">
                            <img src="{{ $coverOf($place) }}"
                                 alt="{{ $place->name }}{{ $place->city ? ', ' . $place->city : '' }}, Odisha"
                                 loading="lazy" decoding="async"
                                 onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
                            @if($place->destination_type)<span class="pc-type">{{ $place->destination_type }}</span>@endif
                            @if($off >= 1)<span class="pc-off">{{ $off }}% off</span>@endif
                            <span class="pc-quick">Quick look</span>
                        </a>

                        <div class="pc-body">
                            <div class="pc-tags">
                                <span>{{ ucfirst($place->category) }}</span>
                                @if($place->time_taking)<span>⏱ {{ $place->time_taking }}</span>@endif
                            </div>

                            <h3 class="pc-name">{{ $place->name }}</h3>

                            <p class="pc-loc">📍 {{ collect([$place->city, $place->district])->filter()->unique()->implode(', ') ?: 'Odisha' }}</p>

                            <p class="pc-desc">{{ $excerptOf($place) }}</p>

                            

                            <a class="pc-btn" href="{{ $show }}">View More <b>→</b></a>
                        </div>

                    </article>
                @endforeach
            </div>

            <div class="dp-pager">
                {{ $places->links() }}
            </div>

        @else
            <div class="dp-empty">
                <div>🧭</div>
                <h3>No destinations found</h3>
                <p>Try another district or remove a filter to see more places.</p>
                <a href="{{ route('destinations') }}">Show all destinations</a>
            </div>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var root = document.getElementById('dp');

    /* ---- mobile filter toggle ---- */
    var fm = document.getElementById('dpFilter'), ft = document.getElementById('dpFtoggle');
    if(fm && ft){
        ft.addEventListener('click', function(){
            var open = fm.classList.toggle('open');
            ft.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---- district scroller: arrows + bring active chip into view ---- */
    var chips = document.getElementById('dpChips');
    if(chips){
        var step = function(){ return chips.clientWidth * .8; };
        var p = document.getElementById('dpPrev'), n = document.getElementById('dpNext');
        if(p) p.addEventListener('click', function(){ chips.scrollBy({ left: -step(), behavior:'smooth' }); });
        if(n) n.addEventListener('click', function(){ chips.scrollBy({ left:  step(), behavior:'smooth' }); });
        var on = chips.querySelector('.dp-chip.on');
        if(on && on.previousElementSibling){
            chips.scrollLeft = Math.max(0, on.offsetLeft - chips.clientWidth / 2 + on.clientWidth / 2);
        }
    }

    /* ---- card reveal on scroll ---- */
    var cards = [].slice.call(document.querySelectorAll('.pc'));
    if(!cards.length) return;
    if(!('IntersectionObserver' in window)){ cards.forEach(function(c){ c.classList.add('in'); }); return; }
    root.classList.add('js');
    var io = new IntersectionObserver(function(entries){
        entries.forEach(function(e){
            if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); }
        });
    }, { rootMargin:'0px 0px -40px 0px', threshold:.08 });
    cards.forEach(function(c){ io.observe(c); });
});
</script>

@endsection