@extends('layouts.app')

@section('title', 'Odisha Tour Packages | Beyond Drive+')

@section('meta_description', 'Browse Odisha tour packages for temples, heritage, beaches and more. View details and enquire on WhatsApp with Beyond Drive+.')

@section('content')

@php
    $fallbackImg = 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=900&q=75';
    $packages->appends(request()->query());
    $cur  = $packages->currentPage();
    $last = $packages->lastPage();
    $from = max(1, $cur - 1);
    $to   = min($last, $cur + 1);
    $hasFilter = request()->filled('q') || request()->filled('district') || request()->filled('package_type');
@endphp

<style>
.pk{max-width:1250px;margin:0 auto;padding:0 20px 60px;color:#1b140e}
.pk *{box-sizing:border-box}

/* ===== HERO ===== */
.pk-hero{margin:28px 0 0;padding:34px 30px;border-radius:22px;background:linear-gradient(120deg,#06265d 0%,#0a3a86 60%,#f58220 160%);color:#fff;position:relative;overflow:hidden}
.pk-hero::after{content:"";position:absolute;right:-60px;top:-60px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.07)}
.pk-hero::before{content:"";position:absolute;right:90px;bottom:-90px;width:200px;height:200px;border-radius:50%;background:rgba(245,130,32,.25)}
.pk-kicker{display:inline-block;padding:5px 12px;border-radius:20px;background:rgba(255,255,255,.15);font-size:11px;font-weight:800;letter-spacing:.8px;text-transform:uppercase}
.pk-title{position:relative;z-index:1;margin:12px 0 6px;font-size:clamp(24px,4.4vw,38px);font-weight:800;line-height:1.15;color:#fff}
.pk-count-line{position:relative;z-index:1;margin:0;color:#dbe6fa;font-size:14.5px}
.pk-count-line b{color:#ffb26b}

/* ===== FILTER ===== */
.pk-filter{position:relative;z-index:2;margin:-22px 16px 28px;background:#fff;border-radius:16px;padding:16px 18px;box-shadow:0 14px 40px rgba(6,38,93,.13);border:1px solid #f0e8dc}
.pk-types{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.pk-type{padding:8px 15px;border-radius:30px;border:1px solid #e6dfd3;background:#fbf8f3;color:#333;font-size:13px;font-weight:700;text-decoration:none;transition:.2s;white-space:nowrap}
.pk-type:hover{border-color:#f58220;color:#f58220;background:#fff}
.pk-type.on{background:#f58220;border-color:#f58220;color:#fff;box-shadow:0 6px 14px rgba(245,130,32,.3)}
.pk-form{display:grid;grid-template-columns:2fr 1fr auto auto;gap:10px}
.pk-form input,.pk-form select{width:100%;height:46px;border:1px solid #ddd;border-radius:10px;padding:0 14px;font-size:14px;background:#fff;outline:none;font-family:inherit;transition:.2s}
.pk-form input:focus,.pk-form select:focus{border-color:#f58220;box-shadow:0 0 0 3px rgba(245,130,32,.14)}
.pk-go,.pk-reset{height:46px;display:flex;align-items:center;justify-content:center;padding:0 24px;border-radius:10px;font-weight:800;font-size:14px;text-decoration:none;font-family:inherit;transition:.2s}
.pk-go{background:#f58220;color:#fff;border:0;cursor:pointer}
.pk-go:hover{background:#06265d}
.pk-reset{background:#eef1f6;color:#333}
.pk-reset:hover{background:#dde3ee}

/* ===== GRID & CARD ===== */
.pk-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:26px}
.pk-card{display:flex;flex-direction:column;background:#fff;border-radius:20px;overflow:hidden;border:1px solid #f0e8dc;box-shadow:0 8px 26px rgba(0,0,0,.07);transition:transform .3s,box-shadow .3s}
.pk-card:hover{transform:translateY(-6px);box-shadow:0 20px 44px rgba(6,38,93,.16)}

/* ===== SLIDER ===== */
.pk-slider{position:relative;aspect-ratio:4/3;background:#e9e4dc;overflow:hidden;touch-action:pan-y;user-select:none}
.pk-slider::after{content:"";position:absolute;left:0;right:0;bottom:0;height:45%;background:linear-gradient(to top,rgba(0,0,0,.45),transparent);z-index:1;pointer-events:none}
.pk-slide{position:absolute;inset:0;opacity:0;transform:scale(1.04);transition:opacity .55s,transform .8s}
.pk-slide.on{opacity:1;transform:scale(1)}
.pk-slide img{width:100%;height:100%;object-fit:cover;display:block;pointer-events:none}
.pk-badge{position:absolute;left:12px;top:12px;z-index:3;padding:6px 13px;border-radius:20px;background:#f58220;color:#fff;font-size:11px;font-weight:800;letter-spacing:.3px;box-shadow:0 4px 12px rgba(0,0,0,.25)}
.pk-count{position:absolute;right:12px;top:12px;z-index:3;padding:5px 11px;border-radius:20px;background:rgba(0,0,0,.55);backdrop-filter:blur(4px);color:#fff;font-size:11px;font-weight:700}

/* arrows < > */
.pk-arrow{position:absolute;top:50%;z-index:4;width:38px;height:38px;margin-top:-19px;padding:0;border:0;border-radius:50%;background:rgba(255,255,255,.95);color:#06265d;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.28);opacity:0;transition:opacity .25s,background .2s,color .2s,transform .2s}
.pk-arrow svg{width:18px;height:18px;display:block}
.pk-arrow.prev{left:10px;transform:translateX(-6px)}
.pk-arrow.next{right:10px;transform:translateX(6px)}
.pk-slider:hover .pk-arrow{opacity:1;transform:translateX(0)}
.pk-arrow:hover{background:#f58220;color:#fff}
.pk-arrow:focus-visible{opacity:1;outline:3px solid #f58220;outline-offset:2px}

/* dots */
.pk-dots{position:absolute;left:0;right:0;bottom:11px;z-index:3;display:flex;justify-content:center;gap:6px}
.pk-dot{width:7px;height:7px;padding:0;border:0;border-radius:10px;background:rgba(255,255,255,.55);cursor:pointer;transition:.3s}
.pk-dot.on{width:20px;background:#f58220}

/* ===== BODY ===== */
.pk-body{display:flex;flex-direction:column;flex:1;padding:18px 20px 20px;gap:7px}
.pk-tag{color:#f58220;font-size:11px;font-weight:800;letter-spacing:.7px;text-transform:uppercase}
.pk-name{margin:0;color:#06265d;font-size:20px;font-weight:800;line-height:1.28;overflow-wrap:anywhere}
.pk-route{margin:0;font-size:13px;color:#555;font-weight:600;overflow-wrap:anywhere}
.pk-meta{display:flex;flex-wrap:wrap;gap:6px;margin-top:2px}
.pk-chip{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:8px;background:#fbf7f1;border:1px solid #eadfce;color:#555;font-size:12px;font-weight:700}
.pk-desc{margin:4px 0 0;font-size:13.5px;line-height:1.65;color:#5a5a5a;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}

.pk-foot{margin-top:auto;padding-top:14px;display:flex;align-items:flex-end;justify-content:space-between;gap:12px;border-top:1px dashed #eadfce}
.pk-price{min-width:0}
.pk-old{display:block;color:#999;text-decoration:line-through;font-size:13px}
.pk-now{display:block;color:#d9610c;font-size:26px;font-weight:800;line-height:1.15}
.pk-note{display:block;color:#888;font-size:11.5px}
.pk-req{color:#06265d;font-weight:800;font-size:15px}
.pk-more{flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:12px 18px;border-radius:11px;background:#06265d;color:#fff;font-size:14px;font-weight:800;text-decoration:none;transition:.25s;white-space:nowrap}
.pk-more svg{width:16px;height:16px;transition:transform .25s}
.pk-more:hover{background:#f58220}
.pk-more:hover svg{transform:translateX(3px)}

/* ===== EMPTY ===== */
.pk-empty{background:#fff;border:1px solid #f0e8dc;border-radius:16px;padding:60px 20px;text-align:center;color:#777}
.pk-empty b{display:block;color:#06265d;font-size:20px;margin-bottom:6px}
.pk-empty a{display:inline-block;margin-top:16px;padding:11px 22px;border-radius:10px;background:#f58220;color:#fff;font-weight:800;text-decoration:none}

/* ===== PAGER < > ===== */
.pk-pager{margin-top:38px;display:flex;flex-direction:column;align-items:center;gap:10px}
.pk-pages{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:8px}
.pk-pg{min-width:42px;height:42px;padding:0 12px;display:flex;align-items:center;justify-content:center;gap:6px;border-radius:11px;border:1px solid #e3dccf;background:#fff;color:#06265d;font-size:14px;font-weight:800;text-decoration:none;transition:.2s}
.pk-pg svg{width:16px;height:16px;display:block}
a.pk-pg:hover{background:#f58220;border-color:#f58220;color:#fff}
.pk-pg.on{background:#06265d;border-color:#06265d;color:#fff;box-shadow:0 6px 14px rgba(6,38,93,.3)}
.pk-pg.off{opacity:.4;pointer-events:none}
.pk-gap{color:#999;font-weight:800;padding:0 2px}
.pk-pginfo{font-size:12.5px;color:#888}

/* ===== RESPONSIVE ===== */
@media(max-width:1000px){
    .pk-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
    .pk-form{grid-template-columns:1fr 1fr}
    .pk-form input[type=text]{grid-column:1/-1}
}
@media(hover:none){
    .pk-arrow{opacity:1;transform:none;width:34px;height:34px;margin-top:-17px;background:rgba(255,255,255,.88)}
}
@media(max-width:640px){
    .pk{padding:0 14px 50px}
    .pk-hero{margin-top:18px;padding:24px 18px;border-radius:18px}
    .pk-filter{margin:-18px 8px 22px;padding:14px;border-radius:14px}
    .pk-types{flex-wrap:nowrap;overflow-x:auto;padding-bottom:6px;margin-right:-14px;padding-right:14px;-webkit-overflow-scrolling:touch;scrollbar-width:none}
    .pk-types::-webkit-scrollbar{display:none}
    .pk-form{grid-template-columns:1fr 1fr}
    .pk-form input[type=text],.pk-form select{grid-column:1/-1}
    .pk-grid{grid-template-columns:minmax(0,1fr);gap:18px}
    .pk-body{padding:16px 16px 18px}
    .pk-name{font-size:18px}
    .pk-now{font-size:23px}
    .pk-foot{flex-direction:column;align-items:stretch}
    .pk-more{width:100%;padding:13px}
    .pk-pg{min-width:38px;height:38px;padding:0 10px;font-size:13px}
    .pk-pg.txt span{display:none}
}
</style>

<div class="pk">

    {{-- HERO --}}
    <section class="pk-hero">
        <span class="pk-kicker">Beyond Drive+</span>
        <h1 class="pk-title">Odisha Tour Packages</h1>
        <p class="pk-count-line"><b>{{ $packages->total() }}</b> {{ $packages->total() === 1 ? 'package' : 'packages' }} found</p>
    </section>
    
    {{-- FILTER --}}
    <div class="pk-filter">
        

        <form class="pk-form" method="GET" action="{{ route('packages') }}">
            @if(request('package_type'))<input type="hidden" name="package_type" value="{{ request('package_type') }}">@endif

            <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Search package, route or location...">

            <select name="district" onchange="this.form.submit()">
                <option value="">All Districts</option>
                @foreach($districts as $d)
                    <option value="{{ $d }}" {{ request('district') === $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>

            <button type="submit" class="pk-go">Search</button>
            <a href="{{ route('packages') }}" class="pk-reset">Reset</a>
        </form>
    </div>



    
    {{-- CARDS --}}
    @if($packages->count())
        <div class="pk-grid">
            @foreach($packages as $pk)
                @php $imgs = $pk->image_urls ?: [$fallbackImg]; $multi = count($imgs) > 1; @endphp

                <article class="pk-card">

                    <div class="pk-slider" data-slider>
                        @foreach($imgs as $n => $src)
                            <div class="pk-slide {{ $n === 0 ? 'on' : '' }}">
                                <img src="{{ $src }}" alt="{{ $pk->title }}" loading="lazy" decoding="async" draggable="false"
                                     onerror="this.onerror=null;this.src='{{ $fallbackImg }}'">
                            </div>
                        @endforeach

                        <span class="pk-badge">{{ $pk->package_type }}</span>

                        @if($multi)
                            <span class="pk-count">1 / {{ count($imgs) }}</span>

                            <button type="button" class="pk-arrow prev" data-dir="-1" aria-label="Previous image">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <button type="button" class="pk-arrow next" data-dir="1" aria-label="Next image">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>

                            <div class="pk-dots">
                                @foreach($imgs as $n => $src)
                                    <button type="button" class="pk-dot {{ $n === 0 ? 'on' : '' }}" data-go="{{ $n }}" aria-label="Image {{ $n + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pk-body">
                        @if($pk->tag_label)<span class="pk-tag">{{ $pk->tag_label }}</span>@endif

                        <h2 class="pk-name">{{ $pk->title }}</h2>

                        @if($pk->route_text)<p class="pk-route">{{ $pk->route_text }}</p>@endif

                        @if($pk->duration || $pk->location || $pk->district)
                            <div class="pk-meta">
                                @if($pk->duration)<span class="pk-chip">◷ {{ $pk->duration }}</span>@endif
                                @if($pk->location)<span class="pk-chip">📍 {{ $pk->location }}</span>@elseif($pk->district)<span class="pk-chip">📍 {{ $pk->district }}</span>@endif
                            </div>
                        @endif

                        @if($pk->short_description)<p class="pk-desc">{{ $pk->short_description }}</p>@endif

                        <div class="pk-foot">
                            <div class="pk-price">
                                @if($pk->price)
                                    @if($pk->old_price)<span class="pk-old">{{ $pk->old_price }}</span>@endif
                                    <span class="pk-now">{{ $pk->price }}</span>
                                    @if($pk->price_note)<span class="pk-note">{{ $pk->price_note }}</span>@endif
                                @else
                                    <span class="pk-req">Price on request</span>
                                @endif
                            </div>

                            <a class="pk-more" href="{{ route('packages.show', $pk) }}">
                                View More
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </div>
                    </div>

                </article>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($last > 1)
            <nav class="pk-pager" aria-label="Pagination">
                <div class="pk-pages">
                    @if($packages->onFirstPage())
                        <span class="pk-pg txt off"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg><span>Prev</span></span>
                    @else
                        <a class="pk-pg txt" href="{{ $packages->previousPageUrl() }}" rel="prev" aria-label="Previous page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg><span>Prev</span></a>
                    @endif

                    @if($from > 1)
                        <a class="pk-pg" href="{{ $packages->url(1) }}">1</a>
                        @if($from > 2)<span class="pk-gap">…</span>@endif
                    @endif

                    @for($p = $from; $p <= $to; $p++)
                        @if($p === $cur)
                            <span class="pk-pg on" aria-current="page">{{ $p }}</span>
                        @else
                            <a class="pk-pg" href="{{ $packages->url($p) }}">{{ $p }}</a>
                        @endif
                    @endfor

                    @if($to < $last)
                        @if($to < $last - 1)<span class="pk-gap">…</span>@endif
                        <a class="pk-pg" href="{{ $packages->url($last) }}">{{ $last }}</a>
                    @endif

                    @if($packages->hasMorePages())
                        <a class="pk-pg txt" href="{{ $packages->nextPageUrl() }}" rel="next" aria-label="Next page"><span>Next</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></a>
                    @else
                        <span class="pk-pg txt off"><span>Next</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg></span>
                    @endif
                </div>
                <div class="pk-pginfo">Showing {{ $packages->firstItem() }}–{{ $packages->lastItem() }} of {{ $packages->total() }}</div>
            </nav>
        @endif
    @else
        <div class="pk-empty">
            <b>Koi package nahi mila</b>
            Filters badal kar dobara try karein.
            @if($hasFilter)<br><a href="{{ route('packages') }}">Reset Filters</a>@endif
        </div>
    @endif

</div>

<script>
document.querySelectorAll('[data-slider]').forEach(function(box){
    var slides = [].slice.call(box.querySelectorAll('.pk-slide'));
    if (slides.length < 2) return;
    var dots = [].slice.call(box.querySelectorAll('.pk-dot')),
        cnt  = box.querySelector('.pk-count'),
        i = 0, timer = null;

    function show(n){
        i = (n + slides.length) % slides.length;
        slides.forEach(function(s, k){ s.classList.toggle('on', k === i); });
        dots.forEach(function(d, k){ d.classList.toggle('on', k === i); });
        if (cnt) cnt.textContent = (i + 1) + ' / ' + slides.length;
    }

    box.querySelectorAll('[data-dir]').forEach(function(b){
        b.addEventListener('click', function(e){
            e.preventDefault(); e.stopPropagation();
            show(i + parseInt(b.dataset.dir, 10));
        });
    });
    dots.forEach(function(d){
        d.addEventListener('click', function(e){
            e.preventDefault(); e.stopPropagation();
            show(parseInt(d.dataset.go, 10));
        });
    });

    // Swipe support (mobile)
    var sx = 0, sy = 0;
    box.addEventListener('touchstart', function(e){
        sx = e.touches[0].clientX; sy = e.touches[0].clientY;
    }, {passive:true});
    box.addEventListener('touchend', function(e){
        var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) show(i + (dx < 0 ? 1 : -1));
    }, {passive:true});

    // Auto-slide on hover (desktop only)
    if (window.matchMedia('(hover:hover)').matches) {
        box.addEventListener('mouseenter', function(){ timer = setInterval(function(){ show(i + 1); }, 2500); });
        box.addEventListener('mouseleave', function(){ clearInterval(timer); timer = null; });
    }
});
</script>

@endsection