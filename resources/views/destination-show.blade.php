@extends('layouts.app')

@section('title', $touristPlace->name . ' | Odisha Destination Beyond Drive+')

@section('content')

@php
    /* ---------- images ---------- */
    $imageFields = ['place_image_1','place_image_2','place_image_3','place_image_4','place_image_5','activity_image_1','activity_image_2','activity_image_3'];

    $imageUrls = collect($imageFields)
        ->map(fn ($f) => $touristPlace->{$f})
        ->filter()
        ->map(fn ($img) => asset('storage/' . ltrim($img, '/')))
        ->values();

    $imgCount = $imageUrls->count();

    /* ---------- text -> clean list ---------- */
    $lines = fn ($text) => collect(preg_split('/\r\n|\r|\n/', (string) $text))
        ->map(fn ($l) => trim(ltrim(trim($l), "-•*✓ ")))
        ->filter()
        ->values();

    /* ---------- price ---------- */
    $hasDiscount = !is_null($touristPlace->discount_price)
        && !is_null($touristPlace->actual_price)
        && $touristPlace->actual_price > $touristPlace->discount_price;

    $priceText = !is_null($touristPlace->discount_price)
        ? '₹' . number_format($touristPlace->discount_price, 0)
        : (!is_null($touristPlace->actual_price)
            ? '₹' . number_format($touristPlace->actual_price, 0)
            : 'Price on request');

    /* ---------- GOOGLE MAP ---------- */
    $rawMap = trim((string) $touristPlace->google_map_link);

    if ($rawMap !== '' && preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $rawMap, $m)) {
        $rawMap = html_entity_decode(trim($m[1]));
    }

    $isHttp = (bool) preg_match('#^https?://#i', $rawMap);
    $host   = $isHttp ? strtolower((string) parse_url($rawMap, PHP_URL_HOST)) : '';
    $isGoogleHost = $host !== '' && (str_ends_with($host, 'google.com') || str_ends_with($host, 'google.co.in'));
    $isEmbed = $isGoogleHost && (str_contains($rawMap, '/maps/embed') || str_contains($rawMap, 'output=embed'));

    $placeQuery = collect([$touristPlace->name, $touristPlace->area, $touristPlace->city, $touristPlace->state ?: 'Odisha'])
        ->filter()->unique()->implode(', ');

    $coords = null;
    if ($isHttp && preg_match('/@(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/', $rawMap, $c)) {
        $coords = $c[1] . ',' . $c[2];
    } elseif ($isHttp && preg_match('/[?&]q=(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/', $rawMap, $c)) {
        $coords = $c[1] . ',' . $c[2];
    }

    if ($isEmbed) {
        $mapEmbed = $rawMap;
    } elseif ($coords) {
        $mapEmbed = 'https://www.google.com/maps?q=' . urlencode($coords) . '&z=14&output=embed';
    } else {
        $mapEmbed = 'https://www.google.com/maps?q=' . urlencode($placeQuery) . '&z=13&output=embed';
    }

    $mapOpen = ($isHttp && !$isEmbed && ($isGoogleHost || str_contains($host, 'goo.gl')))
        ? $rawMap
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($coords ?: $placeQuery);

    $mapDirections = 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($coords ?: $placeQuery);

    /* ---------- misc ---------- */
    $waNumber = '917205804011';
    $waText   = rawurlencode("Hello BeyondDrive! I want to know more about \"{$touristPlace->name}\" ({$touristPlace->city}).");
    $telNo    = $touristPlace->contact_no ? preg_replace('/[^\d+]/', '', $touristPlace->contact_no) : null;
    $locText  = ($touristPlace->city ?: 'Odisha') . ($touristPlace->area ? ', ' . $touristPlace->area : '');
    $catText  = ucfirst(str_replace('_', ' ', $touristPlace->category));
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">

