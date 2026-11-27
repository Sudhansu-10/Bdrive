@extends('layouts.app')

@section('title', ' Beyond Drive+ Odisha Travel Destinations | Best Places to Visit in Odisha')

@section('meta_description', 'Plan your Odisha trip with Beyond Drive+. Explore temples, beaches, wildlife and hills in Puri, Konark, Bhubaneswar, Chilika, Daringbadi and more. Book stays, experiences and custom packages.')

{{-- transparent header over the full-screen hero --}}
@section('body_class', 'overlay')

@section('content')

@php
    /* ---------- helpers ---------- */
    $pic = function (string $base) {
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            if (file_exists(public_path("$base.$ext"))) return asset("$base.$ext");
        }
        return null;
    };
    $vid = function (array $paths) {
        foreach ($paths as $p) { if (file_exists(public_path($p))) return asset($p); }
        return null;
    };
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=75';
    $packagesUrl = \Illuminate\Support\Facades\Route::has('packages') ? route('packages') : url('/packages');

    $typeIcon = function ($k) {
        $k = strtolower((string) $k);
        return match (true) {
            str_contains($k, 'temple') || str_contains($k, 'spiritual') || str_contains($k, 'religio') => '🛕',
            str_contains($k, 'heritage') || str_contains($k, 'monument') || str_contains($k, 'culture') => '🏛️',
            str_contains($k, 'iconic') || str_contains($k, 'landmark')                                  => '⭐',
            str_contains($k, 'beach') || str_contains($k, 'coast') || str_contains($k, 'lake')          => '🏖️',
            str_contains($k, 'wild') || str_contains($k, 'safari') || str_contains($k, 'nature')        => '🐅',
            str_contains($k, 'hill') || str_contains($k, 'mount') || str_contains($k, 'trek')           => '⛰️',
            str_contains($k, 'water')                                                                   => '💧',
            str_contains($k, 'adventure') || str_contains($k, 'activity')                               => '🎯',
            str_contains($k, 'food') || str_contains($k, 'cafe')                                        => '🍽️',
            default => '📍',
        };
    };

    /* ---------- HERO: 1 video + 3 photos ---------- */
    $heroVideo = $vid(['videos/hero.mp4', 'videos/odisha.mp4', 'images/hero/hero.mp4', 'videos/hero.webm']);
    $heroImgs  = array_values(array_filter([
        $pic('images/hero/hero-1'), $pic('images/hero/hero-2'), $pic('images/hero/hero-3'),
    ]));
    $slides = [];
    if ($heroVideo) $slides[] = ['type' => 'video', 'src' => $heroVideo];
    foreach ($heroImgs as $s) $slides[] = ['type' => 'img', 'src' => $s];
    if (!$slides)   $slides[] = ['type' => 'img', 'src' => $fallbackImg];

    $walks = ($offerPlaces->count() >= 3 ? $offerPlaces : $places)->take(9)->values();

    $faqs = [
        ['What is the best time to visit Odisha?', 'October to March is the best time to visit Odisha, when the weather is pleasant for temples, beaches and sightseeing. The monsoon months of July to September suit waterfalls and green hills, while April to June is hot in the plains.'],
        ['How many days are enough for an Odisha trip?', 'Bhubaneswar, Puri and Konark can be covered in 3 to 4 days. Adding Chilika or Bhitarkanika makes it 5 to 7 days, and a longer tour with Daringbadi, Koraput or Sambalpur needs 8 to 10 days.'],
        ['Which are the top tourist places in Odisha?', 'Puri, Konark, Bhubaneswar, Chilika Lake, Bhitarkanika, Daringbadi, Koraput and Sambalpur are among the most popular tourist places in Odisha.'],
        ['How do I reach Odisha?', 'Bhubaneswar has Biju Patnaik International Airport and is well connected by train and road to major Indian cities. Puri, Konark and Chilika are within a few hours\' drive from Bhubaneswar.'],
        ['Is Odisha good for a family trip?', 'Yes. Odisha offers beaches, temples, wildlife and hill stations that are easy to reach by road, which makes it a comfortable choice for families, couples and groups of friends.'],
        ['Can Beyond Drive+ plan a customised Odisha trip?', 'Yes. Browse our ready-made packages, pick the one that suits you and our team arranges the stay, private vehicle and sightseeing as per your plan.'],
    ];

    /* ---------- structured data ---------- */
    $siteUrl = route('home');
    $ogImage = ($heroImgs[0] ?? null) ?: $pic('images/logo');
    $ld = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'TravelAgency', '@id' => $siteUrl . '#agency', 'name' => 'Beyond Drive+', 'url' => $siteUrl,
                'logo' => asset('images/logo.png'), 'telephone' => '+91-7077689719', 'areaServed' => 'Odisha, India',
                'description' => 'Odisha tour and travel planner for temples, beaches, wildlife, hills and customised trips.',
            ],
            [
                '@type' => 'WebSite', '@id' => $siteUrl . '#website', 'url' => $siteUrl,
                'name' => 'Beyond Drive+ | Odisha Travel Destinations', 'inLanguage' => 'en-IN',
                'potentialAction' => ['@type' => 'SearchAction', 'target' => route('destinations') . '?name={search_term_string}', 'query-input' => 'required name=search_term_string'],
            ],
            [
                '@type' => 'TouristDestination', 'name' => 'Odisha',
                'description' => 'Odisha is an eastern Indian state known for ancient temples, beaches, Chilika lagoon, wildlife sanctuaries, hills and tribal culture.',
                'containedInPlace' => ['@type' => 'Country', 'name' => 'India'],
                'touristType' => ['Heritage travellers', 'Beach holidaymakers', 'Wildlife lovers', 'Families'],
                'includesAttraction' => collect($cityCards)->map(fn ($c) => ['@type' => 'TouristAttraction', 'name' => $c['city'], 'url' => route('destinations', ['city' => $c['city']])])->all(),
            ],
            [
                '@type' => 'ItemList', 'name' => 'Popular stays and experiences in Odisha',
                'itemListElement' => $places->take(10)->values()->map(fn ($p, $i) => array_filter([
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $p->name,
                    'url' => route('destination.show', $p->id), 'image' => $p->cover,
                ]))->all(),
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => collect($faqs)->map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]])->all(),
            ],
        ],
    ];
