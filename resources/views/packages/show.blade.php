@extends('layouts.app')

@section('title', $package->title . ' | Odisha Tour Package')

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($package->short_description ?: $package->description)), 155))

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1200&q=75';
    $imgs  = $package->image_urls ?: [$fallbackImg];
    $phone = $package->contact_no ?: config('odisha.phone', '+917205804011');
    $tel   = preg_replace('/[^0-9+]/', '', $phone);

    // WhatsApp share link (title + price + page url)
    $shareText = "Check out this Odisha tour package 🌴\n"
        . $package->title
        . ($package->price ? ' - ' . $package->price : '')
        . "\n" . url()->current();
    $waShare = 'https://wa.me/?text=' . rawurlencode($shareText);
@endphp

{{-- WhatsApp icon (defined once, reused everywhere) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="waIcon" viewBox="0 0 24 24">
        <path fill="currentColor" d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.8 9.8 0 0 1-1.5-5.1C2.1 6.5 6.5 2.1 12 2.1c2.6 0 5.1 1 6.9 2.9a9.7 9.7 0 0 1 2.9 6.9c0 5.4-4.4 9.8-9.8 9.8zm5.4-7.3c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1a8 8 0 0 1-2.4-1.5 8.8 8.8 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.4-.5.3-.5c.1-.2 0-.4 0-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.4s-1 1-1 2.4 1 2.8 1.2 3c.1.2 2.1 3.2 5.1 4.5 2.9 1.2 2.9.8 3.4.8.6-.1 1.7-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3z"/>
    </symbol>
</svg>

<style>
.ps{max-width:1200px;margin:36px auto;padding:0 20px;color:#1b140e}
.ps *{box-sizing:border-box}
.ps-crumb{font-size:13px;margin-bottom:16px}
.ps-crumb a{color:#06265d;text-decoration:none;font-weight:700}
.ps-layout{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:30px;align-items:start}

.ps-main{position:relative;aspect-ratio:16/10;border-radius:18px;overflow:hidden;background:#e9e4dc;box-shadow:0 10px 35px rgba(0,0,0,.1)}
.ps-main img{width:100%;height:100%;object-fit:cover;display:block}
.ps-thumbs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-top:10px}
.ps-thumb{aspect-ratio:4/3;border-radius:10px;overflow:hidden;border:2px solid transparent;cursor:pointer;background:#e9e4dc;padding:0}
.ps-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.ps-thumb.on{border-color:#f58220}

.ps-info{margin-top:22px}
.ps-tag{display:inline-block;color:#f58220;font-size:12px;font-weight:800;letter-spacing:.7px;text-transform:uppercase}
.ps-badge{display:inline-block;margin-left:8px;padding:4px 11px;border-radius:20px;background:#fff1e6;color:#f58220;font-size:11px;font-weight:800}
.ps-title{margin:8px 0 6px;color:#06265d;font-size:clamp(24px,4vw,36px);font-weight:800;line-height:1.15;overflow-wrap:anywhere}
.ps-route{margin:0 0 14px;font-size:15px;color:#555;font-weight:600;overflow-wrap:anywhere}

/* Share chip under title (visible on every screen) */
.ps-sharebar{display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin:4px 0 6px}
.ps-chip{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:9px 18px;border-radius:30px;background:#25d366;color:#fff;font-size:14px;font-weight:800;line-height:1.2;text-decoration:none;box-shadow:0 6px 16px rgba(37,211,102,.3);transition:.2s}
.ps-chip svg{width:20px;height:20px;flex:0 0 auto}
.ps-chip:hover{background:#1ebe5b;transform:translateY(-1px)}

.ps-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:16px 0}
.ps-fact{background:#fbf7f1;border:1px solid #eadfce;border-radius:12px;padding:12px 14px;min-width:0}
.ps-fact small{display:block;color:#888;font-size:11px;font-weight:700;margin-bottom:3px}
.ps-fact b{font-size:14px;color:#1b140e;overflow-wrap:anywhere}
.ps-fact a{color:#06265d;text-decoration:none}
.ps-h2{margin:26px 0 10px;color:#06265d;font-size:20px;font-weight:800}
.ps-text{font-size:15px;line-height:1.8;color:#444;white-space:pre-line;overflow-wrap:anywhere}

.ps-side{position:sticky;top:90px}
.ps-box{background:#fff;border-radius:18px;padding:22px;box-shadow:0 12px 40px rgba(0,0,0,.1);border:1px solid #f0e8dc}
.ps-old{display:block;color:#999;text-decoration:line-through;font-size:14px}
.ps-now{display:block;color:#d9610c;font-size:34px;font-weight:800;line-height:1.15}
.ps-note{display:block;color:#888;font-size:12.5px;margin-bottom:14px}

/* Book button */
.ps-book{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;min-height:52px;margin:4px 0 16px;padding:0 18px;border-radius:11px;background:#f58220;color:#fff;font-size:16px;font-weight:800;text-decoration:none;box-shadow:0 8px 20px rgba(245,130,32,.35);transition:.25s}
.ps-book:hover{background:#06265d;transform:translateY(-2px)}
.ps-or{display:flex;align-items:center;gap:10px;margin:2px 0 14px;color:#999;font-size:12px;font-weight:700}
.ps-or::before,.ps-or::after{content:"";flex:1;height:1px;background:#eee}

.ps-box h3{margin:6px 0 12px;color:#06265d;font-size:17px;font-weight:800}
.ps-f{display:flex;flex-direction:column;gap:5px;margin-bottom:12px;min-width:0}
.ps-f label{font-size:12px;font-weight:700;color:#333}
.ps-f input,.ps-f textarea{width:100%;border:1px solid #ddd;border-radius:9px;padding:11px 12px;font-size:14px;outline:none;font-family:inherit;background:#fff}
.ps-f input:focus,.ps-f textarea:focus{border-color:#25d366;box-shadow:0 0 0 3px rgba(37,211,102,.12)}
.ps-f textarea{min-height:80px;resize:vertical}
.ps-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.ps-wa{width:100%;display:flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:11px;background:#25d366;color:#fff;font-size:15px;font-weight:800;padding:14px;cursor:pointer;font-family:inherit;transition:.2s}
.ps-wa svg{width:20px;height:20px;flex:0 0 auto}
.ps-wa:hover{background:#1ebe5b}
.ps-call{display:block;text-align:center;margin-top:10px;padding:12px;border-radius:11px;background:#eef3fb;color:#06265d;font-weight:800;font-size:14px;text-decoration:none;overflow-wrap:anywhere}
.ps-call:hover{background:#06265d;color:#fff}

/* Share with WhatsApp (sidebar) */
.ps-share{display:flex;align-items:center;justify-content:center;gap:9px;width:100%;margin-top:10px;padding:12px 14px;border-radius:11px;border:2px solid #25d366;background:#fff;color:#128c4a;font-size:14px;font-weight:800;line-height:1.2;text-decoration:none;text-align:center;transition:.2s}
.ps-share svg{width:20px;height:20px;flex:0 0 auto}
.ps-share:hover{background:#25d366;color:#fff}

.ps-err{background:#fff0f0;border:1px solid #ffcccc;color:#c62828;padding:10px 12px;border-radius:9px;margin-bottom:12px;font-size:12.5px}
.ps-err ul{margin:0;padding-left:18px}

.ps-rel{margin-top:44px}
.ps-rel-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.ps-rc{display:block;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 8px 26px rgba(0,0,0,.08);text-decoration:none;color:inherit;transition:.25s}
.ps-rc:hover{transform:translateY(-4px)}
.ps-rc .im{aspect-ratio:4/3;background:#e9e4dc}
.ps-rc img{width:100%;height:100%;object-fit:cover;display:block}
.ps-rc .tx{padding:12px 14px}
.ps-rc b{display:block;color:#06265d;font-size:15px;margin-bottom:3px;overflow-wrap:anywhere}
.ps-rc span{color:#d9610c;font-weight:800;font-size:14px}

/* ===== SECTION ACCORDION ===== */
.ps-intro{font-size:15px;line-height:1.8;color:#444;margin:0 0 14px;overflow-wrap:anywhere}
.ps-acc{display:flex;flex-direction:column;gap:12px}
.ps-item{background:#fff;border:1px solid #eadfce;border-radius:14px;overflow:hidden;transition:.25s}
.ps-item.open{border-color:#f58220;box-shadow:0 10px 28px rgba(245,130,32,.15)}
.ps-head{width:100%;display:flex;align-items:center;gap:12px;padding:14px 16px;background:linear-gradient(90deg,#fff7ef,#fff);border:0;cursor:pointer;text-align:left;font-family:inherit}
.ps-item.open .ps-head{background:linear-gradient(90deg,#06265d,#0a3a86)}
.ps-day{flex:0 0 auto;min-width:58px;text-align:center;padding:7px 10px;border-radius:9px;background:#f58220;color:#fff;font-size:12px;font-weight:800;letter-spacing:.6px;text-transform:uppercase}
.ps-ico{flex:0 0 auto;width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#fff1e6;font-size:18px}
.ps-ht{flex:1;min-width:0}
.ps-ht b{display:block;color:#06265d;font-size:16px;font-weight:800;line-height:1.3;overflow-wrap:anywhere}
.ps-ht small{display:block;margin-top:2px;color:#d9610c;font-size:12.5px;font-weight:700;overflow-wrap:anywhere}
.ps-item.open .ps-ht b{color:#fff}
.ps-item.open .ps-ht small{color:#ffd6b0}
.ps-arr{flex:0 0 auto;width:30px;height:30px;border-radius:50%;background:#f58220;color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;transition:transform .3s}
.ps-item.open .ps-arr{transform:rotate(180deg)}
.ps-panel{display:grid;grid-template-rows:0fr;transition:grid-template-rows .35s ease}
.ps-item.open .ps-panel{grid-template-rows:1fr}
.ps-panel>div{overflow:hidden}
.ps-body{padding:6px 18px 18px;font-size:15px;line-height:1.75;color:#444;overflow-wrap:anywhere}
.ps-body p{margin:10px 0 0}
.ps-step{display:flex;align-items:center;gap:10px;margin:18px 0 4px;padding:10px 12px;border-left:4px solid #f58220;background:#fff3e8;border-radius:0 10px 10px 0;color:#06265d;font-size:15.5px;font-weight:800;line-height:1.3}
.ps-step span{flex:0 0 auto;width:26px;height:26px;border-radius:50%;background:#f58220;color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px}
.ps-lbl{font-weight:800;color:#06265d}
.ps-ul{margin:10px 0 0;padding:0;list-style:none}
.ps-ul li{position:relative;padding:6px 0 6px 26px;border-bottom:1px dashed #eee}
.ps-ul li:last-child{border-bottom:0}
.ps-ul li::before{content:"✔";position:absolute;left:0;top:6px;color:#f58220;font-weight:800}

/* ===== TERMS CHECKBOX ===== */
.ps-terms{margin:4px 0 12px;padding:12px 14px;background:#fbf7f1;border:1px solid #eadfce;border-radius:11px}
.ps-chk{display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13.5px;line-height:1.5;color:#333}
.ps-chk input{flex:0 0 auto;width:20px;height:20px;margin:1px 0 0;accent-color:#f58220;cursor:pointer}
.ps-chk a{color:#06265d;font-weight:800;text-decoration:underline}
.ps-twarn{display:none;margin-top:10px;padding:9px 11px;border-radius:8px;background:#fff0f0;border:1px solid #ffcccc;color:#c62828;font-size:12.5px;font-weight:700;line-height:1.4}
.ps-twarn.show{display:block}
.ps-terms.shake{animation:psShake .4s}
@keyframes psShake{0%,100%{transform:translateX(0)}25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}

/* locked buttons (until terms ticked) */
.ps-lock.is-locked{opacity:.55;cursor:not-allowed;box-shadow:none;filter:grayscale(.3)}
.ps-book.is-locked:hover,.ps-bar a.ps-bk.is-locked:hover{transform:none;background:#f58220}
.ps-wa.is-locked:hover{background:#25d366}

/* mobile sticky bar (hidden on desktop) */
.ps-bar{display:none}

.ps a:focus-visible,.ps button:focus-visible,.ps-bar a:focus-visible{outline:3px solid #06265d;outline-offset:2px}

/* ===== TABLET ===== */
@media(max-width:960px){
    .ps-layout{grid-template-columns:minmax(0,1fr)}
    .ps-side{position:static}
    .ps-rel-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}

/* ===== MOBILE ===== */
@media(max-width:560px){
    .ps{margin:22px auto;padding:0 14px 96px}
    .ps-facts{grid-template-columns:minmax(0,1fr)}
    .ps-row{grid-template-columns:minmax(0,1fr)}
    .ps-rel-grid{grid-template-columns:minmax(0,1fr)}
    .ps-box{padding:18px}
    .ps-now{font-size:30px}
    .ps-thumbs{gap:8px}
    .ps-main{border-radius:14px}

    /* share chip becomes full width on phones */
    .ps-chip{width:100%}

    .ps-head{padding:12px;gap:10px}
    .ps-ht b{font-size:14.5px}
    .ps-day{min-width:50px;padding:6px 8px;font-size:11px}
    .ps-ico{width:34px;height:34px}
    .ps-body{padding:4px 12px 14px;font-size:14.5px}
    .ps-step{font-size:14.5px;padding:9px 10px}

    /* sticky bottom bar: price | WhatsApp icon | Book now */
    .ps-bar{
        display:flex;position:fixed;left:0;right:0;bottom:0;z-index:900;
        align-items:center;justify-content:space-between;gap:10px;
        padding:10px 14px calc(10px + env(safe-area-inset-bottom,0px));
        background:#fff;border-top:1px solid #eee;box-shadow:0 -6px 20px rgba(0,0,0,.1)
    }
    .ps-bar .ps-pr{flex:1 1 auto;min-width:0}
    .ps-bar small{display:block;color:#888;font-size:11px}
    .ps-bar b{display:block;color:#d9610c;font-size:19px;font-weight:800;line-height:1.1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .ps-bar a{display:flex;align-items:center;justify-content:center;min-height:46px;border-radius:10px;color:#fff;font-size:14px;font-weight:800;text-decoration:none;text-align:center}
    .ps-bar a.ps-sh{flex:0 0 46px;width:46px;background:#25d366;box-shadow:0 4px 12px rgba(37,211,102,.35)}
    .ps-bar a.ps-sh svg{width:24px;height:24px}
    .ps-bar a.ps-bk{flex:0 0 auto;min-width:112px;padding:0 18px;background:#f58220}
}

/* very small phones */
@media(max-width:360px){
    .ps-bar{gap:8px;padding-left:10px;padding-right:10px}
    .ps-bar b{font-size:17px}
    .ps-bar a.ps-bk{min-width:92px;padding:0 12px;font-size:13px}
    .ps-badge{margin-left:0;margin-top:6px}
}

@media(prefers-reduced-motion:reduce){
    .ps *,.ps-bar *{transition:none!important;animation:none!important}
}
</style>

<div class="ps">

    <div class="ps-crumb"><a href="{{ route('packages') }}">← All Packages</a></div>

    <div class="ps-layout">

        {{-- LEFT: gallery + details --}}
        <div>

            <div class="ps-main">
                <img id="psMain" src="{{ $imgs[0] }}" alt="{{ $package->title }}"
                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
            </div>

            @if(count($imgs) > 1)
                <div class="ps-thumbs">
                    @foreach($imgs as $n => $src)
                        <button type="button" class="ps-thumb {{ $n === 0 ? 'on' : '' }}" data-src="{{ $src }}" aria-label="Image {{ $n + 1 }}">
                            <img src="{{ $src }}" alt="{{ $package->title }} {{ $n + 1 }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="ps-info">
                @if($package->tag_label)<span class="ps-tag">{{ $package->tag_label }}</span>@endif
                <span class="ps-badge">{{ $package->package_type }}</span>

                <h1 class="ps-title">{{ $package->title }}</h1>

                @if($package->route_text)<p class="ps-route">{{ $package->route_text }}</p>@endif

                {{-- SHARE WITH WHATSAPP (icon + text) --}}
                <div class="ps-sharebar">
                    <a class="ps-chip" href="{{ $waShare }}" target="_blank" rel="noopener noreferrer" aria-label="Share this package with WhatsApp">
                        <svg aria-hidden="true"><use href="#waIcon"></use></svg>
                        Share with WhatsApp
                    </a>
                </div>

                <div class="ps-facts">
                    @if($package->duration)
                        <div class="ps-fact"><small>DURATION</small><b>◷ {{ $package->duration }}</b></div>
                    @endif
                    @if($package->location)
                        <div class="ps-fact"><small>LOCATION</small><b>📍 {{ $package->location }}</b></div>
                    @endif
                    @if($package->area)
                        <div class="ps-fact"><small>AREA</small><b>{{ $package->area }}</b></div>
                    @endif
                    @if($package->district)
                        <div class="ps-fact"><small>DISTRICT</small><b>{{ $package->district }}</b></div>
                    @endif
                    <div class="ps-fact"><small>PHONE</small><b><a href="tel:{{ $tel }}">📞 {{ $phone }}</a></b></div>
                    <div class="ps-fact"><small>PACKAGE TYPE</small><b>{{ $package->package_type }}</b></div>
                </div>

                @if($package->short_description)
                    <h2 class="ps-h2">Overview</h2>
                    <p class="ps-text">{{ $package->short_description }}</p>
                @endif

                {{-- PACKAGE DETAILS: section-wise accordion --}}
                @if($package->description)
                @php
                    $sections = []; $intro = []; $cur = null;
                    foreach (preg_split('/\r\n|\r|\n/', (string) $package->description) as $line) {
                        $t = trim($line);
                        $clean = trim(ltrim($t, '# '));
                        $isDayLine = (bool) preg_match('/^DAY\s*\d+/iu', $clean);
                        $isHead = $clean !== '' && ($isDayLine || (
                            mb_strtoupper($clean) === $clean
                            && preg_match('/\p{L}{3,}/u', $clean)
                            && mb_strlen($clean) <= 100
                            && !preg_match('/^\d+[\.\)]/', $clean)
                            && !preg_match('/^[-•*]/u', $t)
                        ));
                        if ($isHead) {
                            if ($cur) $sections[] = $cur;
                            $cur = ['head' => $clean, 'sub' => null, 'lines' => []];
                            continue;
                        }
                        if ($t === '') continue;
                        if ($cur === null) { $intro[] = $t; continue; }
                        if ($cur['sub'] === null && empty($cur['lines']) && preg_match('/^DAY\s*\d+/iu', $cur['head'])) {
                            $cur['sub'] = $t; continue;
                        }
                        $cur['lines'][] = $t;
                    }
                    if ($cur) $sections[] = $cur;

                    $renderBody = function (array $lines) {
                        $h = ''; $ul = false;
                        foreach ($lines as $l) {
                            if (preg_match('/^[-•*]\s+(.*)$/u', $l, $m)) {
                                if (!$ul) { $h .= '<ul class="ps-ul">'; $ul = true; }
                                $h .= '<li>' . e($m[1]) . '</li>';
                                continue;
                            }
                            if ($ul) { $h .= '</ul>'; $ul = false; }
                            if (preg_match('/^(\d+)[\.\)]\s+(.*)$/u', $l, $m)) {
                                $h .= '<h4 class="ps-step"><span>' . e($m[1]) . '</span>' . e($m[2]) . '</h4>';
                            } elseif (preg_match('/^([^:]{2,40}):\s*(.*)$/u', $l, $m)) {
                                $h .= '<p><span class="ps-lbl">' . e($m[1]) . ':</span> ' . e($m[2]) . '</p>';
                            } else {
                                $h .= '<p>' . e($l) . '</p>';
                            }
                        }
                        if ($ul) $h .= '</ul>';
                        return $h;
                    };

                    $iconFor = function ($title) {
                        $t = mb_strtolower($title);
                        return match (true) {
                            str_contains($t, 'include')   => '✅',
                            str_contains($t, 'exclude')   => '❌',
                            str_contains($t, 'accommod')  => '🏨',
                            str_contains($t, 'important') => 'ℹ️',
                            str_contains($t, 'book')      => '📞',
                            default                       => '🧭',
                        };
                    };
                @endphp

                <h2 class="ps-h2">Package Details</h2>

                @if(count($sections) >= 1)
                    @if(count($intro))
                        <p class="ps-intro">{{ implode(' ', $intro) }}</p>
                    @endif

                    <div class="ps-acc" id="psAcc">
                        @foreach($sections as $i => $s)
                            @php
                                $isDay = preg_match('/^DAY\s*(\d+)\s*[–—\-:]?\s*(.*)$/iu', $s['head'], $dm);
                                $title = $isDay ? ($dm[2] !== '' ? $dm[2] : $s['head']) : $s['head'];
                                $title = mb_convert_case(mb_strtolower($title), MB_CASE_TITLE);
                            @endphp
                            <div class="ps-item {{ $i === 0 ? 'open' : '' }}">
                                <button type="button" class="ps-head" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                    @if($isDay)
                                        <span class="ps-day">Day {{ $dm[1] }}</span>
                                    @else
                                        <span class="ps-ico">{{ $iconFor($s['head']) }}</span>
                                    @endif
                                    <span class="ps-ht">
                                        <b>{{ $title }}</b>
                                        @if($s['sub'])<small>{{ $s['sub'] }}</small>@endif
                                    </span>
                                    <span class="ps-arr">▼</span>
                                </button>
                                <div class="ps-panel"><div><div class="ps-body">{!! $renderBody($s['lines']) !!}</div></div></div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="ps-text">{{ $package->description }}</div>
                @endif
                @endif
            </div>

        </div>

        {{-- RIGHT: price + terms + BOOK + WhatsApp enquiry + share --}}
        <aside class="ps-side">
            <div class="ps-box">

                @if($package->price)
                    @if($package->old_price)<span class="ps-old">{{ $package->old_price }}</span>@endif
                    <span class="ps-now">{{ $package->price }}</span>
                    @if($package->price_note)<span class="ps-note">{{ $package->price_note }}</span>@endif
                @endif

                {{-- TERMS CHECKBOX (controls Book Now + WhatsApp enquiry) --}}
                <div class="ps-terms" id="psTerms">
                    <label class="ps-chk">
                        <input type="checkbox" id="psAgree">
                        <span>I have read and agree to the
                            <a href="{{ url('/terms') }}" target="_blank" rel="noopener">Terms &amp; Conditions</a>
                        </span>
                    </label>
                    <div class="ps-twarn" id="psTermsWarn" role="alert">
                        Please read the Terms &amp; Conditions, then tick the checkbox.
                    </div>
                </div>

                <a class="ps-book ps-lock is-locked" aria-disabled="true" href="{{ route('packages.book', $package) }}">Book this now →</a>

                <div class="ps-or">or get details on WhatsApp</div>

                @if($errors->any())
                    <div class="ps-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form id="psForm" method="POST" action="{{ route('packages.enquiry', $package) }}">
                    @csrf

                    <div class="ps-f">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Full name">
                    </div>

                    <div class="ps-f">
                        <label for="phone">Your Phone *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="20" placeholder="+91 XXXXX XXXXX">
                    </div>

                    <div class="ps-row">
                        <div class="ps-f">
                            <label for="travel_date">Travel Date</label>
                            <input type="date" id="travel_date" name="travel_date" value="{{ old('travel_date') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="ps-f">
                            <label for="persons">Persons</label>
                            <input type="number" id="persons" name="persons" value="{{ old('persons') }}" min="1" max="100" placeholder="2">
                        </div>
                    </div>

                    <div class="ps-f">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" maxlength="500" placeholder="Koi special request...">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="ps-wa ps-lock is-locked" aria-disabled="true">
                        <svg aria-hidden="true"><use href="#waIcon"></use></svg>
                        Send on WhatsApp
                    </button>
                </form>

                <a class="ps-call" href="tel:{{ $tel }}">📞 Call {{ $phone }}</a>

                {{-- SHARE WITH WHATSAPP (no terms lock: sharing is not booking) --}}
                <a class="ps-share" href="{{ $waShare }}" target="_blank" rel="noopener noreferrer">
                    <svg aria-hidden="true"><use href="#waIcon"></use></svg>
                    Share with WhatsApp
                </a>

            </div>
        </aside>

    </div>

    {{-- RELATED --}}
    @if($related->count())
        <section class="ps-rel">
            <h2 class="ps-h2">More {{ $package->package_type }} packages</h2>
            <div class="ps-rel-grid">
                @foreach($related as $r)
                    <a class="ps-rc" href="{{ route('packages.show', $r) }}">
                        <div class="im"><img src="{{ $r->cover ?: $fallbackImg }}" alt="{{ $r->title }}" loading="lazy"></div>
                        <div class="tx">
                            <b>{{ $r->title }}</b>
                            @if($r->price)<span>{{ $r->price }}</span>@endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>

{{-- MOBILE STICKY BAR: price | WhatsApp share icon | Book now --}}
<div class="ps-bar">
    <div class="ps-pr">
        <small>Price</small>
        <b>{{ $package->price ?: 'On request' }}</b>
    </div>
    <a class="ps-sh" href="{{ $waShare }}" target="_blank" rel="noopener noreferrer" aria-label="Share with WhatsApp">
        <svg aria-hidden="true"><use href="#waIcon"></use></svg>
    </a>
    <a class="ps-bk ps-lock is-locked" aria-disabled="true" href="{{ route('packages.book', $package) }}">Book now</a>
</div>

<script>
(function(){
    var main = document.getElementById('psMain');
    document.querySelectorAll('.ps-thumb').forEach(function(t){
        t.addEventListener('click', function(){
            main.src = t.dataset.src;
            document.querySelectorAll('.ps-thumb').forEach(function(x){ x.classList.toggle('on', x === t); });
        });
    });

    // Accordion: one row open at a time
    document.querySelectorAll('.ps-head').forEach(function(btn){
        btn.addEventListener('click', function(){
            var item = btn.parentElement;
            var willOpen = !item.classList.contains('open');
            document.querySelectorAll('.ps-item').forEach(function(i){
                i.classList.remove('open');
                i.querySelector('.ps-head').setAttribute('aria-expanded','false');
            });
            if (willOpen) {
                item.classList.add('open');
                btn.setAttribute('aria-expanded','true');
                setTimeout(function(){
                    var r = item.getBoundingClientRect();
                    if (r.top < 0) window.scrollTo({top: r.top + window.scrollY - 80, behavior:'smooth'});
                }, 50);
            }
        });
    });

    // ===== Terms gate (Book Now + WhatsApp enquiry) =====
    var agree = document.getElementById('psAgree');
    var warn  = document.getElementById('psTermsWarn');
    var box   = document.getElementById('psTerms');
    var form  = document.getElementById('psForm');

    function syncLock(){
        var ok = agree.checked;
        document.querySelectorAll('.ps-lock').forEach(function(b){
            b.classList.toggle('is-locked', !ok);
            b.setAttribute('aria-disabled', ok ? 'false' : 'true');
        });
        if (ok) warn.classList.remove('show');
    }

    function blockIfNotAgreed(e){
        if (agree.checked) return;
        e.preventDefault();
        warn.classList.add('show');
        box.classList.remove('shake'); void box.offsetWidth; box.classList.add('shake');
        box.scrollIntoView({behavior:'smooth', block:'center'});
    }

    agree.addEventListener('change', syncLock);
    document.querySelectorAll('a.ps-lock').forEach(function(a){ a.addEventListener('click', blockIfNotAgreed); });
    form.addEventListener('submit', blockIfNotAgreed);
    syncLock();
})();
</script>

@endsection