<style>
.mm{
    --blue:#008cff;--blue-d:#065af3;--ink:#1a1a1a;--text:#4a4a4a;--muted:#757575;--line:#e7e7e7;--bg:#f2f2f2;--green:#007e33;--red:#cf2e2e;--tint:#eaf5ff;
    --btn:linear-gradient(93deg,#53b2fe,#065af3);
    font-family:'Lato',system-ui,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;padding-bottom:60px;overflow-x:clip
}
.mm *{box-sizing:border-box}
.mm :focus-visible{outline:3px solid var(--blue);outline-offset:2px}
.mm-wrap{width:min(1180px,94%);margin:auto}

/* breadcrumb */
.mm-crumb{padding:16px 0 10px;font-size:13px;color:var(--muted);display:flex;gap:8px;flex-wrap:wrap}
.mm-crumb a{color:var(--blue);text-decoration:none;font-weight:700}
.mm-crumb .cur{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%}

/* white panel */
.mm-panel{background:#fff;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,.12)}

/* title row */
.mm-title{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;padding:16px 20px 12px}
.mm-title h1{margin:0;font-size:clamp(20px,2.6vw,26px);font-weight:900;line-height:1.25;overflow-wrap:anywhere}
.mm-sub{display:flex;flex-wrap:wrap;gap:8px 14px;align-items:center;margin-top:6px;font-size:13px;color:var(--text)}
.mm-tag{background:var(--tint);color:var(--blue-d);font-weight:700;font-size:12px;padding:3px 10px;border-radius:4px}
.mm-avail{font-weight:700;font-size:13px}
.mm-avail.on{color:var(--green)}.mm-avail.off{color:var(--red)}
.mm-share{flex-shrink:0;border:0;background:none;color:var(--ink);font:700 13px 'Lato',sans-serif;cursor:pointer;padding:6px 0}
.mm-share:hover{color:var(--blue)}

/* layout */
.mm-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:14px;align-items:start}
.mm-left{min-width:0;display:flex;flex-direction:column;gap:14px}
.mm-side{position:sticky;top:84px;display:flex;flex-direction:column;gap:14px;min-width:0}

/* gallery */
.mm-gal{display:grid;grid-template-columns:2fr 1fr;grid-template-rows:1fr 1fr;gap:6px;height:400px;padding:10px;border-radius:8px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.12)}
.mm-gal.one{grid-template-columns:1fr;grid-template-rows:1fr}
.mm-gal.two{grid-template-rows:1fr}
.mm-gal button{border:0;padding:0;background:#ddd;border-radius:8px;overflow:hidden;cursor:pointer;position:relative;min-width:0;min-height:0}
.mm-gal button:first-child{grid-row:1/3}
.mm-gal.two button:first-child{grid-row:1}
.mm-gal.one button:first-child{grid-row:1}
.mm-gal img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s}
.mm-gal button:hover img{transform:scale(1.04)}
.mm-photos{position:absolute;left:12px;bottom:12px;background:rgba(0,0,0,.65);color:#fff;font:700 12px 'Lato',sans-serif;padding:7px 14px;border-radius:20px}
.mm-gal .more::after{content:"+" attr(data-more) " photos";position:absolute;inset:0;background:rgba(0,0,0,.5);color:#fff;font:900 18px 'Lato',sans-serif;display:flex;align-items:center;justify-content:center}
.mm-noimg{height:260px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--muted);font-weight:700;background:#fff;border-radius:8px}
.mm-noimg span{font-size:48px;opacity:.5}

/* sections */
.mm-sec{padding:20px}
.mm-sec h2{margin:0 0 12px;font-size:18px;font-weight:900}
.mm-facts-row{display:flex;flex-wrap:wrap;gap:10px 28px;font-size:14px;color:var(--text)}
.mm-facts-row b{color:var(--ink)}
.mm-desc{margin:0;font-size:14px;line-height:1.75;color:var(--text);overflow-wrap:anywhere;white-space:pre-line;display:-webkit-box;-webkit-line-clamp:5;-webkit-box-orient:vertical;overflow:hidden}
.mm-desc.open{display:block;-webkit-line-clamp:unset}
.mm-link{border:0;background:none;padding:0;margin-top:8px;color:var(--blue);font:700 14px 'Lato',sans-serif;cursor:pointer}
.mm-am{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 20px;margin:0;padding:0;list-style:none}
.mm-am li{display:flex;gap:10px;align-items:flex-start;font-size:14px;color:var(--text);line-height:1.5;overflow-wrap:anywhere}
.mm-am li::before{content:"✓";flex-shrink:0;width:20px;height:20px;border-radius:50%;background:var(--tint);color:var(--blue-d);font-size:12px;font-weight:900;display:flex;align-items:center;justify-content:center;margin-top:1px}
.mm-chips{display:flex;flex-wrap:wrap;gap:8px}
.mm-chips span{padding:7px 14px;border:1px solid var(--line);border-radius:20px;font-size:13px;font-weight:700;color:var(--text);background:#fafafa}
.mm-stay{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.mm-stay div{border:1px solid var(--line);border-radius:8px;padding:14px;text-align:center}
.mm-stay b{display:block;font-size:20px}
.mm-stay small{color:var(--muted);font-weight:700;font-size:12px}
.mm-room{margin-top:12px;padding:12px 14px;background:#fafafa;border-radius:8px;font-size:14px;line-height:1.7;color:var(--text);white-space:pre-line;overflow-wrap:anywhere}

/* login box */
.mm-login{background:var(--tint);border:1px solid #cfe6fb;border-radius:8px;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.mm-login strong{font-size:16px;display:block;margin-bottom:2px}
.mm-login p{margin:0;font-size:13px;color:var(--text)}

/* buttons */
.mm-btn{display:flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:6px;border:0;font:900 14px 'Lato',sans-serif;text-decoration:none;cursor:pointer;text-align:center;transition:.2s}
.mm-btn.primary{background:var(--btn);color:#fff;text-transform:uppercase;letter-spacing:.3px;box-shadow:0 2px 8px rgba(6,90,243,.3)}
.mm-btn.primary:hover{filter:brightness(1.08)}
.mm-btn.primary.disabled{background:#ccc;color:#777;box-shadow:none;cursor:not-allowed}
.mm-btn.ghost{background:#fff;color:var(--blue);box-shadow:inset 0 0 0 1.5px var(--blue)}
.mm-btn.ghost:hover{background:var(--tint)}
.mm-btn.wa{background:#25d366;color:#fff}
.mm-btn.wa:hover{background:#1ebe5a}

/* side price card */
.mm-pc{padding:16px}
.mm-pc-top{display:flex;justify-content:space-between;gap:10px;align-items:baseline}
.mm-pc-name{font-size:16px;font-weight:900}
.mm-pc-note{font-size:12px;color:var(--green);margin:6px 0 10px;font-weight:700}
.mm-pc-per{font-size:12px;color:var(--muted)}
.mm-old{font-size:14px;color:var(--muted);text-decoration:line-through}
.mm-now{font-size:30px;font-weight:900;line-height:1.15}
.mm-save{display:inline-block;margin-left:8px;font-size:12px;font-weight:900;color:var(--green);background:#e6f6ec;padding:3px 8px;border-radius:4px}
.mm-pc .mm-btn{width:100%;margin-top:12px}
.mm-help{margin-top:12px;padding:12px;border-radius:6px;background:var(--tint);font-size:13px;color:var(--text);display:flex;flex-direction:column;gap:8px}
.mm-help-row{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.mm-help .mm-btn{min-height:40px;padding:0 10px;font-size:13px;margin:0}
.mm-note{margin:10px 0 0;font-size:12px;text-align:center;color:var(--muted)}
.mm-note a{color:var(--blue);font-weight:700}

/* location card */
.mm-lc{padding:14px 16px;display:flex;gap:12px;align-items:center}
.mm-pin{width:48px;height:48px;border-radius:8px;background:var(--tint);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
.mm-lc b{display:block;font-size:15px;overflow-wrap:anywhere}
.mm-lc small{color:var(--text);font-size:12px}
.mm-lc a{margin-left:auto;font-size:12px;font-weight:700;color:var(--blue);text-decoration:none;white-space:nowrap}

/* map */
.mm-map{position:relative;overflow:hidden;border-radius:8px;aspect-ratio:16/7;min-height:280px;background:linear-gradient(110deg,#eee 30%,#f7f7f7 50%,#eee 70%) 0 0/200% 100%;animation:mmSkel 1.4s linear infinite}
.mm-map.loaded{animation:none;background:#eee}
.mm-map iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.mm-map-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:12px}
@keyframes mmSkel{to{background-position:-200% 0}}

/* pdf */
.mm-pdf{display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between}
.mm-pdf-i{display:flex;gap:12px;align-items:center;flex:1 1 240px;min-width:0}
.mm-pdf-i span{width:44px;height:44px;border-radius:8px;background:var(--tint);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.mm-pdf-i strong{display:block;font-size:15px}
.mm-pdf-i p{margin:2px 0 0;font-size:13px;color:var(--muted)}
.mm-pdf .mm-btn,.mm-pdf-miss{flex:0 1 230px}
.mm-pdf-miss{padding:11px 14px;background:#fafafa;border:1px solid var(--line);border-radius:6px;font-size:13px;font-weight:700;color:var(--muted);text-align:center}

/* mobile bar (hidden on desktop) */
.mm-bar{display:none}

/* lightbox */
.lb{position:fixed;inset:0;background:rgba(0,0,0,.94);z-index:99999;display:flex;align-items:center;justify-content:center;padding:25px;opacity:0;visibility:hidden;transition:.25s}
.lb.active{opacity:1;visibility:visible}
.lb img{max-width:94vw;max-height:86vh;object-fit:contain;border-radius:8px}
.lb button{position:fixed;border:0;border-radius:50%;background:rgba(255,255,255,.15);color:#fff;cursor:pointer;width:46px;height:46px;font-size:24px}
.lb button:hover{background:var(--blue)}
.lb .x{right:18px;top:16px}.lb .p{left:16px;top:50%;margin-top:-23px}.lb .n{right:16px;top:50%;margin-top:-23px}
.lb-count{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);color:#fff;font-size:13px;font-weight:700;background:rgba(255,255,255,.15);padding:7px 14px;border-radius:20px}

/* ================= REVIEWS ================= */
.rv{padding:0;overflow:hidden}
.rv-in{padding:22px}
.rv-top{display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;padding-bottom:16px;margin-bottom:18px;border-bottom:1px solid var(--line)}
.rv-top h2{margin:0;font-size:20px}
.rv-sub{margin:3px 0 0;font-size:13px;color:var(--muted)}
.rv-write{min-height:44px;padding:0 22px;font-size:13px;white-space:nowrap}

.rv-stars{--p:0%;display:inline-block;font-size:18px;line-height:1;letter-spacing:2px;white-space:nowrap;
    background:linear-gradient(90deg,#f5a300 var(--p),#d9d9d9 var(--p));-webkit-background-clip:text;background-clip:text;color:transparent;-webkit-text-fill-color:transparent}
.rv-stars::before{content:"★★★★★"}
.rv-stars.sm{font-size:15px;letter-spacing:1px}
.rv-stars.lg{font-size:24px}
.rv-tagrate{display:inline-flex;align-items:center;gap:5px;font-weight:700;font-size:13px;color:var(--ink);text-decoration:none}
.rv-tagrate b{background:var(--green);color:#fff;border-radius:4px;padding:2px 7px;font-size:12px}

.rv-alert{margin:0 0 16px;padding:12px 14px;border-radius:10px;font-size:14px;font-weight:700}
.rv-alert.ok{background:#e6f6ec;color:var(--green);border:1px solid #bfe5cc}
.rv-alert.err{background:#fdeaea;color:var(--red);border:1px solid #f5c2c2}
.rv-alert.err ul{margin:4px 0 0;padding-left:18px;font-weight:400}
.rv-alert[hidden]{display:none}

/* summary */
.rv-sum{display:grid;grid-template-columns:230px minmax(0,1fr);gap:22px;align-items:stretch;margin-bottom:20px}
.rv-sum[hidden]{display:none}
.rv-score{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:20px 14px;border-radius:12px;text-align:center;
    background:linear-gradient(160deg,#eaf5ff,#fff);border:1px solid #cfe6fb}
.rv-score strong{font-size:52px;font-weight:900;line-height:1;color:var(--ink)}
.rv-score strong span{font-size:18px;color:var(--muted);font-weight:700}
.rv-score small{color:var(--text);font-size:13px;font-weight:700}
.rv-bars{display:flex;flex-direction:column;justify-content:center;gap:9px;min-width:0;padding:6px 2px}
.rv-bar{display:grid;grid-template-columns:36px minmax(0,1fr) 34px;gap:12px;align-items:center;font-size:13px;font-weight:700;color:var(--text)}
.rv-bar i{display:block;height:10px;border-radius:10px;background:#ececec;overflow:hidden}
.rv-bar i span{display:block;height:100%;background:linear-gradient(90deg,#ffc83d,#f5a300);border-radius:10px;transition:width .5s}
.rv-bar em{font-style:normal;text-align:right;color:var(--muted)}

/* form */
.rv-form{margin:0 0 22px;border:1px solid #cfe6fb;border-radius:14px;background:#fff;box-shadow:0 6px 24px rgba(6,90,243,.08);overflow:hidden}
.rv-form[hidden]{display:none}
.rv-form-h{padding:14px 18px;background:var(--tint);border-bottom:1px solid #cfe6fb}
.rv-form-h h3{margin:0;font-size:16px;font-weight:900}
.rv-form-h p{margin:2px 0 0;font-size:12.5px;color:var(--text)}
.rv-form-b{padding:18px;display:flex;flex-direction:column;gap:16px}
.rv-ratebox{display:flex;flex-direction:column;align-items:center;gap:6px;padding:14px;border:1.5px dashed #bcd9f3;border-radius:12px;background:#fafcff}
.rv-ratebox > label{font-size:12.5px;font-weight:700;color:var(--text)}
.rv-word{min-height:20px;font-size:13px;font-weight:900;color:#d98a00}
.rv-pick{display:inline-flex;flex-direction:row-reverse;gap:6px}
.rv-pick input{position:absolute;opacity:0;width:1px;height:1px;pointer-events:none}
.rv-pick label{margin:0;cursor:pointer;font-size:40px;line-height:1;color:#d4d4d4;transition:color .15s,transform .15s;user-select:none}
.rv-pick label:hover,.rv-pick label:hover ~ label,.rv-pick input:checked ~ label{color:#f5a300}
.rv-pick label:hover{transform:scale(1.15)}
.rv-pick input:focus-visible + label{outline:3px solid var(--blue);outline-offset:2px;border-radius:6px}
.rv-field label{display:block;margin-bottom:6px;font-size:12.5px;font-weight:700;color:var(--ink)}
.rv-field input[type=text],.rv-field textarea{width:100%;padding:12px 14px;border:1.5px solid #d6dde6;border-radius:10px;background:#fff;font:400 14px 'Lato',sans-serif;color:var(--ink);outline:none;transition:.2s}
.rv-field textarea{min-height:120px;resize:vertical;line-height:1.6}
.rv-field input:focus,.rv-field textarea:focus{border-color:var(--blue);box-shadow:0 0 0 4px rgba(0,140,255,.14)}
.rv-count{display:block;margin-top:5px;text-align:right;font-size:11.5px;color:var(--muted)}
.rv-actions{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
.rv-submit{min-height:46px;width:auto;padding:0 32px}
.rv-cancel{min-height:46px;padding:0 22px}

/* toolbar */
.rv-toolbar{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.rv-toolbar[hidden]{display:none}
.rv-showing{font-size:13px;font-weight:700;color:var(--muted)}
.rv-sort{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;color:var(--text)}
.rv-sort select{height:38px;padding:0 30px 0 12px;border:1.5px solid #d6dde6;border-radius:8px;background:#fff;font:700 13px 'Lato',sans-serif;color:var(--ink);outline:none;cursor:pointer}
.rv-sort select:focus{border-color:var(--blue)}

/* list */
.rv-list{display:flex;flex-direction:column;gap:14px}
.rv-item{display:grid;grid-template-columns:48px minmax(0,1fr);gap:14px;padding:16px;border:1px solid var(--line);border-radius:12px;background:#fff;transition:box-shadow .2s,border-color .2s}
.rv-item:hover{border-color:#cfe6fb;box-shadow:0 6px 20px rgba(0,0,0,.06)}
.rv-item[hidden]{display:none}
.rv-av{width:48px;height:48px;border-radius:50%;color:#fff;font-weight:900;font-size:20px;display:flex;align-items:center;justify-content:center;text-transform:uppercase;box-shadow:0 3px 10px rgba(0,0,0,.15)}
.rv-body{min-width:0}
.rv-itop{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
.rv-who{min-width:0}
.rv-who b{display:block;font-size:15px;font-weight:900;overflow-wrap:anywhere}
.rv-who time{display:block;margin-top:1px;font-size:12px;color:var(--muted)}
.rv-text{margin:10px 0 0;font-size:14px;line-height:1.75;color:var(--text);white-space:pre-line;overflow-wrap:anywhere}
.rv-foot{display:flex;justify-content:flex-end;margin-top:8px}
.rv-del{border:0;background:none;padding:4px 8px;font:700 12px 'Lato',sans-serif;color:#9a9a9a;cursor:pointer;border-radius:6px;transition:.2s}
.rv-del:hover,.rv-del:focus-visible{color:var(--red);background:#fdeaea}
.rv-more{display:flex;margin:16px auto 0;min-height:44px;padding:0 28px}
.rv-more[hidden]{display:none}
.rv-empty{display:flex;flex-direction:column;align-items:center;gap:6px;padding:34px 16px;text-align:center;color:var(--muted);font-weight:700;border:1.5px dashed #d6dde6;border-radius:12px;background:#fafafa}
.rv-empty[hidden]{display:none}
.rv-empty span{font-size:40px;opacity:.7}
.rv-empty small{font-weight:400;font-size:13px}

@media(max-width:800px){
    .rv-sum{grid-template-columns:1fr;gap:16px}
    .rv-score{flex-direction:row;justify-content:center;gap:16px;padding:16px;flex-wrap:wrap}
    .rv-score strong{font-size:44px}
}
@media(max-width:600px){
    .rv-in{padding:16px 14px}
    .rv-top{flex-direction:column;align-items:stretch;gap:12px}
    .rv-write{width:100%}
    .rv-form{border-radius:12px}
    .rv-form-b{padding:14px}
    .rv-pick label{font-size:44px}
    .rv-actions{flex-direction:column-reverse}
    .rv-submit,.rv-cancel{width:100%}
    .rv-toolbar{flex-direction:column;align-items:stretch}
    .rv-sort{justify-content:space-between}
    .rv-sort select{flex:1;max-width:200px}
    .rv-item{grid-template-columns:40px minmax(0,1fr);gap:10px;padding:13px}
    .rv-av{width:40px;height:40px;font-size:17px}
    .rv-itop{flex-direction:column;gap:4px}
    .rv-more{width:100%}
}
@media(max-width:360px){
    .rv-pick{gap:2px}
    .rv-pick label{font-size:38px}
    .rv-bar{grid-template-columns:30px minmax(0,1fr) 28px;gap:8px}
}

/* ================= RESPONSIVE ================= */
@media(max-width:960px){
    .mm-grid{grid-template-columns:minmax(0,1fr)}
    .mm-side{position:static;order:-1}
    .mm-gal{height:340px}
}
@media(max-width:600px){
    .mm{padding-bottom:96px}
    .mm-wrap{width:100%}
    .mm-crumb{padding-left:14px;padding-right:14px}
    .mm-panel,.mm-gal,.mm-login,.mm-noimg{border-radius:0}
    .mm-grid,.mm-left,.mm-side{gap:8px}
    .mm-title{padding:14px;margin-bottom:8px!important}
    .mm-gal{grid-template-columns:1fr;grid-template-rows:1fr;height:240px;padding:0;box-shadow:none}
    .mm-gal button{border-radius:0;display:none}
    .mm-gal button:first-child{display:block;grid-row:1}
    .mm-sec{padding:16px 14px}
    .mm-am,.mm-stay{grid-template-columns:1fr}
    .mm-map{aspect-ratio:auto;height:300px;min-height:0}
    .mm-map-actions .mm-btn,.mm-pdf .mm-btn,.mm-pdf-miss{flex:1 1 100%}
    .mm-share{display:none}

    /* Book button stays VISIBLE in the price card */
    .mm-pc .mm-btn.primary{display:flex;min-height:50px;font-size:15px}

    /* Sticky bottom bar (extra shortcut) */
    .mm-bar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:9000;align-items:center;justify-content:space-between;gap:12px;
        padding:10px 14px calc(10px + env(safe-area-inset-bottom,0px));background:#fff;border-top:1px solid var(--line);box-shadow:0 -6px 20px rgba(0,0,0,.1)}
    .mm-bar small{display:block;color:var(--muted);font-size:11px}
    .mm-bar b{font-size:20px;font-weight:900}
    .mm-bar a,.mm-bar span{flex:1;max-width:220px;min-height:46px;display:flex;align-items:center;justify-content:center;border-radius:6px;
        background:var(--btn);color:#fff;text-decoration:none;font-weight:900;font-size:13px;text-transform:uppercase;text-align:center;padding:6px}
    .mm-bar span{background:#ccc;color:#777}
}
@media(max-width:380px){
    .mm-title h1{font-size:19px}
    .mm-help-row{grid-template-columns:1fr}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition-duration:.01ms!important}}
</style>

<div class="mm">
    <div class="mm-wrap">

        <nav class="mm-crumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a><span>›</span>
            <a href="{{ route('destinations') }}">Destinations</a><span>›</span>
            <span class="cur">{{ $touristPlace->name }}</span>
        </nav>

        {{-- TITLE --}}
        <div class="mm-panel mm-title" style="margin-bottom:14px">
            <div>
                <h1>{{ $touristPlace->name }}</h1>
                <div class="mm-sub">
                    <span class="mm-tag">{{ $catText }}</span>
                    <span>📍 {{ $locText }}</span>
                    <span id="rvBadge"></span>
                    @if($touristPlace->is_available)
                        <span class="mm-avail on">● Available</span>
                    @else
                        <span class="mm-avail off">● Currently not available</span>
                    @endif
                </div>
            </div>
            <button type="button" class="mm-share" id="mmShare">↗ Share</button>
        </div>

        <div class="mm-grid">

            {{-- ================= LEFT ================= --}}
            <div class="mm-left">

                {{-- GALLERY --}}
                @if($imgCount)
                    <div class="mm-gal {{ $imgCount === 1 ? 'one' : ($imgCount === 2 ? 'two' : '') }}">
                        <button type="button" data-open="0" aria-label="Open photo 1">
                            <img src="{{ $imageUrls[0] }}" alt="{{ $touristPlace->name }}" fetchpriority="high">
                            <span class="mm-photos">{{ $imgCount }} Property Photos →</span>
                        </button>
                        @if($imgCount > 1)
                            <button type="button" data-open="1" aria-label="Open photo 2">
                                <img src="{{ $imageUrls[1] }}" alt="{{ $touristPlace->name }} image 2" loading="lazy">
                            </button>
                        @endif
                        @if($imgCount > 2)
                            <button type="button" data-open="2" aria-label="Open photo 3" @if($imgCount > 3) class="more" data-more="{{ $imgCount - 3 }}" @endif>
                                <img src="{{ $imageUrls[2] }}" alt="{{ $touristPlace->name }} image 3" loading="lazy">
                            </button>
                        @endif
                    </div>
                @else
                    <div class="mm-noimg"><span>📍</span>No image available</div>
                @endif

                {{-- QUICK FACTS --}}
                @if($touristPlace->city || $touristPlace->area || $touristPlace->time_taking || $touristPlace->contact_no)
                    <div class="mm-panel mm-sec">
                        <div class="mm-facts-row">
                            @if($touristPlace->city)<span>City: <b>{{ $touristPlace->city }}</b></span>@endif
                            @if($touristPlace->area)<span>Area: <b>{{ $touristPlace->area }}</b></span>@endif
                            @if($touristPlace->time_taking)<span>⏱ Time needed: <b>{{ $touristPlace->time_taking }}</b></span>@endif
                            @if($touristPlace->contact_no)<span>📞 <b>{{ $touristPlace->contact_no }}</b></span>@endif
                        </div>
                    </div>
                @endif

                {{-- ABOUT --}}
                @if($touristPlace->description)
                    <div class="mm-panel mm-sec">
                        <h2>About this place</h2>
                        <p class="mm-desc" id="mmDesc">{{ $touristPlace->description }}</p>
                        <button type="button" class="mm-link" id="mmMore" hidden>Read more</button>
                    </div>
                @endif

                {{-- LOGIN --}}
                @guest
                    <div class="mm-login">
                        <div>
                            <strong>Login to unlock deals &amp; manage your bookings!</strong>
                            <p>Sign in to book this place and download the destination guide.</p>
                        </div>
                        <a href="{{ route('login') }}" class="mm-btn primary" style="min-height:42px">Login now</a>
                    </div>
                @endguest

                {{-- HIGHLIGHTS --}}
                @if($touristPlace->highlights)
                    <div class="mm-panel mm-sec">
                        <h2>Highlights</h2>
                        <ul class="mm-am">
                            @foreach($lines($touristPlace->highlights) as $l)<li>{{ $l }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                {{-- THINGS TO DO --}}
                @if($touristPlace->things_to_do)
                    <div class="mm-panel mm-sec">
                        <h2>Things to do</h2>
                        <ul class="mm-am">
                            @foreach($lines($touristPlace->things_to_do) as $l)<li>{{ $l }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                {{-- STAY --}}
                @if($touristPlace->category === 'stay' && ($touristPlace->stay_days || $touristPlace->persons || $touristPlace->room_text))
                    <div class="mm-panel mm-sec">
                        <h2>Stay information</h2>
                        <div class="mm-stay">
                            @if($touristPlace->stay_days)<div><b>{{ $touristPlace->stay_days }}</b><small>Days</small></div>@endif
                            @if($touristPlace->persons)<div><b>{{ $touristPlace->persons }}</b><small>Persons</small></div>@endif
                            @if($touristPlace->room_text)<div><b>Room</b><small>Accommodation</small></div>@endif
                        </div>
                        @if($touristPlace->room_text)<div class="mm-room">{{ $touristPlace->room_text }}</div>@endif
                    </div>
                @endif

                {{-- NEARBY --}}
                @if($touristPlace->nearby_attractions)
                    <div class="mm-panel mm-sec">
                        <h2>Nearby attractions</h2>
                        <div class="mm-chips">
                            @foreach($lines($touristPlace->nearby_attractions) as $l)
                                @foreach(preg_split('/\s*,\s*/', $l) as $chip)
                                    @if(trim($chip) !== '')<span>{{ trim($chip) }}</span>@endif
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- MAP --}}
                <div class="mm-panel mm-sec" id="mmMapSec">
                    <h2>Location &amp; map</h2>
                    <div class="mm-map" id="mmMap">
                        <iframe src="{{ $mapEmbed }}" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="Map of {{ $touristPlace->name }}" onload="this.parentNode.classList.add('loaded')"></iframe>
                    </div>
                    <div class="mm-map-actions">
                        <a href="{{ $mapOpen }}" target="_blank" rel="noopener" class="mm-btn ghost">Open in Google Maps</a>
                        <a href="{{ $mapDirections }}" target="_blank" rel="noopener" class="mm-btn ghost">Get directions</a>
                    </div>
                </div>

                {{-- PDF --}}
                <div class="mm-panel mm-sec mm-pdf">
                    <div class="mm-pdf-i">
                        <span>{{ $touristPlace->pdf_file ? '📄' : '📑' }}</span>
                        <div>
                            <strong>Destination guide PDF</strong>
                            <p>{{ $touristPlace->pdf_file ? 'View or download the guide for ' . $touristPlace->name . '.' : 'The PDF guide for this destination has not been uploaded yet.' }}</p>
                        </div>
                    </div>
                    @if($touristPlace->pdf_file)
                        @auth
                            <a href="{{ route('tourist-places.pdf.download', $touristPlace->id) }}" class="mm-btn ghost" target="_blank" rel="noopener">View / Download PDF</a>
                        @else
                            <a href="{{ route('login') }}" class="mm-btn ghost">🔒 Login to view PDF</a>
                        @endauth
                    @else
                        <div class="mm-pdf-miss">PDF not available</div>
                    @endif
                </div>


                {{-- REVIEWS (browser-only, saved in localStorage, no backend) --}}
                <section class="mm-panel mm-sec rv" id="reviews" aria-labelledby="rvTitle">
                  <div class="rv-in">
                    <header class="rv-top">
                        <div>
                            <h2 id="rvTitle">Guest reviews <span id="rvTotal" style="font-weight:700;color:var(--muted);font-size:14px"></span></h2>
                            <p class="rv-sub">Real experiences shared by travellers</p>
                        </div>
                        <button type="button" class="mm-btn primary rv-write" id="rvToggle" aria-expanded="false" aria-controls="rvForm">✍ Write a review</button>
                    </header>

                    <div class="rv-alert ok" id="rvOk" role="status" hidden>✓ Thank you! Your review has been posted.</div>

                    <div class="rv-sum" id="rvSummary" hidden>
                        <div class="rv-score">
                            <strong><span id="rvAvg">0.0</span> <span>/ 5</span></strong>
                            <span class="rv-stars lg" id="rvAvgStars" role="img"></span>
                            <small id="rvCountTxt"></small>
                        </div>
                        <div class="rv-bars" id="rvBars"></div>
                    </div>

                    <form class="rv-form" id="rvForm" novalidate hidden>
                        <div class="rv-form-h">
                            <h3>Share your experience</h3>
                            <p>It takes less than a minute.</p>
                        </div>
                        <div class="rv-form-b">
                            <div class="rv-alert err" id="rvErr" role="alert" hidden style="margin:0"></div>

                            <div class="rv-ratebox">
                                <label>How was your experience? *</label>
                                <div class="rv-pick" role="radiogroup" aria-label="Rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rvRating" id="rvStar{{ $i }}" value="{{ $i }}">
                                        <label for="rvStar{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">★</label>
                                    @endfor
                                </div>
                                <span class="rv-word" id="rvWord">Tap a star to rate</span>
                            </div>

                            <div class="rv-field">
                                <label for="rvName">Your name *</label>
                                <input type="text" id="rvName" maxlength="80" autocomplete="name" value="{{ auth()->check() ? e(auth()->user()->name) : '' }}" placeholder="e.g. Rahul Sharma">
                            </div>

                            <div class="rv-field">
                                <label for="rvText">Your review *</label>
                                <textarea id="rvText" maxlength="1000" placeholder="Tell others what you liked about this place..."></textarea>
                                <span class="rv-count"><span id="rvCnt">0</span>/1000</span>
                            </div>

                            <div class="rv-actions">
                                <button type="button" class="mm-btn ghost rv-cancel" id="rvCancel">Cancel</button>
                                <button type="submit" class="mm-btn primary rv-submit">Submit review</button>
                            </div>
                        </div>
                    </form>

                    <div class="rv-toolbar" id="rvToolbar" hidden>
                        <span class="rv-showing" id="rvShowing"></span>
                        <label class="rv-sort">Sort by
                            <select id="rvSort">
                                <option value="new">Newest first</option>
                                <option value="old">Oldest first</option>
                                <option value="high">Highest rated</option>
                                <option value="low">Lowest rated</option>
                            </select>
                        </label>
                    </div>

                    <div class="rv-list" id="rvList"></div>
                    <button type="button" class="mm-btn ghost rv-more" id="rvMore" hidden></button>
                    <div class="rv-empty" id="rvEmpty"><span>⭐</span>No reviews yet<small>Be the first to review this place!</small></div>
                  </div>
                </section>

            </div>

            {{-- ================= RIGHT ================= --}}
            <aside class="mm-side">

                <div class="mm-panel mm-pc">
                    <div class="mm-pc-top">
                        <span class="mm-pc-name">{{ $catText }}</span>
                        @if($touristPlace->time_taking)<span class="mm-pc-per">{{ $touristPlace->time_taking }}</span>@endif
                    </div>

                    @if($touristPlace->is_available)
                        <div class="mm-pc-note">✓ Available for booking</div>
                    @else
                        <div class="mm-pc-note" style="color:var(--red)">Currently not available</div>
                    @endif

                    <!--@if($hasDiscount)-->
                    <!--    <div class="mm-old">₹{{ number_format($touristPlace->actual_price, 0) }}</div>-->
                    <!--@endif-->
                    <!--<div>-->
                    <!--    <span class="mm-now">{{ $priceText }}</span>-->
                    <!--    @if($hasDiscount)-->
                    <!--        <span class="mm-save">Save ₹{{ number_format($touristPlace->actual_price - $touristPlace->discount_price, 0) }}</span>-->
                    <!--    @endif-->
                    <!--</div>-->
                    <!--<div class="mm-pc-per">Price</div>-->

                    @if(!$touristPlace->is_available)
                        <span class="mm-btn primary disabled">Currently not available</span>
                    @else
                        <a href="{{ route('booking', $touristPlace->id) }}" class="mm-btn primary">{{ auth()->check() ? 'Book this now' : '🔒 Login to book' }}</a>
                    @endif

                    @if($touristPlace->is_available && !auth()->check())
                        <p class="mm-note">Please <a href="{{ route('login') }}">login</a> or <a href="{{ route('register') }}">sign up</a> to book this place.</p>
                    @endif

                    <div class="mm-help">
                        <span>Need help or more details?</span>
                        <div class="mm-help-row">
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" class="mm-btn wa">WhatsApp</a>
                            @if($telNo)
                                <a href="tel:{{ $telNo }}" class="mm-btn ghost">Call now</a>
                            @else
                                <a href="{{ route('contact') }}" class="mm-btn ghost">Contact us</a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mm-panel mm-lc">
                    <div class="mm-pin">📍</div>
                    <div>
                        <b>{{ $touristPlace->city ?: 'Odisha' }}</b>
                        <small>{{ $touristPlace->area ?: ($touristPlace->state ?: 'Odisha') }}</small>
                    </div>
                    <a href="#mmMapSec">See on Map</a>
                </div>

                <a href="{{ route('destinations') }}" class="mm-btn ghost" style="background:#fff">← All destinations</a>
            </aside>

        </div>
    </div>
</div>

{{-- MOBILE STICKY BAR --}}
<div class="mm-bar">
    <div><small>Price</small><b>{{ $priceText }}</b></div>
    @if(!$touristPlace->is_available)
        <span>Not available</span>
    @else
        <a href="{{ route('booking', $touristPlace->id) }}">{{ auth()->check() ? 'Book now' : '🔒 Login to book' }}</a>
    @endif
</div>

{{-- LIGHTBOX --}}
<div class="lb" id="lb" aria-hidden="true">
    <button type="button" class="x" id="lbX" aria-label="Close">×</button>
    <button type="button" class="p" id="lbP" aria-label="Previous">‹</button>
    <img src="" alt="{{ $touristPlace->name }}" id="lbImg">
    <button type="button" class="n" id="lbN" aria-label="Next">›</button>
    <div class="lb-count" id="lbCount"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var URLS  = @json($imageUrls);
    var lb    = document.getElementById('lb');
    var lbImg = document.getElementById('lbImg');
    var lbCnt = document.getElementById('lbCount');
    var cur   = 0;

    function paint(){
        lbImg.src = URLS[cur];
        lbCnt.textContent = (cur + 1) + ' / ' + URLS.length;
    }
    function show(i){
        if(!URLS.length) return;
        cur = (i + URLS.length) % URLS.length;
        paint();
    }
    function openLb(i){
        if(!URLS.length) return;
        cur = Math.min(Math.max(i, 0), URLS.length - 1);
        paint();
        lb.classList.add('active');
        lb.setAttribute('aria-hidden','false');
        document.body.style.overflow = 'hidden';
    }
    function closeLb(){
        lb.classList.remove('active');
        lb.setAttribute('aria-hidden','true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-open]').forEach(function(b){
        b.addEventListener('click', function(){ openLb(parseInt(b.dataset.open, 10)); });
    });
    document.getElementById('lbX').addEventListener('click', closeLb);
    document.getElementById('lbP').addEventListener('click', function(){ show(cur - 1); });
    document.getElementById('lbN').addEventListener('click', function(){ show(cur + 1); });
    lb.addEventListener('click', function(e){ if(e.target === lb) closeLb(); });
    document.addEventListener('keydown', function(e){
        if(!lb.classList.contains('active')) return;
        if(e.key === 'Escape') closeLb();
        if(e.key === 'ArrowLeft') show(cur - 1);
        if(e.key === 'ArrowRight') show(cur + 1);
    });

    var lx = 0;
    lb.addEventListener('touchstart', function(e){ lx = e.touches[0].clientX; }, { passive:true });
    lb.addEventListener('touchend', function(e){
        var dx = e.changedTouches[0].clientX - lx;
        if(Math.abs(dx) > 60) show(dx < 0 ? cur + 1 : cur - 1);
    }, { passive:true });

    /* read more */
    var desc = document.getElementById('mmDesc'), more = document.getElementById('mmMore');
    if(desc && more && desc.scrollHeight > desc.clientHeight + 2){
        more.hidden = false;
        more.addEventListener('click', function(){
            var open = desc.classList.toggle('open');
            more.textContent = open ? 'Show less' : 'Read more';
        });
    }

    /* ================= REVIEWS (no backend: saved in this browser's localStorage) ================= */
    (function(){
        var KEY = 'bd_reviews_{{ $touristPlace->id }}', SHOW = 5, showAll = false, mem = [], sortBy = 'new';
        var $ = function(id){ return document.getElementById(id); };
        var form = $('rvForm'), toggle = $('rvToggle'), list = $('rvList'), moreBtn = $('rvMore'),
            empty = $('rvEmpty'), summary = $('rvSummary'), errBox = $('rvErr'), okBox = $('rvOk'),
            nameEl = $('rvName'), textEl = $('rvText'), cnt = $('rvCnt');
        if(!form || !list) return;

        /* delete permission: names are stored only as hashes, never as plain text */
        function hash(str){
            var x = 5381;
            for(var i = 0; i < str.length; i++){ x = ((x << 5) + x + str.charCodeAt(i)) | 0; }
            return (x >>> 0).toString(36);
        }
        var ALLOWED = ['1ttcx16'];

        function load(){
            try{ var d = JSON.parse(localStorage.getItem(KEY) || '[]'); return Array.isArray(d) ? d : []; }
            catch(e){ return mem; }
        }
        function save(arr){
            mem = arr;
            try{ localStorage.setItem(KEY, JSON.stringify(arr)); return true; }
            catch(e){ return false; }
        }
        function el(tag, cls, txt){
            var n = document.createElement(tag);
            if(cls) n.className = cls;
            if(txt != null) n.textContent = txt;
            return n;
        }
        function stars(val, cls){
            var s = el('span', 'rv-stars ' + (cls || ''));
            s.style.setProperty('--p', (val / 5 * 100) + '%');
            s.setAttribute('role', 'img');
            s.setAttribute('aria-label', val + ' out of 5 stars');
            return s;
        }
        function fmt(ts){
            try{ return new Date(ts).toLocaleDateString('en-IN', { day:'2-digit', month:'short', year:'numeric' }); }
            catch(e){ return ''; }
        }

        function render(){
            var data = load().sort(function(a, b){
                if(sortBy === 'old')  return a.t - b.t;
                if(sortBy === 'high') return (b.r - a.r) || (b.t - a.t);
                if(sortBy === 'low')  return (a.r - b.r) || (b.t - a.t);
                return b.t - a.t;
            });
            var n = data.length;

            list.innerHTML = '';
            summary.hidden = !n;
            empty.hidden = !!n;
            $('rvToolbar').hidden = !n;
            $('rvTotal').textContent = n ? '(' + n + ')' : '';

            var badge = $('rvBadge');
            if(badge) badge.innerHTML = '';

            if(!n){ moreBtn.hidden = true; return; }

            var sum = 0, dist = {5:0,4:0,3:0,2:0,1:0};
            data.forEach(function(r){ sum += r.r; dist[r.r]++; });
            var avg = Math.round(sum / n * 10) / 10;

            $('rvAvg').textContent = avg.toFixed(1);
            var as = $('rvAvgStars');
            as.style.setProperty('--p', (avg / 5 * 100) + '%');
            as.setAttribute('aria-label', avg + ' out of 5 stars');
            $('rvCountTxt').textContent = n + (n === 1 ? ' review' : ' reviews');

            var bars = $('rvBars'); bars.innerHTML = '';
            [5,4,3,2,1].forEach(function(s){
                var row = el('div', 'rv-bar');
                row.appendChild(el('span', '', s + ' ★'));
                var track = el('i'), fill = el('span');
                fill.style.width = Math.round(dist[s] / n * 100) + '%';
                track.appendChild(fill); row.appendChild(track);
                row.appendChild(el('em', '', dist[s]));
                bars.appendChild(row);
            });

            if(badge){
                var a = el('a', 'rv-tagrate'); a.href = '#reviews';
                a.appendChild(el('b', '', '★ ' + avg.toFixed(1)));
                a.appendChild(document.createTextNode(' ' + n + (n === 1 ? ' review' : ' reviews')));
                badge.appendChild(a);
            }

            var COLORS = ['#008cff','#7c4dff','#00a86b','#f57c00','#e91e63','#009688','#5c6bc0','#c2185b'];
            data.forEach(function(r, i){
                var item = el('article', 'rv-item');
                if(!showAll && i >= SHOW) item.hidden = true;

                var av = el('div', 'rv-av', (r.n || '?').charAt(0));
                av.setAttribute('aria-hidden', 'true');
                av.style.background = COLORS[parseInt(hash(String(r.n).toLowerCase()), 36) % COLORS.length];
                item.appendChild(av);

                var body = el('div', 'rv-body');
                var top = el('div', 'rv-itop');
                var who = el('div', 'rv-who');
                who.appendChild(el('b', '', r.n));
                who.appendChild(el('time', '', fmt(r.t)));
                top.appendChild(who);
                top.appendChild(stars(r.r, 'sm'));
                body.appendChild(top);
                body.appendChild(el('p', 'rv-text', r.c));

                /* delete button: only for reviews written from this browser */
                if(r.o !== 0){
                    var foot = el('div', 'rv-foot');
                    var del = el('button', 'rv-del', 'Delete');
                    del.type = 'button';
                    del.setAttribute('aria-label', 'Delete your review');
                    del.addEventListener('click', function(){
                        var typed = window.prompt('Enter the name to delete this review:');
                        if(typed === null) return;
                        if(ALLOWED.indexOf(hash(typed.toLowerCase().replace(/\s+/g, ' ').trim())) === -1){
                            window.alert('Name does not match. Review was not deleted.');
                            return;
                        }
                        var key = r.id || r.t;
                        save(load().filter(function(x){ return (x.id || x.t) !== key; }));
                        render();
                    });
                    foot.appendChild(del);
                    body.appendChild(foot);
                }
                item.appendChild(body);
                list.appendChild(item);
            });
            $('rvShowing').textContent = 'Showing ' + (showAll ? n : Math.min(SHOW, n)) + ' of ' + n + (n === 1 ? ' review' : ' reviews');

            if(n > SHOW && !showAll){
                moreBtn.hidden = false;
                moreBtn.textContent = 'Show all ' + n + ' reviews';
            } else { moreBtn.hidden = true; }
        }

        function showErr(msgs){
            errBox.innerHTML = '';
            errBox.appendChild(document.createTextNode('Please fix the following:'));
            var ul = el('ul');
            msgs.forEach(function(m){ ul.appendChild(el('li', '', m)); });
            errBox.appendChild(ul);
            errBox.hidden = false;
        }

        toggle.addEventListener('click', function(){
            form.hidden = !form.hidden;
            toggle.setAttribute('aria-expanded', form.hidden ? 'false' : 'true');
            okBox.hidden = true;
            if(!form.hidden){ nameEl.focus({ preventScroll:true }); form.scrollIntoView({ behavior:'smooth', block:'center' }); }
        });

        textEl.addEventListener('input', function(){ cnt.textContent = textEl.value.length; });

        moreBtn.addEventListener('click', function(){ showAll = true; render(); });

        var WORDS = ['', 'Poor', 'Fair', 'Good', 'Very good', 'Excellent'], word = $('rvWord');
        form.addEventListener('change', function(e){
            if(e.target && e.target.name === 'rvRating') word.textContent = WORDS[e.target.value];
        });
        $('rvSort').addEventListener('change', function(){ sortBy = this.value; render(); });
        $('rvCancel').addEventListener('click', function(){
            form.hidden = true; errBox.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        });

        form.addEventListener('submit', function(e){
            e.preventDefault();
            var name = nameEl.value.trim().replace(/\s+/g, ' ');
            var text = textEl.value.trim();
            var picked = form.querySelector('input[name="rvRating"]:checked');
            var errs = [];
            if(!name) errs.push('Please enter your name.');
            if(!picked) errs.push('Please select a star rating.');
            if(text.length < 10) errs.push('Review must be at least 10 characters.');
            if(errs.length){ showErr(errs); return; }

            errBox.hidden = true;
            var data = load();
            data.push({ id: Date.now().toString(36) + Math.random().toString(36).slice(2, 7), o: 1, n: name.slice(0, 80), r: parseInt(picked.value, 10), c: text.slice(0, 1000), t: Date.now() });
            if(data.length > 200) data = data.slice(-200);
            var saved = save(data);

            form.reset();
            cnt.textContent = '0';
            word.textContent = 'Tap a star to rate';
            form.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            showAll = false;
            render();

            okBox.textContent = saved
                ? '✓ Thank you! Your review has been posted.'
                : '✓ Posted, but your browser blocked saving, so it will disappear on refresh.';
            okBox.hidden = false;
            $('reviews').scrollIntoView({ behavior:'smooth', block:'start' });
        });

        render();
    })();

    /* share */
    var sh = document.getElementById('mmShare');
    if(sh) sh.addEventListener('click', function(){
        var data = { title: document.title, url: location.href };
        if(navigator.share){ navigator.share(data).catch(function(){}); }
        else if(navigator.clipboard){ navigator.clipboard.writeText(location.href); sh.textContent = '✓ Link copied'; }
    });
});
</script>

@endsection