@endphp

@push('styles')
    <link rel="canonical" href="{{ $siteUrl }}">
    <meta name="keywords" content="Odisha travel destinations, places to visit in Odisha, Odisha tourism, Odisha tour packages, Puri, Konark, Bhubaneswar, Chilika, Daringbadi, Bhitarkanika, Koraput, Sambalpur">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Beyond Drive+">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="Odisha Travel Destinations | Best Places to Visit in Odisha">
    <meta property="og:description" content="Explore temples, beaches, wildlife and hills across Odisha. Plan a customised trip with Beyond Drive+.">
    <meta property="og:url" content="{{ $siteUrl }}">
    @if($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Odisha Travel Destinations | Best Places to Visit in Odisha">
    <meta name="twitter:description" content="Explore temples, beaches, wildlife and hills across Odisha.">
    @if($ogImage)<meta name="twitter:image" content="{{ $ogImage }}">@endif
    @if(!empty($heroImgs[0]) && !$heroVideo)<link rel="preload" as="image" href="{{ $heroImgs[0] }}" fetchpriority="high">@endif
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

<style>
/* =========================================================
   HOME — Beyond Drive+ (orange brand)
========================================================= */
.od{--orange:#f47b20;--orange-d:#d9610c;--orange-l:#ff9c4a;--ink:#1b140e;--muted:#6f6458;--line:#eadfce;--sand:#fbf7f1;--green:#16803c;
    font-family:var(--body);color:var(--ink)}
.od *{box-sizing:border-box}
.od a{color:inherit;text-decoration:none}
.od button{font-family:inherit}
.wrap{width:min(1240px,100% - 40px);margin-inline:auto}

/* ---------- HERO (unchanged look) ---------- */
.hero{position:relative;min-height:100vh;min-height:100svh;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;overflow:hidden;background:#0a0a0a;padding:170px 0 104px}
.hero-media,.hero-slide{position:absolute;inset:0}
.hero-slide{opacity:0;transition:opacity 1.2s ease}
.hero-slide.on{opacity:1}
.hero-slide img,.hero-slide video{width:100%;height:100%;object-fit:cover}
.hero-slide.on img{animation:kb 9s ease-out forwards}
@keyframes kb{from{transform:scale(1)}to{transform:scale(1.08)}}
.hero-media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.5) 0,rgba(0,0,0,.05) 32%,rgba(0,0,0,.1) 48%,rgba(0,0,0,.72) 100%)}
.hero-in{position:relative;z-index:2;width:min(1240px,100% - 40px);margin-inline:auto}
.hero h1{margin:0 0 10px;max-width:760px;font-family:var(--head);font-size:clamp(32px,5vw,64px);line-height:1.02;letter-spacing:-1.8px;font-weight:800;text-shadow:0 4px 30px rgba(0,0,0,.4)}
.hero-p{margin:0 0 22px;max-width:560px;font-size:clamp(14px,1.5vw,17px);line-height:1.6;color:rgba(255,255,255,.9)}

