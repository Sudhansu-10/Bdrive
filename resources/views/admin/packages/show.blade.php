@extends('layouts.app')

@section('title', $package->title . ' | Odisha Tour Package')

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($package->short_description ?: $package->description)), 155))

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1200&q=75';
    $imgs  = $package->image_urls ?: [$fallbackImg];
    $phone = $package->contact_no ?: config('odisha.phone', '+917077689719');
    $tel   = preg_replace('/[^0-9+]/', '', $phone);
@endphp

<style>
.ps{max-width:1200px;margin:36px auto;padding:0 20px;color:#1b140e}
.ps *{box-sizing:border-box}
.ps-crumb{font-size:13px;margin-bottom:16px}
.ps-crumb a{color:#06265d;text-decoration:none;font-weight:700}
.ps-layout{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:30px;align-items:start}

.ps-main{position:relative;aspect-ratio:16/10;border-radius:18px;overflow:hidden;background:#e9e4dc;box-shadow:0 10px 35px rgba(0,0,0,.1)}
.ps-main img{width:100%;height:100%;object-fit:cover}
.ps-thumbs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-top:10px}
.ps-thumb{aspect-ratio:4/3;border-radius:10px;overflow:hidden;border:2px solid transparent;cursor:pointer;background:#e9e4dc;padding:0}
.ps-thumb img{width:100%;height:100%;object-fit:cover}
.ps-thumb.on{border-color:#f58220}

.ps-info{margin-top:22px}
.ps-tag{display:inline-block;color:#f58220;font-size:12px;font-weight:800;letter-spacing:.7px;text-transform:uppercase}
.ps-badge{display:inline-block;margin-left:8px;padding:4px 11px;border-radius:20px;background:#fff1e6;color:#f58220;font-size:11px;font-weight:800}
.ps-title{margin:8px 0 6px;color:#06265d;font-size:clamp(26px,4vw,36px);font-weight:800;line-height:1.15}
.ps-route{margin:0 0 14px;font-size:15px;color:#555;font-weight:600}
.ps-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:16px 0}
.ps-fact{background:#fbf7f1;border:1px solid #eadfce;border-radius:12px;padding:12px 14px}
.ps-fact small{display:block;color:#888;font-size:11px;font-weight:700;margin-bottom:3px}
.ps-fact b{font-size:14px;color:#1b140e;overflow-wrap:anywhere}
.ps-fact a{color:#06265d;text-decoration:none}
.ps-h2{margin:26px 0 10px;color:#06265d;font-size:20px;font-weight:800}
.ps-text{font-size:15px;line-height:1.8;color:#444;white-space:pre-line}

.ps-side{position:sticky;top:90px}
.ps-box{background:#fff;border-radius:18px;padding:22px;box-shadow:0 12px 40px rgba(0,0,0,.1);border:1px solid #f0e8dc}
.ps-old{display:block;color:#999;text-decoration:line-through;font-size:14px}
.ps-now{display:block;color:#d9610c;font-size:34px;font-weight:800;line-height:1.15}
.ps-note{display:block;color:#888;font-size:12.5px;margin-bottom:16px}
.ps-box h3{margin:6px 0 12px;color:#06265d;font-size:17px;font-weight:800}
.ps-f{display:flex;flex-direction:column;gap:5px;margin-bottom:12px}
.ps-f label{font-size:12px;font-weight:700;color:#333}
.ps-f input,.ps-f textarea{width:100%;border:1px solid #ddd;border-radius:9px;padding:11px 12px;font-size:14px;outline:none;font-family:inherit}
.ps-f input:focus,.ps-f textarea:focus{border-color:#25d366;box-shadow:0 0 0 3px rgba(37,211,102,.12)}
.ps-f textarea{min-height:80px;resize:vertical}
.ps-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.ps-wa{width:100%;display:flex;align-items:center;justify-content:center;gap:9px;border:0;border-radius:11px;background:#25d366;color:#fff;font-size:15px;font-weight:800;padding:14px;cursor:pointer;font-family:inherit;transition:.2s}
.ps-wa:hover{background:#1ebe5b}
.ps-call{display:block;text-align:center;margin-top:10px;padding:12px;border-radius:11px;background:#eef3fb;color:#06265d;font-weight:800;font-size:14px;text-decoration:none}
.ps-call:hover{background:#06265d;color:#fff}
.ps-err{background:#fff0f0;border:1px solid #ffcccc;color:#c62828;padding:10px 12px;border-radius:9px;margin-bottom:12px;font-size:12.5px}
.ps-err ul{margin:0;padding-left:18px}

.ps-rel{margin-top:44px}
.ps-rel-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.ps-rc{display:block;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 8px 26px rgba(0,0,0,.08);text-decoration:none;color:inherit;transition:.25s}
.ps-rc:hover{transform:translateY(-4px)}
.ps-rc .im{aspect-ratio:4/3;background:#e9e4dc}
.ps-rc img{width:100%;height:100%;object-fit:cover}
.ps-rc .tx{padding:12px 14px}
.ps-rc b{display:block;color:#06265d;font-size:15px;margin-bottom:3px}
.ps-rc span{color:#d9610c;font-weight:800;font-size:14px}

@media(max-width:960px){
    .ps-layout{grid-template-columns:minmax(0,1fr)}
    .ps-side{position:static}
    .ps-rel-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:560px){
    .ps{margin:22px auto;padding:0 14px}
    .ps-facts{grid-template-columns:minmax(0,1fr)}
    .ps-row{grid-template-columns:minmax(0,1fr)}
    .ps-rel-grid{grid-template-columns:minmax(0,1fr)}
    .ps-box{padding:18px}
    .ps-now{font-size:30px}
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

                @if($package->description)
                    <h2 class="ps-h2">Package Details</h2>
                    <div class="ps-text">{{ $package->description }}</div>
                @endif
            </div>

        </div>

        {{-- RIGHT: price + WhatsApp enquiry --}}
        <aside class="ps-side">
            <div class="ps-box">

                @if($package->price)
                    @if($package->old_price)<span class="ps-old">{{ $package->old_price }}</span>@endif
                    <span class="ps-now">{{ $package->price }}</span>
                    @if($package->price_note)<span class="ps-note">{{ $package->price_note }}</span>@endif
                @endif

                <h3>Get details on WhatsApp</h3>

                @if($errors->any())
                    <div class="ps-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ route('packages.enquiry', $package) }}">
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

                    <button type="submit" class="ps-wa">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.5 4.1 1.6 5.9L0 24l6.4-1.7a11.9 11.9 0 0 0 5.6 1.4c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.4-8.3zM12 21.7c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4a9.8 9.8 0 0 1-1.5-5.1C2.1 6.5 6.5 2.1 12 2.1c2.6 0 5.1 1 6.9 2.9a9.7 9.7 0 0 1 2.9 6.9c0 5.4-4.4 9.8-9.8 9.8zm5.4-7.3c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1a8 8 0 0 1-2.4-1.5 8.8 8.8 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.4-.5.3-.5c.1-.2 0-.4 0-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5h-.5c-.2 0-.5.1-.7.4s-1 1-1 2.4 1 2.8 1.2 3c.1.2 2.1 3.2 5.1 4.5 2.9 1.2 2.9.8 3.4.8.6-.1 1.7-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3z"/></svg>
                        Send on WhatsApp
                    </button>
                </form>

                <a class="ps-call" href="tel:{{ $tel }}">📞 Call {{ $phone }}</a>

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

<script>
(function(){
    var main = document.getElementById('psMain');
    document.querySelectorAll('.ps-thumb').forEach(function(t){
        t.addEventListener('click', function(){
            main.src = t.dataset.src;
            document.querySelectorAll('.ps-thumb').forEach(function(x){ x.classList.toggle('on', x === t); });
        });
    });
})();
</script>

@endsection