.hs{display:grid;grid-template-columns:1fr 1fr 1fr auto;max-width:980px;background:rgba(255,255,255,.97);border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.35);color:var(--ink)}
.hs label{display:flex;flex-direction:column;justify-content:center;padding:12px 20px;min-width:0;border-right:1px solid #e4dccf;cursor:pointer;transition:background .2s}
.hs label:first-child{border-radius:18px 0 0 18px}
.hs label:hover,.hs label:focus-within{background:#fff4ea}
.hs span{font-size:12px;font-weight:700;color:var(--muted)}
.hs select{width:100%;border:0;outline:0;background:transparent;padding:2px 0;font:700 17px var(--head);color:var(--ink);cursor:pointer;text-overflow:ellipsis}
.hs button{margin:8px;padding:0 34px;min-height:52px;border:0;border-radius:12px;background:linear-gradient(135deg,var(--orange-l),var(--orange) 50%,var(--orange-d));color:#fff;font:800 15px var(--body);letter-spacing:.8px;cursor:pointer;box-shadow:0 10px 24px rgba(244,123,32,.45);transition:.2s}
.hs button:hover{transform:translateY(-2px)}
.hero-chips{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:14px}
.hero-chips b{font-size:13px;margin-right:4px;color:rgba(255,255,255,.85)}
.hero-chips a{padding:7px 14px;border-radius:30px;border:1px solid rgba(255,255,255,.4);background:rgba(255,255,255,.12);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);font-size:13px;font-weight:700;transition:.2s}
.hero-chips a:hover{background:#fff;color:var(--ink)}
.hero-chips a.pkg{border-color:transparent;background:linear-gradient(135deg,#7c3aed,#c026d3 60%,#ec4899)}

.dive{position:absolute;z-index:3;left:50%;bottom:26px;transform:translateX(-50%);padding:9px 18px;border:1px solid rgba(255,255,255,.7);border-radius:30px;background:rgba(255,255,255,.12);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#fff;font-size:12px;font-weight:800;letter-spacing:.8px;cursor:pointer;transition:.2s}
.dive:hover{background:#fff;color:var(--ink)}
.hero-ctl{position:absolute;z-index:3;right:max(20px,calc((100% - 1240px) / 2));bottom:22px;display:flex;align-items:center;gap:6px}
.hero-ctl button{width:42px;height:42px;border:0;border-radius:50%;background:transparent;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s}
.hero-ctl button:hover{background:rgba(255,255,255,.2)}
.hero-ctl svg{width:22px;height:22px}
.hero-dots{display:flex;gap:6px;margin-right:8px}
.hero-dots i{width:22px;height:4px;border-radius:4px;background:rgba(255,255,255,.4);cursor:pointer;transition:.3s}
.hero-dots i.on{width:38px;background:var(--orange)}
.side-tab{position:absolute;z-index:3;left:0;top:58%;padding:16px 8px;border-radius:0 10px 10px 0;background:rgba(15,20,16,.78);color:#fff;font-size:11px;font-weight:800;letter-spacing:2px;writing-mode:vertical-rl;transform:rotate(180deg) translateY(50%);transform-origin:left center}

/* ---------- SECTION HEADERS ---------- */
.sec{padding:76px 0}
.sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:28px}
.eyebrow{display:block;margin-bottom:8px;color:var(--orange);font-size:12px;font-weight:800;letter-spacing:.8px}
.sec-head h2{margin:0;font-family:var(--head);font-size:clamp(28px,4vw,46px);line-height:1.05;letter-spacing:-1.3px;font-weight:700}
.sec-bar{display:block;width:60px;height:3px;margin:12px 0 10px;border-radius:3px;background:var(--orange)}
.sec-head p{margin:0;font-size:14px;color:var(--muted)}
.btn-out{flex-shrink:0;padding:10px 20px;border:1.5px solid currentColor;border-radius:40px;font-size:13px;font-weight:800;transition:.25s;white-space:nowrap}
.btn-out:hover{background:var(--ink);border-color:var(--ink);color:#fff}

/* ---------- DISTRICT CARDS (1 card per district) ---------- */
.dc{background:#fff;scroll-margin-top:20px}
.dc-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:18px}
.dc-card{position:relative;display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden;box-shadow:0 8px 26px rgba(27,20,14,.08);transition:transform .35s,box-shadow .35s,border-color .35s}
.dc-card:hover{transform:translateY(-6px);box-shadow:0 20px 44px rgba(27,20,14,.18);border-color:var(--orange)}
.dc-img{position:relative;display:block;aspect-ratio:4/3;overflow:hidden;background:#e6ddcf;color:#fff}
.od .dc-img{color:#fff}
.dc-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .7s}
.dc-card:hover .dc-img img{transform:scale(1.09)}
.dc-img::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.78),rgba(0,0,0,.04) 62%);transition:background .35s}
.dc-card:hover .dc-img::after{background:linear-gradient(to top,rgba(217,97,12,.82),rgba(0,0,0,.08) 70%)}
.dc-name{position:absolute;z-index:2;left:14px;right:14px;bottom:12px;margin:0;font-family:var(--head);font-size:clamp(17px,1.6vw,21px);font-weight:800;line-height:1.2;text-shadow:0 2px 10px rgba(0,0,0,.4)}
.dc-count{position:absolute;z-index:2;right:10px;top:10px;padding:4px 10px;border-radius:20px;background:#fff;color:var(--ink);font-size:11px;font-weight:800}
.dc-tags{display:flex;gap:6px;flex-wrap:wrap;padding:10px 12px 0;min-height:32px}
.dc-tags i{font-style:normal;padding:3px 9px;border-radius:20px;background:#fff3e8;color:var(--orange-d);font-size:11px;font-weight:800}
.dc-btn{display:flex;align-items:center;justify-content:center;gap:6px;margin:10px 12px 12px;padding:10px 12px;border-radius:10px;background:var(--orange);color:#fff;font-size:13px;font-weight:800;transition:background .25s}
.od .dc-btn{color:#fff}
.dc-btn b{display:inline-block;font-weight:800;transition:transform .25s}
.dc-card:hover .dc-btn{background:var(--orange-d)}
.dc-card:hover .dc-btn b{transform:translateX(5px)}
.dc-card.soon .dc-img img{filter:grayscale(.65) brightness(.9)}
.dc-card.soon .dc-count{background:rgba(0,0,0,.65);color:#fff}
.dc-card.soon .dc-btn{background:#8a8076}
.dc-grid.collapsed .dc-card:nth-child(n+11){display:none}
.dc-more{display:flex;justify-content:center;margin-top:28px}
.dc-more button{padding:13px 30px;border:1.5px solid var(--ink);border-radius:40px;background:transparent;color:var(--ink);font-size:14px;font-weight:800;cursor:pointer;transition:.25s}
.dc-more button:hover{background:var(--ink);color:#fff}

/* ---------- DESTINATION TYPE SLIDES ---------- */
.ty{background:linear-gradient(180deg,#f6f2ea,#fff 85%)}
.ty-nav{display:flex;gap:10px;overflow-x:auto;scrollbar-width:none;padding:4px 2px 14px;margin-bottom:6px}
.ty-nav::-webkit-scrollbar{display:none}
.ty-nav a{flex:0 0 auto;display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:40px;background:#fff;box-shadow:0 3px 12px rgba(27,20,14,.1);font-size:13px;font-weight:700;transition:.25s}
.ty-nav a:hover{background:var(--orange);color:#fff;box-shadow:0 8px 20px rgba(244,123,32,.4);transform:translateY(-2px)}
.ty-row{padding:26px 0 8px;scroll-margin-top:24px}
.ty-row + .ty-row{border-top:1px solid var(--line);margin-top:14px}
.ty-head{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px}
.ty-title{display:flex;align-items:center;gap:12px;min-width:0}
.ty-ico{flex:0 0 auto;width:48px;height:48px;border-radius:14px;background:#fff;box-shadow:0 6px 18px rgba(27,20,14,.12);display:flex;align-items:center;justify-content:center;font-size:24px}
.ty-title h3{margin:0;font-family:var(--head);font-size:clamp(22px,2.6vw,30px);letter-spacing:-.6px;line-height:1.1}
.ty-title small{display:block;margin-top:3px;font-size:13px;color:var(--muted)}
.ty-tools{display:flex;align-items:center;gap:8px;flex-shrink:0}
.ty-all{padding:10px 20px;border-radius:40px;background:var(--orange);color:#fff;font-size:13px;font-weight:800;transition:.25s;white-space:nowrap}
.od .ty-all{color:#fff}
.ty-all:hover{background:var(--orange-d);transform:translateY(-2px);box-shadow:0 8px 20px rgba(244,123,32,.4)}
.ty-arr{width:40px;height:40px;border:1.5px solid #d8cdbb;border-radius:50%;background:#fff;color:var(--ink);font-size:20px;line-height:1;cursor:pointer;transition:.2s}
.ty-arr:hover{background:var(--orange);border-color:var(--orange);color:#fff}
.ty-arr:disabled{opacity:.35;cursor:default;background:#fff;color:var(--ink);border-color:#d8cdbb}
.ty-rail{display:flex;gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;padding:6px 2px 18px}
.ty-rail::-webkit-scrollbar{display:none}
.tp{flex:0 0 calc((100% - 54px) / 4);scroll-snap-align:start;display:flex;flex-direction:column;background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(27,20,14,.08);transition:transform .35s,box-shadow .35s,border-color .35s}
.tp:hover{transform:translateY(-6px);box-shadow:0 20px 42px rgba(27,20,14,.18);border-color:var(--orange)}
.tp-img{position:relative;display:block;aspect-ratio:4/3;overflow:hidden;background:#e6ddcf}
.tp-img img{width:100%;height:100%;object-fit:cover;transition:transform .7s}
.tp:hover .tp-img img{transform:scale(1.09)}
.tp-badge{position:absolute;left:10px;top:10px;padding:4px 10px;border-radius:20px;background:var(--orange);color:#fff;font-size:11px;font-weight:800}
.tp-off{position:absolute;right:10px;top:10px;padding:4px 9px;border-radius:6px;background:#fff;color:var(--green);font-size:11px;font-weight:800}
.tp-body{display:flex;flex-direction:column;flex:1;padding:14px 16px 16px}
.tp-body h4{margin:0 0 4px;font-size:16px;font-weight:800;line-height:1.3;transition:color .25s}
.tp:hover .tp-body h4{color:var(--orange-d)}
.tp-body small{font-size:12.5px;color:var(--muted)}
.tp-price{margin-top:8px;font-size:16px;font-weight:800;color:var(--orange-d)}
.tp-price s{margin-right:6px;font-size:12px;font-weight:500;color:#aaa}
.tp-btn{margin-top:auto;display:block;padding:10px 12px;border-radius:10px;background:var(--ink);color:#fff;text-align:center;font-size:13px;font-weight:800;transition:background .25s}
.od .tp-btn{color:#fff}
.tp-body > small + .tp-btn,.tp-price + .tp-btn{margin-top:14px}
.tp:hover .tp-btn{background:var(--orange)}
.tp-end{flex:0 0 calc((100% - 54px) / 4);scroll-snap-align:start;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:20px;border:2px dashed #d8cdbb;border-radius:18px;text-align:center;font-weight:800;transition:.3s}
.tp-end span{font-size:34px}
.tp-end:hover{border-color:var(--orange);background:#fff4ea;color:var(--orange-d)}

/* ---------- COVERFLOW ---------- */
.cf{position:relative;padding:74px 0 66px;background:#0b0f0c;color:#fff;overflow:hidden}
.cf-bg{position:absolute;inset:-30px;background-size:cover;background-position:center;filter:blur(26px) brightness(.35);transition:background-image .6s;transform:scale(1.1)}
.cf .wrap{position:relative;z-index:2}
.cf .sec-head p{color:rgba(255,255,255,.8)}
.cf .btn-out{color:#fff}
.cf .btn-out:hover{background:#fff;color:var(--ink);border-color:#fff}
.cf-stage{position:relative;height:430px;perspective:1500px;touch-action:pan-y}
.cf-item{position:absolute;left:50%;top:50%;width:270px;height:350px;margin:-175px 0 0 -135px;border-radius:20px;overflow:hidden;background:#222;box-shadow:0 20px 50px rgba(0,0,0,.5);transition:transform .6s cubic-bezier(.2,.7,.2,1),opacity .6s,filter .6s;cursor:pointer;color:#fff}
.od .cf-item{color:#fff}
.cf-item img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.cf-item::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.82),rgba(0,0,0,0) 62%)}
.cf-item:not(.on){filter:brightness(.55)}
.cf-info{position:absolute;z-index:2;left:16px;right:16px;bottom:16px;opacity:0;transition:opacity .4s}
.cf-item.on .cf-info{opacity:1}
.cf-info b{display:block;font-size:16px;line-height:1.3;margin-bottom:4px}
.cf-info small{display:block;font-size:12.5px;color:rgba(255,255,255,.85);margin-bottom:3px}
.cf-info em{font-style:normal;color:#7dffb0;font-weight:800}
.cf-info s{opacity:.6;margin-left:6px;font-size:12px}
.cf-info span.btn{display:inline-block;margin-top:10px;padding:9px 22px;border-radius:30px;background:#fff;color:var(--ink);font-size:13px;font-weight:800}
.cf-off{position:absolute;z-index:2;left:12px;top:12px;padding:4px 10px;border-radius:6px;background:#fff;color:var(--green);font-size:11.5px;font-weight:800}
.cf-arrow{position:absolute;top:50%;z-index:20;width:42px;height:42px;margin-top:-21px;border:0;border-radius:50%;background:#fff;color:var(--ink);font-size:22px;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.4)}
.cf-arrow:hover{background:var(--orange);color:#fff}
.cf-arrow.prev{left:4px}.cf-arrow.next{right:4px}

/* ---------- FAQ ---------- */
.faq{background:#fff}
.faq-list{max-width:860px}
.faq details{border:1px solid #dcd3c4;border-radius:14px;margin-bottom:10px;background:#fff;overflow:hidden;transition:.25s}
.faq details:hover{border-color:var(--orange-l)}
.faq details[open]{border-color:var(--orange);box-shadow:0 10px 26px rgba(244,123,32,.12)}
.faq summary{list-style:none;cursor:pointer;padding:18px 56px 18px 20px;position:relative;font-size:16px;font-weight:800}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";position:absolute;right:16px;top:50%;margin-top:-15px;width:30px;height:30px;border-radius:50%;background:var(--sand);display:flex;align-items:center;justify-content:center;font-size:19px;color:var(--orange-d)}
.faq details[open] summary::after{content:"–";background:var(--orange);color:#fff}
.faq p{margin:0;padding:0 20px 20px;color:#5f554a;font-size:14.5px;line-height:1.75}

/* ---------- RESPONSIVE ---------- */
@media(max-width:1200px){
    .dc-grid{grid-template-columns:repeat(4,minmax(0,1fr))}
}
@media(max-width:1100px){
    .hs{grid-template-columns:1fr 1fr 1fr}
    .hs button{grid-column:1/-1;min-height:50px}
    .hs label{border-bottom:1px solid #e4dccf}
    .hs label:nth-child(3){border-right:0}
    .tp,.tp-end{flex-basis:calc((100% - 36px) / 3)}
}
@media(max-width:950px){
    .dc-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
    .side-tab{display:none}
}
@media(max-width:800px){
    .hero{padding:140px 0 110px}
    .hs{grid-template-columns:1fr}
    .hs button{grid-column:auto;min-height:50px;margin:10px}
    .hs label{border-right:0;border-bottom:1px solid #e4dccf;padding:10px 18px}
    .hs label:first-child{border-radius:18px 18px 0 0}
    .tp,.tp-end{flex-basis:calc((100% - 18px) / 2)}
    .cf-stage{height:400px}
    .cf-item{width:230px;height:320px;margin:-160px 0 0 -115px}
}
@media(max-width:700px){
    .sec{padding:56px 0}
    .dc-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .dc-btn{margin:8px 10px 10px;padding:9px 8px;font-size:12px}
    .dc-tags{padding:8px 10px 0}
}
@media(max-width:560px){
    .wrap,.hero-in{width:calc(100% - 28px)}
    .hero-ctl{right:10px}
    .dive,.hero-dots{display:none}
    .sec-head{flex-direction:column;align-items:flex-start}
    .ty-head{flex-wrap:wrap}
    .ty-ico{width:42px;height:42px;font-size:20px}
    .ty-arr{display:none}
    .tp,.tp-end{flex-basis:80%}
    .cf{padding:56px 0 50px}
    .cf-arrow{width:36px;height:36px}
    .faq summary{font-size:15px;padding:16px 50px 16px 16px}
    .faq p{padding:0 16px 18px}
}
@media(max-width:340px){
    .dc-grid{grid-template-columns:minmax(0,1fr)}
}
@media(prefers-reduced-motion:reduce){
    .hero-slide.on img{animation:none}
    .dc-card,.dc-img img,.tp,.tp-img img,.ty-rail{transition:none;scroll-behavior:auto}
}
</style>


<div class="od">

{{-- ================= HERO ================= --}}
<section class="hero" id="hero" aria-label="Explore Odisha">

    <div class="hero-media" aria-hidden="true">
        @foreach($slides as $i => $s)
            <div class="hero-slide {{ $i === 0 ? 'on' : '' }}">
                @if($s['type'] === 'video')
                    <video src="{{ $s['src'] }}" muted playsinline preload="{{ $i === 0 ? 'auto' : 'metadata' }}" @if(!empty($heroImgs[0])) poster="{{ $heroImgs[0] }}" @endif></video>
                @else
                    <img src="{{ $s['src'] }}" alt="" decoding="async" {{ $i === 0 ? 'fetchpriority=high' : 'loading=lazy' }} onerror="this.style.display='none'">
                @endif
            </div>
        @endforeach
    </div>

    <a class="side-tab" href="{{ $walks->count() ? '#deals' : $packagesUrl }}">{{ $walks->count() ? 'DEALS' : 'PACKAGES' }}</a>

    <div class="hero-in">
        <h1>Best travel destinations in Odisha</h1>
        <p class="hero-p">Temples, beaches, wildlife and hills. Pick a region and district, then book stays and experiences with Beyond Drive+.</p>

        <form class="hs" id="searchForm" action="{{ route('destinations') }}" method="GET" role="search">
            <!--<label>-->
            <!--    <span>Region</span>-->
            <!--    <select name="area" aria-label="Region">-->
            <!--        <option value="">All Regions</option>-->
            <!--        @foreach($areas as $a)-->
            <!--            <option value="{{ $a }}">{{ $a }}</option>-->
            <!--        @endforeach-->
            <!--    </select>-->
            <!--</label>-->
            <label>
                <span>District</span>
                <select name="district" aria-label="District">
                    <option value="">All Districts</option>
                    @foreach($districts as $dName => $dCount)
                        <option value="{{ $dName }}">{{ $dName }}@if($dCount) ({{ $dCount }})@endif</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Destination Type</span>
                <select name="destination_type" aria-label="Destination Type">
                    <option value="">All Types</option>
                    @foreach($destinationTypes as $t)
                        <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit">SEARCH</button>
        </form>

        @php $popularDistricts = collect($districts)->filter()->sortDesc()->take(5); @endphp
        <div class="hero-chips">
            @if($popularDistricts->count())<b>Popular</b>@endif
            @foreach($popularDistricts as $dName => $dCount)
                <a href="{{ route('destinations', ['district' => $dName]) }}">{{ $dName }}</a>
            @endforeach
        </div>
    </div>

    <button type="button" class="dive" id="dive">DIVE IN ↓</button>

    <div class="hero-ctl">
        @if(count($slides) > 1)<div class="hero-dots" id="heroDots"></div>@endif
        <button type="button" id="heroPause" aria-label="Pause slideshow">
            <svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
        </button>
        @if($heroVideo)
        <button type="button" id="heroMute" aria-label="Unmute video">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H2v6h4l5 4z" fill="currentColor"/><path id="muteX" d="M23 9l-6 6M17 9l6 6"/><path id="muteW" d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14" style="display:none"/></svg>
        </button>
        @endif
    </div>
</section>


{{-- ================= EXPLORE BY DISTRICT: 1 card per district ================= --}}
<section class="sec dc" id="districts" aria-labelledby="dcTitle">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <span class="eyebrow">30 districts, endless stories</span>
                <h2 id="dcTitle">Explore by District</h2>
                <i class="sec-bar"></i>
                <p>Choose a district to see all its destinations</p>
            </div>
            <a class="btn-out" href="{{ route('destinations') }}">All destinations →</a>
        </div>

        <div class="dc-grid {{ $districtCards->count() > 10 ? 'collapsed' : '' }}" id="dcGrid">
            @foreach($districtCards as $d)
                <article class="dc-card {{ $d['count'] ? '' : 'soon' }}">
                    <a class="dc-img" href="{{ route('destinations', ['district' => $d['name']]) }}" aria-label="{{ $d['name'] }} destinations">
                        <img src="{{ $d['image'] ?: $fallbackImg }}"
                             alt="{{ $d['name'] }} district, Odisha"
                             loading="lazy" decoding="async"
                             onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
                        <span class="dc-count">{{ $d['count'] ? $d['count'] . ($d['count'] === 1 ? ' place' : ' places') : 'Coming soon' }}</span>
                        <h3 class="dc-name">{{ $d['name'] }}</h3>
                    </a>
                    <div class="dc-tags">
                        @foreach($d['types'] as $t)<i>{{ $t }}</i>@endforeach
                    </div>
                    <a class="dc-btn" href="{{ route('destinations', ['district' => $d['name']]) }}">Destinations <b>→</b></a>
                </article>
            @endforeach
        </div>

        @if($districtCards->count() > 10)
        <div class="dc-more">
            <button type="button" id="dcToggle" data-all="Show all {{ $districtCards->count() }} districts" data-less="Show fewer districts">Show all {{ $districtCards->count() }} districts</button>
        </div>
        @endif
    </div>
</section>


{{-- ================= DESTINATION TYPE SLIDES (Temple, Heritage, Iconic ...) ================= --}}
@if($typeSections->count())
<section class="sec ty" id="types" aria-labelledby="tyTitle">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <span class="eyebrow">Culture, nature and heritage</span>
                <h2 id="tyTitle">Explore by Destination Type</h2>
                <i class="sec-bar"></i>
                <p>Temples, heritage, iconic places and more, all in one place</p>
            </div>
            <a class="btn-out" href="{{ route('destinations') }}">View all places →</a>
        </div>

        <nav class="ty-nav" aria-label="Jump to destination type">
            @foreach($typeSections as $sec)
                <a href="#type-{{ \Illuminate\Support\Str::slug($sec['name']) }}"><span>{{ $typeIcon($sec['name']) }}</span>{{ $sec['name'] }}</a>
            @endforeach
        </nav>

        @foreach($typeSections as $sec)
            @php $typeUrl = route('destinations', ['destination_type' => $sec['name']]); @endphp
            <div class="ty-row" id="type-{{ \Illuminate\Support\Str::slug($sec['name']) }}">
                <div class="ty-head">
                    <div class="ty-title">
                        <span class="ty-ico" aria-hidden="true">{{ $typeIcon($sec['name']) }}</span>
                        <div>
                            <h3>{{ $sec['name'] }}</h3>
                            <small>{{ $sec['count'] }} {{ $sec['count'] === 1 ? 'destination' : 'destinations' }}</small>
                        </div>
                    </div>
                    <div class="ty-tools">
                        <button type="button" class="ty-arr" data-dir="-1" aria-label="Previous {{ $sec['name'] }}">‹</button>
                        <button type="button" class="ty-arr" data-dir="1" aria-label="Next {{ $sec['name'] }}">›</button>
                        <a class="ty-all" href="{{ $typeUrl }}">{{ $sec['name'] }} →</a>
                    </div>
                </div>

                <div class="ty-rail">
                    @foreach($sec['places'] as $p)
                        <article class="tp">
                            <a class="tp-img" href="{{ route('destination.show', $p->id) }}" aria-label="{{ $p->name }}">
                                <img src="{{ $p->cover ?: $fallbackImg }}" alt="{{ $p->name }}{{ $p->city ? ', ' . $p->city : '' }}, Odisha" loading="lazy" decoding="async"
                                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
                                <span class="tp-badge">{{ $sec['name'] }}</span>
                                @if($p->off_pct >= 1)<span class="tp-off">{{ $p->off_pct }}% off</span>@endif
                            </a>
                            <div class="tp-body">
                                <h4>{{ $p->name }}</h4>
                                <small>📍 {{ collect([$p->city, $p->district])->filter()->unique()->implode(', ') ?: 'Odisha' }}</small>
                                
                                <a class="tp-btn" href="{{ route('destination.show', $p->id) }}">View Details</a>
                            </div>
                        </article>
                    @endforeach

                    @if($sec['count'] > $sec['places']->count())
                        <a class="tp-end" href="{{ $typeUrl }}">
                            <span>{{ $typeIcon($sec['name']) }}</span>
                            See all {{ $sec['count'] }} {{ $sec['name'] }}
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif


{{-- ================= DEALS / EXPERIENCES (3D coverflow) ================= --}}
@if($walks->count())
<section class="cf" id="deals" aria-labelledby="cfTitle">
    <div class="cf-bg" id="cfBg" aria-hidden="true"></div>
    <div class="wrap">
        <div class="sec-head">
            <div>
                <span class="eyebrow">Step into the stories of Odisha</span>
                <h2 id="cfTitle">Experiences &amp; Deals</h2>
                <i class="sec-bar"></i>
                <p>Thoughtfully curated experiences for travellers</p>
            </div>
            <a class="btn-out" href="{{ route('destinations') }}">View all →</a>
        </div>

        <div class="cf-stage" id="cfStage">
            @foreach($walks as $p)
                <a class="cf-item" href="{{ route('destination.show', $p->id) }}" data-img="{{ $p->cover ?: $fallbackImg }}">
                    <img src="{{ $p->cover ?: $fallbackImg }}" alt="{{ $p->name }}" loading="lazy" decoding="async" draggable="false">
                    @if($p->off_pct >= 1)<span class="cf-off">{{ $p->off_pct }}% off</span>@endif
                    <div class="cf-info">
                        <b>{{ $p->name }}</b>
                        <small>📍 {{ $p->city ?: 'Odisha' }}@if($p->time_taking) &nbsp;⏱ {{ $p->time_taking }}@endif</small>
                      
                        <span class="btn">Book now</span>
                    </div>
                </a>
            @endforeach
            <button type="button" class="cf-arrow prev" id="cfPrev" aria-label="Previous">‹</button>
            <button type="button" class="cf-arrow next" id="cfNext" aria-label="Next">›</button>
        </div>
    </div>
</section>
@endif


{{-- =====================================================================
     YAHAN PASTE KAREIN (apni purani file se, bina badlav ke):
       1. "odisha video gallery" ka <style> block (agar use kar rahe ho)
       2. "POSTCARDS FROM ODISHA" section + uska <style> + <script>
       3. "ODISHA TRAVEL DIARIES" section + uska <style> + <script>
     Ye teeno sections apne scope mein hain, isliye yahan paste karne se
     kuch nahi tootega.
     ===================================================================== --}}

</div>


<script>
document.addEventListener('DOMContentLoaded', function(){

    /* ===== search form: keep URL clean ===== */
    var form = document.getElementById('searchForm');
    if(form){
        form.addEventListener('submit', function(){
            var off = [];
            form.querySelectorAll('select').forEach(function(s){ if(!s.value){ s.disabled = true; off.push(s); } });
            setTimeout(function(){ off.forEach(function(s){ s.disabled = false; }); }, 400);
        });
        window.addEventListener('pageshow', function(){ form.querySelectorAll('select').forEach(function(s){ s.disabled = false; }); });
    }

    /* ===== HERO slideshow: video + photos ===== */
    (function(){
        var slides = [].slice.call(document.querySelectorAll('.hero-slide'));
        if(!slides.length) return;
        var dotBox = document.getElementById('heroDots');
        var pauseBtn = document.getElementById('heroPause');
        var muteBtn = document.getElementById('heroMute');
        var idx = 0, timer = null, paused = false, muted = true;
        if(window.matchMedia('(prefers-reduced-motion: reduce)').matches) paused = true;

        var dots = [];
        if(dotBox){ slides.forEach(function(_, i){ var d = document.createElement('i'); d.onclick = function(){ go(i); }; dotBox.appendChild(d); dots.push(d); }); }

        function sched(ms){
            clearTimeout(timer);
            if(!paused && slides.length > 1) timer = setTimeout(function(){ go(idx + 1); }, ms || 6000);
        }
        function go(n){
            clearTimeout(timer);
            var old = slides[idx].querySelector('video'); if(old) old.pause();
            slides[idx].classList.remove('on');
            idx = (n + slides.length) % slides.length;
            var s = slides[idx]; s.classList.add('on');
            dots.forEach(function(d, i){ d.classList.toggle('on', i === idx); });
            var v = s.querySelector('video');
            if(v){
                v.muted = muted; v.currentTime = 0; v.loop = slides.length === 1;
                v.onended = function(){ if(!paused) go(idx + 1); };
                v.onerror = function(){ if(slides.length > 1) go(idx + 1); };
                if(!paused) v.play().catch(function(){});
                sched(25000);
            } else sched(6000);
        }
        go(0);

        pauseBtn.addEventListener('click', function(){
            paused = !paused;
            pauseBtn.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
            pauseBtn.innerHTML = paused
                ? '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 4.5v15l13-7.5z"/></svg>'
                : '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';
            var v = slides[idx].querySelector('video');
            if(paused){ clearTimeout(timer); if(v) v.pause(); }
            else if(v){ v.play().catch(function(){}); sched(25000); }
            else sched(6000);
        });

        if(muteBtn){
            muteBtn.addEventListener('click', function(){
                muted = !muted;
                var v = slides[idx].querySelector('video'); if(v) v.muted = muted;
                document.getElementById('muteX').style.display = muted ? '' : 'none';
                document.getElementById('muteW').style.display = muted ? 'none' : '';
                muteBtn.setAttribute('aria-label', muted ? 'Unmute video' : 'Mute video');
            });
        }

        document.getElementById('dive').addEventListener('click', function(){
            document.getElementById('districts').scrollIntoView({ behavior:'smooth' });
        });
    })();

    /* ===== DISTRICTS: show all / fewer ===== */
    (function(){
        var grid = document.getElementById('dcGrid'), btn = document.getElementById('dcToggle');
        if(!grid || !btn) return;
        btn.addEventListener('click', function(){
            var closed = grid.classList.toggle('collapsed');
            btn.textContent = closed ? btn.getAttribute('data-all') : btn.getAttribute('data-less');
            if(closed) document.getElementById('districts').scrollIntoView({ behavior:'smooth' });
        });
    })();

    /* ===== DESTINATION TYPE rails: arrows ===== */
    document.querySelectorAll('.ty-row').forEach(function(row){
        var rail = row.querySelector('.ty-rail');
        var btns = [].slice.call(row.querySelectorAll('.ty-arr'));
        if(!rail || !btns.length) return;
        function upd(){
            btns[0].disabled = rail.scrollLeft <= 4;
            btns[1].disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 4;
        }
        btns.forEach(function(b){
            b.addEventListener('click', function(){
                rail.scrollBy({ left: parseInt(b.getAttribute('data-dir'), 10) * rail.clientWidth * .85, behavior:'smooth' });
            });
        });
        rail.addEventListener('scroll', upd, { passive:true });
        window.addEventListener('resize', upd);
        upd();
    });

    /* ===== COVERFLOW ===== */
    (function(){
        var stage = document.getElementById('cfStage'); if(!stage) return;
        var items = [].slice.call(stage.querySelectorAll('.cf-item'));
        var bg = document.getElementById('cfBg');
        var cur = Math.floor(items.length / 2), startX = null, moved = false;

        function layout(){
            var w = stage.clientWidth;
            var gap = w < 560 ? 95 : w < 900 ? 150 : 215;
            items.forEach(function(el, i){
                var d = i - cur, a = Math.abs(d);
                if(a > 3){ el.style.opacity = 0; el.style.pointerEvents = 'none'; el.style.transform = 'translateX(' + (d * gap) + 'px) scale(.5)'; return; }
                el.style.opacity = a > 2 && w < 560 ? 0 : 1;
                el.style.pointerEvents = '';
                el.style.zIndex = 10 - a;
                el.style.transform = 'translateX(' + (d * gap) + 'px) translateZ(' + (-a * 130) + 'px) rotateY(' + (-d * 26) + 'deg) scale(' + (1 - a * .06) + ')';
                el.classList.toggle('on', d === 0);
            });
            bg.style.backgroundImage = 'url("' + items[cur].getAttribute('data-img') + '")';
        }
        function go(n){ cur = Math.max(0, Math.min(items.length - 1, n)); layout(); }

        document.getElementById('cfPrev').addEventListener('click', function(){ go(cur - 1); });
        document.getElementById('cfNext').addEventListener('click', function(){ go(cur + 1); });
        items.forEach(function(el, i){
            el.addEventListener('click', function(e){
                if(moved || i !== cur){ e.preventDefault(); if(!moved) go(i); }
            });
        });
        stage.addEventListener('pointerdown', function(e){ startX = e.clientX; moved = false; });
        stage.addEventListener('pointerup', function(e){
            if(startX === null) return;
            var dx = e.clientX - startX; startX = null;
            if(Math.abs(dx) > 45){ moved = true; go(cur + (dx < 0 ? 1 : -1)); setTimeout(function(){ moved = false; }, 60); }
        });
        window.addEventListener('resize', layout);
        layout();
    })();
});
</script>

@endsection