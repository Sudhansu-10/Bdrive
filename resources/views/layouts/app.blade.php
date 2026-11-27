<!DOCTYPE html>
<html lang="en">
<head>
    
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PG27R398"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0d2b45">
<title>@yield('title', 'Beyond drive+ | Odisha Travel')</title>
<meta name="description" content="@yield('meta_description', 'Explore Odisha with beautiful destinations, travel experiences and easy booking.')">

<!-- Favicon -->
<link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.jpeg') }}">
<link rel="shortcut icon" href="{{ asset('images/favicon.jpeg') }}">


<link rel="preconnect" href="https://fonts.googleapis.com">


<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

<script>
(function(){try{if(localStorage.getItem('tth_admin')==='1'||sessionStorage.getItem('tth_admin')==='1')document.documentElement.classList.add('is-admin');}catch(e){}})();
</script>

<style>
:root{
  --ink:#1b140e;--navy:#0d2b45;--navy-2:#0a2036;--navy-3:#143a5c;
  --orange:#f47b20;--orange-d:#d9610c;--orange-l:#ff9c4a;
  --sand:#fbf7f1;--line:#eadfce;--muted:#7a6f63;--text:#1b140e;
  --head:'Bricolage Grotesque',system-ui,sans-serif;--body:'DM Sans',system-ui,sans-serif;
  --tb:38px;--nb:84px;
  --logo-h:56px;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{font-family:var(--body);color:var(--text);background:#fff;overflow-x:hidden;-webkit-font-smoothing:antialiased;line-height:1.5}
a{text-decoration:none;color:inherit}
button,input,select,textarea{font-family:inherit}
img,video{max-width:100%;display:block}
::selection{background:var(--orange);color:#fff}
:focus-visible{outline:3px solid var(--orange);outline-offset:2px}
.skip-link{position:absolute;left:12px;top:-60px;z-index:10000;padding:10px 16px;border-radius:10px;background:var(--orange);color:#fff;font-weight:700;font-size:14px;transition:top .2s}
.skip-link:focus{top:10px}

/* admin flag */
.admin-only{display:none!important}
.is-admin .admin-only{display:block!important}
.is-admin .hide-admin{display:none!important}

/* ============ HEADER (fixed) ============ */
.site-top{position:fixed;top:0;left:0;right:0;z-index:5000}

/* top info bar */
.tb{height:var(--tb);display:flex;align-items:center;gap:14px;padding:0 max(5%,env(safe-area-inset-left,0px));background:rgba(18,22,18,.96);color:#fff;font-size:12px;overflow:hidden;transition:height .3s}
.tb b{flex-shrink:0;background:#ffc94d;color:#222;font-size:10px;letter-spacing:.6px;padding:3px 9px;border-radius:4px}
.tb > span{flex:1;min-width:0;opacity:.85;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tb .so{display:flex;gap:6px;flex-shrink:0}
.tb .so a{width:26px;height:26px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;font-size:12px;font-weight:700;transition:.2s}
.tb .so a:hover{background:var(--orange)}
.tb .ph{flex-shrink:0;color:#fff;font-weight:700;white-space:nowrap}
.tb .ph:hover{color:var(--orange-l)}
.tb .tb-link{flex-shrink:0;color:var(--orange-l);font-weight:700;white-space:nowrap}
.tb .tb-link:hover{color:#fff}

/* main nav bar */
.nb{height:var(--nb);display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);align-items:center;gap:20px;padding:0 max(5%,env(safe-area-inset-left,0px));background:linear-gradient(180deg,rgba(10,20,30,.72),rgba(10,20,30,.34));backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);transition:background .3s,box-shadow .3s,height .3s}
.site-top.scrolled .tb{height:0}
.site-top.scrolled .nb,body.solid .nb{background:var(--navy);box-shadow:0 8px 24px rgba(13,43,69,.28)}

/* LOGO — plain, no background */
.logo{display:flex;align-items:center;justify-self:start;flex-shrink:0;color:#fff;line-height:0}
.logo img{height:var(--logo-h);width:auto;max-width:190px;object-fit:contain;background:none;padding:0;border-radius:0;box-shadow:none}
.logo-t{font-family:var(--head);font-weight:800;font-size:20px;letter-spacing:-.5px;line-height:1}
.logo-t span{color:var(--orange)}

/* desktop nav */
.nav{display:flex;align-items:center;justify-content:center;gap:2px}
.nav > a{position:relative;display:flex;align-items:center;padding:10px 16px;color:#fff;font-size:13px;font-weight:700;letter-spacing:.8px;white-space:nowrap;transition:color .2s}
.nav > a::after{content:"";position:absolute;left:16px;right:16px;bottom:4px;height:2px;border-radius:2px;background:var(--orange);transform:scaleX(0);transition:transform .3s}
.nav > a:hover::after,.nav > a.active::after{transform:scaleX(1)}
.nav > a:hover{color:var(--orange-l)}
.nav > a.active{color:var(--orange-l)}


/* right actions */
.nb-r{display:flex;align-items:center;justify-content:flex-end;gap:6px;justify-self:end;min-width:0}
.ib{width:44px;height:44px;display:flex;align-items:center;justify-content:center;border:0;border-radius:50%;background:none;color:#fff;cursor:pointer;transition:.25s;flex-shrink:0}
.ib:hover{background:rgba(255,255,255,.14);color:var(--orange-l)}
.ib svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
.call-pill{display:flex;align-items:center;gap:8px;margin-right:6px;padding:9px 16px;border:1px solid rgba(255,255,255,.4);border-radius:40px;color:#fff;font-size:13px;font-weight:700;white-space:nowrap;transition:.25s}
.call-pill:hover{background:var(--orange);border-color:var(--orange)}

/* user chip (after login) */
.user-chip{display:flex;align-items:center;gap:9px;padding:5px 14px 5px 5px;margin-right:2px;border:1px solid rgba(255,255,255,.4);border-radius:40px;color:#fff;font-size:13px;font-weight:700;white-space:nowrap;transition:.25s}
.user-chip:hover,.user-chip.active{background:var(--orange);border-color:var(--orange)}
.user-av{width:32px;height:32px;border-radius:50%;background:var(--orange);color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--head);font-size:15px;font-weight:800;flex-shrink:0}
.user-chip:hover .user-av,.user-chip.active .user-av{background:#fff;color:var(--orange-d)}

/* "Complete profile" button (shown only while the profile is incomplete) */
.cp-pill{display:flex;align-items:center;gap:7px;margin-right:4px;padding:8px 14px;border-radius:40px;background:var(--orange);color:#fff;font-size:12.5px;font-weight:700;white-space:nowrap;transition:.25s}
.cp-pill:hover{background:var(--orange-d)}
.cp-pill i{width:8px;height:8px;border-radius:50%;background:#fff;animation:onlinePing 2s infinite}

.dr-user{display:flex;align-items:center;gap:12px;padding:14px 4px 18px;margin-bottom:4px;border-bottom:1px solid rgba(255,255,255,.1)}
.dr-user .user-av{width:44px;height:44px;font-size:19px}
.dr-user strong{display:block;font-size:15px;letter-spacing:0}
.dr-user small{display:block;color:#9fb1c2;font-size:12px;font-weight:500;letter-spacing:0;word-break:break-all}

/* drawer */
.ov{position:fixed;inset:0;z-index:5400;background:rgba(5,12,20,.6);opacity:0;visibility:hidden;transition:.3s}
.ov.on{opacity:1;visibility:visible}
.dr{position:fixed;top:0;right:0;bottom:0;z-index:5500;width:min(360px,88vw);padding:76px 26px calc(26px + env(safe-area-inset-bottom,0px));overflow-y:auto;overscroll-behavior:contain;background:var(--navy-2);color:#fff;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),visibility .35s}
.dr.on{transform:none;visibility:visible}
.dr-x{position:absolute;top:16px;right:16px;width:44px;height:44px;border:0;border-radius:50%;background:rgba(255,255,255,.1);color:#fff;font-size:18px;cursor:pointer;transition:.2s}
.dr-x:hover{background:var(--orange)}
.dr a,.dr button.dl{display:block;width:100%;padding:15px 4px;border:0;border-bottom:1px solid rgba(255,255,255,.1);background:none;color:#fff;text-align:left;font-size:15px;font-weight:700;letter-spacing:.6px;cursor:pointer}
.dr a:hover,.dr a.active,.dr button.dl:hover{color:var(--orange-l)}
.dr a.dr-user{display:flex;width:100%;padding:14px 4px 18px;border-bottom:1px solid rgba(255,255,255,.1)}
.dr h4{margin:22px 0 4px;color:#9fb1c2;font-size:11px;letter-spacing:1.4px}
.dr .sub{font-size:14px;font-weight:500;letter-spacing:0;padding-left:12px}

main{min-height:300px}
body.solid main{padding-top:calc(var(--tb) + var(--nb))}

/* ============ FOOTER ============ */
.site-footer{position:relative;background:#0b1620;color:#fff;padding:68px 6% 0;border-top:4px solid var(--orange)}
.fg{max-width:1200px;margin:auto;display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:44px}
.f-logo{width:auto;height:64px;max-width:200px;object-fit:contain;background:none;padding:0;border-radius:0;box-shadow:none;margin-bottom:20px}
.f-about{max-width:360px;color:#b7c4d1;font-size:14px;line-height:1.8}
.f-soc{display:flex;gap:8px;margin-top:18px}
.f-soc a{width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;transition:.3s}
.f-soc a:hover{background:var(--orange);transform:translateY(-3px)}
.f-h{position:relative;margin-bottom:22px;padding-bottom:12px;font-family:var(--head);font-size:18px;font-weight:700}
.f-h::after{content:"";position:absolute;left:0;bottom:0;width:32px;height:3px;border-radius:3px;background:var(--orange)}
.f-l a{display:block;width:fit-content;color:#b7c4d1;font-size:14px;margin-bottom:12px;transition:.25s}
.f-l a:hover{color:var(--orange-l);transform:translateX(5px)}
.f-c p{color:#b7c4d1;font-size:14px;line-height:1.7;margin-bottom:10px;overflow-wrap:anywhere}
.f-c a:hover{color:var(--orange-l)}
.fb{max-width:1200px;margin:52px auto 0;padding:22px 0 calc(22px + env(safe-area-inset-bottom,0px));border-top:1px solid rgba(255,255,255,.14);display:flex;justify-content:space-between;gap:20px;color:#8ea1b3;font-size:13px}

/* whatsapp */
.whatsapp-button{position:fixed;right:20px;bottom:20px;width:56px;height:56px;border-radius:50%;background:#25d366;color:#fff;display:flex;align-items:center;justify-content:center;z-index:9990;box-shadow:0 8px 25px rgba(0,0,0,.25);transition:.25s;animation:wp 2.4s infinite}
.whatsapp-button svg{width:28px;height:28px}
.whatsapp-button:hover{transform:scale(1.1)}
@keyframes wp{0%,100%{transform:scale(1)}50%{transform:scale(1.07)}}
@keyframes onlinePing{0%{box-shadow:0 0 0 0 rgba(61,220,132,.7)}100%{box-shadow:0 0 0 9px rgba(61,220,132,0)}}

/* ============ RESPONSIVE ============ */
@media(max-width:1280px){
  .call-pill{display:none}
  .nav > a{padding:10px 12px;font-size:12.5px;letter-spacing:.5px}
  .nav > a::after{left:12px;right:12px}
  .nb{gap:12px}
}
@media(max-width:1100px){
  .nb{grid-template-columns:1fr auto}
  .nav{display:none}
  .cp-pill{display:none}
}
@media(max-width:960px){
  :root{--nb:76px;--logo-h:50px}
  .nb{grid-template-columns:1fr auto}
  .nav{display:none}
  .fg{grid-template-columns:1fr 1fr;gap:38px 36px}
  .tb .tb-link{display:none}
}
@media(max-width:700px){
  :root{--tb:0px;--nb:68px;--logo-h:44px}
  .tb{display:none}
  .nb{padding:0 14px;gap:8px}
  .logo img{max-width:140px}
  .logo-t{display:none}
  .user-nm{display:none}
  .user-chip{padding:4px}
  .ib{width:42px;height:42px}
  .ib svg{width:22px;height:22px}
  .site-footer{padding:52px 7% 0}
  .fg{grid-template-columns:1fr;gap:34px}
  .f-about{max-width:none}
  .fb{flex-direction:column;text-align:center;gap:8px}
  .whatsapp-button{width:52px;height:52px;right:15px;bottom:calc(15px + env(safe-area-inset-bottom,0px))}
}
@media(max-width:360px){
  :root{--logo-h:40px}
  .logo img{max-width:120px}
  .ib{width:38px;height:38px}
}

/* ================= BEYONDDRIVE CHATBOT ================= */
.chat-button{position:fixed;right:20px;bottom:88px;height:54px;padding:0 20px 0 14px;display:flex;align-items:center;gap:9px;border:0;border-radius:40px;background:linear-gradient(135deg,var(--orange),var(--orange-l));color:#fff;font-size:14px;font-weight:700;cursor:pointer;z-index:9990;box-shadow:0 8px 25px rgba(244,123,32,.45);transition:.25s ease}
.chat-button:hover{transform:translateY(-2px) scale(1.04)}
.chat-button svg{width:26px;height:26px;flex-shrink:0}
.chat-button .chat-dot{position:absolute;top:-2px;right:-2px;width:14px;height:14px;border-radius:50%;background:#3ddc84;border:2px solid #fff;animation:onlinePing 2s infinite}
.chat-button.hidden{display:none}
.chat-teaser{position:fixed;right:20px;bottom:152px;max-width:230px;padding:11px 14px;background:#fff;color:var(--ink);font-size:13px;font-weight:700;line-height:1.45;border-radius:14px 14px 4px 14px;box-shadow:0 10px 30px rgba(27,20,14,.22);z-index:9989;cursor:pointer;opacity:0;visibility:hidden;transform:translateY(10px);transition:.35s ease}
.chat-teaser.show{opacity:1;visibility:visible;transform:none}
.chat-box{position:fixed;right:20px;bottom:90px;width:380px;max-width:calc(100vw - 24px);height:580px;max-height:calc(100dvh - 110px);display:flex;flex-direction:column;background:#fff;border-radius:22px;overflow:hidden;box-shadow:0 25px 70px rgba(13,43,69,.4);z-index:9999;opacity:0;visibility:hidden;transform:translateY(20px) scale(.97);transition:.28s cubic-bezier(.2,.7,.2,1)}
.chat-box.open{opacity:1;visibility:visible;transform:none}
.chat-header{flex-shrink:0;padding:14px 16px;background:radial-gradient(circle at 95% 0%,rgba(244,123,32,.5),transparent 55%),var(--navy);color:#fff;display:flex;align-items:center;gap:12px}
.chat-avatar{position:relative;width:42px;height:42px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.chat-avatar svg{width:24px;height:24px}
.chat-avatar::after{content:"";position:absolute;right:0;bottom:0;width:11px;height:11px;border-radius:50%;background:#3ddc84;border:2px solid var(--navy)}
.chat-title{flex:1;min-width:0;line-height:1.3}
.chat-title strong{display:block;font-family:var(--head);font-size:16px}
.chat-title small{font-size:12px;opacity:.85}
.chat-close{width:34px;height:34px;border:0;border-radius:50%;background:rgba(255,255,255,.15);color:#fff;font-size:16px;cursor:pointer;transition:.2s}
.chat-close:hover{background:var(--orange)}
.chat-progress{flex-shrink:0;height:3px;background:var(--line)}
.chat-progress i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--orange),var(--orange-l));transition:width .45s ease}
.chat-body{flex:1;overflow-y:auto;padding:14px;background:var(--sand);display:flex;flex-direction:column;gap:10px;-webkit-overflow-scrolling:touch;overscroll-behavior:contain}
.msg{max-width:88%;padding:10px 14px;font-size:14px;line-height:1.6;word-break:break-word;animation:msgIn .25s ease}
@keyframes msgIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.msg.bot{align-self:flex-start;background:#fff;color:#333;border-radius:4px 16px 16px 16px;box-shadow:0 2px 8px rgba(27,20,14,.07)}
.msg.user{align-self:flex-end;background:var(--navy);color:#fff;border-radius:16px 4px 16px 16px}
.msg a.call-link{color:var(--orange-d);font-weight:700}
.typing{display:flex;gap:4px;padding:13px 15px}
.typing i{width:7px;height:7px;border-radius:50%;background:#b9ad9d;animation:blink 1.2s infinite}
.typing i:nth-child(2){animation-delay:.2s}
.typing i:nth-child(3){animation-delay:.4s}
@keyframes blink{0%,60%,100%{opacity:.3;transform:none}30%{opacity:1;transform:translateY(-4px)}}
.chips{display:flex;flex-wrap:wrap;gap:7px;align-self:flex-start;max-width:100%;animation:msgIn .3s ease}
.chip{border:1.5px solid var(--orange);background:#fff;color:var(--orange-d);padding:8px 14px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;transition:.2s}
.chip:hover,.chip:active{background:var(--orange);color:#fff}
.chip.alt{border-color:var(--navy);color:var(--navy)}
.chip.alt:hover,.chip.alt:active{background:var(--navy);color:#fff}
.bd-places{align-self:stretch;background:#fff;border-radius:16px;padding:6px;box-shadow:0 2px 8px rgba(27,20,14,.07);animation:msgIn .3s ease}
.place-row{display:flex;align-items:center;gap:11px;padding:9px 8px;border-radius:10px;border-bottom:1px solid #f3ece1}
.place-row:last-child{border-bottom:0}
.place-row .pe{width:38px;height:38px;border-radius:11px;background:#fff4ea;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
.place-row strong{display:block;font-size:14px;color:var(--ink)}
.place-row small{display:block;font-size:12px;color:var(--muted);line-height:1.4}
.summary{align-self:stretch;background:#fff;border-radius:16px;padding:14px;font-size:14px;line-height:1.9;box-shadow:0 2px 8px rgba(27,20,14,.07);animation:msgIn .3s ease}
.summary b{color:var(--ink)}
.wa-send,.call-now{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:10px;padding:13px;border-radius:12px;color:#fff!important;font-size:14px;font-weight:700;transition:.2s}
.wa-send{background:#25d366;box-shadow:0 6px 16px rgba(37,211,102,.35)}
.wa-send:hover{background:#1ebe5a}
.call-now{background:var(--navy)}
.call-now:hover{background:var(--navy-3)}
.chat-input{flex-shrink:0;display:flex;gap:8px;padding:10px 10px calc(10px + env(safe-area-inset-bottom,0px));background:#fff;border-top:1px solid var(--line)}
.chat-input input{flex:1;min-width:0;height:46px;border:1.5px solid var(--line);outline:none;padding:0 16px;font-size:16px;border-radius:24px;background:var(--sand);color:var(--text);transition:.2s}
.chat-input input:focus{border-color:var(--orange);background:#fff}
.chat-input button{width:46px;height:46px;flex-shrink:0;border:0;border-radius:50%;background:var(--orange);color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s}
.chat-input button:hover{background:var(--orange-d)}
.chat-input button svg{width:20px;height:20px}
@media(max-width:600px){
  .chat-box{right:0;left:0;bottom:0;width:100%;max-width:100%;height:100dvh;max-height:100dvh;border-radius:0;transform:translateY(100%)}
  .chat-box.open{transform:none}
  .chat-header{padding-top:calc(14px + env(safe-area-inset-top,0px))}
  .chat-button{right:15px;bottom:calc(78px + env(safe-area-inset-bottom,0px));width:52px;height:52px;padding:0;justify-content:center;border-radius:50%}
  .chat-button .chat-label{display:none}
  .chat-teaser{right:15px;bottom:calc(140px + env(safe-area-inset-bottom,0px));max-width:200px}
  body.chat-lock{overflow:hidden;position:fixed;width:100%}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
</style>

@stack('styles')
</head>

<body class="@yield('body_class', 'solid')">
<a class="skip-link" href="#main-content">Skip to content</a>

{{-- Profile completeness (used by the "Complete profile" button + menu link) --}}
@auth
    @php
        $hu = Auth::user();
        $profileIncomplete = !$hu->phone || !$hu->date_of_birth || !$hu->gender || !$hu->city
            || !$hu->state || empty($hu->travel_interests) || !$hu->about_me;
    @endphp
@endauth

<!-- ============ HEADER ============ -->
<div class="site-top" id="siteTop">
    <div class="tb">
        <span>Discover the rich heritage and festive spirit of Odisha with Beyond Drive+</span>
        <div class="so">
            <a href="https://www.facebook.com/profile.php?id=61595819098388" aria-label="Facebook">f</a>
            <a href="https://www.instagram.com/beyonddriveplus/" aria-label="Instagram">◎</a>
        </div>
        <a class="ph" href="tel:+917077689719">☎ +91-7205804011</a>
        <a class="tb-link" href="{{ route('packages') }}">View packages →</a>
    </div>

    <header class="nb">
        <a class="logo" href="{{ route('home') }}" aria-label="Beyond Drive+ home">
            <img src="{{ asset('images/logo.png') }}" alt="Beyond Drive+ logo">
        </a>

        <nav class="nav" aria-label="Main navigation">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">HOME</a>
            <a class="{{ request()->routeIs('destinations*') || request()->routeIs('destination.*') ? 'active' : '' }}" href="{{ route('destinations') }}">DESTINATIONS</a>

            <a class="{{ request()->routeIs('packages*') ? 'active' : '' }}" href="{{ route('packages') }}">PACKAGES</a>

            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">ABOUT</a>
            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">CONTACT US</a>
        </nav>

        <div class="nb-r">
            
            <!--<a class="ib" href="{{ route('destinations') }}" aria-label="Search destinations"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg></a>-->
            @guest
                <a class="ib" href="{{ route('login') }}" aria-label="Login"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></a>
            @else
                @if($profileIncomplete)
                    <a class="cp-pill" href="{{ route('profile.edit') }}"><i></i> Complete profile</a>
                @endif
                <a class="user-chip {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}" aria-label="My profile">
                    <span class="user-av">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    <span class="user-nm">{{ \Illuminate\Support\Str::limit(Auth::user()->name, 14) }}</span>
                </a>
            @endguest
            <button class="ib" type="button" id="menuBtn" onclick="setDr(true)" aria-label="Open menu" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
        </div>
    </header>
</div>

<div class="ov" id="ov" onclick="setDr(false)"></div>
<aside class="dr" id="dr" aria-label="Menu">
    <button class="dr-x" type="button" onclick="setDr(false)" aria-label="Close menu">✕</button>

    @auth
        <a class="dr-user" href="{{ route('profile.index') }}">
            <span class="user-av">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
            <span><strong>{{ Auth::user()->name }}</strong><small>{{ Auth::user()->email }}</small></span>
        </a>
    @endauth

    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">HOME</a>
    <a class="{{ request()->routeIs('destinations*') || request()->routeIs('destination.*') ? 'active' : '' }}" href="{{ route('destinations') }}">DESTINATIONS</a>
    <a class="{{ request()->routeIs('packages*') ? 'active' : '' }}" href="{{ route('packages') }}">PACKAGES</a>


    <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">ABOUT</a>
    <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">CONTACT US</a>
    <a href="{{ route('terms') }}">TERMS &amp; CONDITIONS</a>

    <h4>ACCOUNT</h4>
    @guest
        <a href="{{ route('login') }}">LOGIN</a>
        <a href="{{ route('register') }}">REGISTER</a>
    @endguest
    @auth
        <a class="{{ request()->routeIs('profile.index') ? 'active' : '' }}" href="{{ route('profile.index') }}">👤 MY PROFILE</a>
        <a class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">{{ $profileIncomplete ? '✨ COMPLETE PROFILE' : '✏️ EDIT PROFILE' }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="dl" type="submit">LOGOUT</button></form>
    @endauth

    {{-- NEW: sirf admin ko dikhega --}}
    <!-- <div class="admin-only">
        <h4>ADMIN</h4>
        <a href="{{ route('admin.tourist-places.index') }}">⚙ MANAGE DESTINATIONS</a>
        <a href="{{ route('admin.packages.index') }}">🧳 MANAGE PACKAGES</a>
        <a href="{{ route('admin.packages.create') }}">+ ADD PACKAGE</a>
    </div> -->

    <h4>TRAVEL SUPPORT</h4>
    <a class="sub" href="tel:+917077689719">📞 +91-7205804011</a>
</aside>

<!-- ============ CONTENT ============ -->
<main id="main-content">@yield('content')</main>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
    <div class="fg">
        <div>
            <a href="{{ route('home') }}" aria-label="Beyond Drive+ home"><img class="f-logo" src="{{ asset('images/logo.png') }}" alt="Beyond drive+ Logo"></a>
            <p class="f-about">Beyond drive+ is your complete travel solution for exploring the beautiful destinations and experiences of Odisha.</p>
            <div class="f-soc">
                <a href="https://www.facebook.com/profile.php?id=61595819098388" aria-label="Facebook">f</a>
                <a href="https://www.instagram.com/beyonddriveplus/" aria-label="Instagram">◎</a>
            </div>
        </div>
        <div class="f-l">
            <h3 class="f-h">Quick links</h3>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('destinations') }}">Destinations</a>
            <a href="{{ route('packages') }}">Packages</a>
            <a href="{{ route('about') }}">About us</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
        <div class="f-l">
            <h3 class="f-h">Customer</h3>
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest
            @auth
                <a href="{{ route('profile.index') }}">My profile</a>
                <a href="{{ route('profile.edit') }}">{{ $profileIncomplete ? 'Complete profile' : 'Edit profile' }}</a>
            @endauth
            <a href="{{ route('destinations') }}">Explore Odisha</a>
            <a href="{{ route('terms') }}">Terms &amp; conditions</a>
            <a class="hide-admin" href="{{ url('/admin/login') }}">Admin login</a>
        </div>
        <div class="f-c">
            <h3 class="f-h">Contact</h3>
            <p>✉ <a href="mailto:support@beyonddriveplus.com">support@beyonddriveplus.com</a></p>
            <p>☎ <a href="tel:+917077689719">+91-7205804011</a></p>
            <p>📍 Odisha, India</p>
        </div>
    </div>
    <div class="fb">
        <span>© {{ date('Y') }} Beyond drive+. All rights reserved.</span>
        <span>Odisha's complete travel solution</span>
    </div>
</footer>

<a href="https://wa.me/917205804011" target="_blank" rel="noopener noreferrer" class="whatsapp-button" aria-label="Contact us on WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
</a>

<!-- ================= BEYONDDRIVE CHATBOT ================= -->
<div class="chat-teaser" id="chatTeaser">👋 Odisha trip plan karni hai? Hum madad karenge!</div>
<button type="button" class="chat-button" id="chatToggle" onclick="toggleChat()" aria-label="Chat with BeyondDrive">
    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.6 8.6 0 0 1-3.6-.8L3 21l1.9-5.2A8.4 8.4 0 1 1 21 11.5z"/><circle cx="8.5" cy="11.5" r=".8" fill="#fff"/><circle cx="12" cy="11.5" r=".8" fill="#fff"/><circle cx="15.5" cy="11.5" r=".8" fill="#fff"/></svg>
    <span class="chat-label">Plan your trip</span>
    <span class="chat-dot"></span>
</button>
<div class="chat-box" id="chatBox" role="dialog" aria-label="BeyondDrive chat">
    <div class="chat-header">
        <div class="chat-avatar"><svg viewBox="0 0 24 24" fill="none" stroke="#0d2b45" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 13l2-6a2 2 0 0 1 2-1.4h10A2 2 0 0 1 19 7l2 6v5h-2v1.5h-3V18H8v1.5H5V18H3z"/><circle cx="7.5" cy="14.5" r="1" fill="#0d2b45"/><circle cx="16.5" cy="14.5" r="1" fill="#0d2b45"/></svg></div>
        <div class="chat-title"><strong>BeyondDrive Assistant</strong><small>Online • Odisha Trips</small></div>
        <button type="button" class="chat-close" onclick="toggleChat()" aria-label="Close chat">✕</button>
    </div>
    <div class="chat-progress"><i id="chatProgress"></i></div>
    <div class="chat-body" id="chatBody"></div>
    <form class="chat-input" id="chatForm" autocomplete="off">
        <input type="text" id="chatInput" placeholder="Type here..." aria-label="Your message">
        <button type="submit" aria-label="Send"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13"/><path d="M22 2l-7 20-4-9-9-4z"/></svg></button>
    </form>
</div>

<script>
(function(){
    var WA_NUMBER='919776874782',CALL_NUMBER='+919776874782',CALL_SHOW='9776874782';
    var PLACES=[
        {n:'Konark',e:'☀️',d:'Sun Temple (UNESCO) aur Chandrabhaga beach'},
        {n:'Koraput',e:'⛰️',d:'Pahaad, jharne aur adivasi sanskriti'},
        {n:'Daringbadi',e:'🌲',d:'"Kashmir of Odisha" — thandi hawa, coffee, pine forest'},
        {n:'Bhitarkanika',e:'🐊',d:'Mangrove jungle, crocodile aur pakshi'},
        {n:'Puri',e:'🛕',d:'Jagannath Temple aur sunehra beach'},
        {n:'Chilika',e:'🐬',d:'Asia ki badi lagoon, dolphin aur boating'}
    ];
    var PLACE_NAMES=PLACES.map(function(p){return p.n;});
    var ORDER=['name','phone','place','date','members'];
    var THANKS_RE=/thank|thanks|thx|tysm|dhanyavad|dhanyabad|shukriya|shukria|धन्यवाद|शुक्रिया/i;
    var chatBox=document.getElementById('chatBox'),chatBody=document.getElementById('chatBody'),chatInput=document.getElementById('chatInput'),chatForm=document.getElementById('chatForm'),chatToggle=document.getElementById('chatToggle'),chatTeaser=document.getElementById('chatTeaser'),chatProg=document.getElementById('chatProgress');
    var step='idle',lead={},started=false,locked=false;
    function isOpen(){return chatBox.classList.contains('open');}
    function isMobile(){return window.innerWidth<=600;}
    function escapeHtml(t){var d=document.createElement('div');d.textContent=t;return d.innerHTML;}
    function scrollChat(){chatBody.scrollTo({top:chatBody.scrollHeight,behavior:'smooth'});}
    function sleep(ms){return new Promise(function(r){setTimeout(r,ms);});}
    function syncChatUI(){var open=isOpen();chatToggle.classList.toggle('hidden',open);document.body.classList.toggle('chat-lock',open&&isMobile());if(open)chatTeaser.classList.remove('show');}
    window.toggleChat=function(){chatBox.classList.toggle('open');syncChatUI();if(isOpen()){if(!started){started=true;welcome();}if(!isMobile())setTimeout(function(){chatInput.focus();},300);}};
    window.addEventListener('resize',syncChatUI);
    document.addEventListener('keydown',function(e){if(e.key==='Escape'&&isOpen())window.toggleChat();});
    chatTeaser.addEventListener('click',function(){if(!isOpen())window.toggleChat();});
    setTimeout(function(){
        try{if(sessionStorage.getItem('bd_teaser')==='1')return;sessionStorage.setItem('bd_teaser','1');}catch(e){}
        if(isOpen())return;
        chatTeaser.classList.add('show');
        setTimeout(function(){chatTeaser.classList.remove('show');},9000);
    },5000);
    function addUser(text){var m=document.createElement('div');m.className='msg user';m.textContent=text;chatBody.appendChild(m);scrollChat();}
    function say(html,delay){
        locked=true;
        return new Promise(function(resolve){
            var t=document.createElement('div');t.className='msg bot typing';t.innerHTML='<i></i><i></i><i></i>';chatBody.appendChild(t);scrollChat();
            setTimeout(function(){t.className='msg bot';t.innerHTML=html;scrollChat();locked=false;resolve();},delay==null?550:delay);
        });
    }
    function addBlock(html,cls){var d=document.createElement('div');d.className=cls;d.innerHTML=html;chatBody.appendChild(d);scrollChat();return d;}
    function removeChips(){chatBody.querySelectorAll('.chips').forEach(function(c){c.remove();});}
    function addChips(list,alt){
        removeChips();
        var wrap=document.createElement('div');wrap.className='chips';
        list.forEach(function(label){
            var b=document.createElement('button');b.type='button';
            b.className='chip'+(alt&&alt.indexOf(label)>-1?' alt':'');
            b.textContent=label;b.onclick=function(){handleInput(label);};wrap.appendChild(b);
        });
        chatBody.appendChild(wrap);scrollChat();
    }
    function setInput(type,placeholder){
        chatInput.type=type;chatInput.placeholder=placeholder||'';chatInput.value='';chatInput.removeAttribute('min');
        if(type==='date')chatInput.min=new Date().toISOString().split('T')[0];
        if(type==='number')chatInput.min=1;
        chatInput.inputMode=(type==='tel'||type==='number')?'numeric':'';
        if(!isMobile()&&type!=='date')chatInput.focus();
    }
    function setProgress(){var done=ORDER.filter(function(k){return lead[k];}).length;chatProg.style.width=(step==='idle'?0:(done/ORDER.length)*100)+'%';}
    function fmtDate(v){var p=String(v).split('-');return p.length===3&&p[0].length===4?p[2]+'-'+p[1]+'-'+p[0]:v;}
    function nextMissing(){for(var i=0;i<ORDER.length;i++){if(!lead[ORDER[i]])return ORDER[i];}return 'done';}
    var MAIN_CHIPS=['🧳 Plan my trip','📍 Destinations','📞 Call / WhatsApp'];
    async function welcome(){
        await say('🙏 <b>Welcome to BeyondDrive!</b><br><br>Hum Odisha ki trips karate hain — <b>Konark, Koraput, Daringbadi, Bhitarkanika</b> aur bhi bahut kuch. 🌴',500);
        await say('📞 More info ke liye Call / WhatsApp karein: <a class="call-link" href="tel:'+CALL_NUMBER+'">'+CALL_SHOW+'</a>',700);
        await say('Main aapki kya madad kar sakta hoon? 👇',600);
        addChips(MAIN_CHIPS);setInput('text','Type here...');
    }
    async function showPlaces(){
        await say('Hamari popular Odisha destinations: ✨',500);
        var html=PLACES.map(function(p){return '<div class="place-row"><span class="pe">'+p.e+'</span><div><strong>'+p.n+'</strong><small>'+p.d+'</small></div></div>';}).join('');
        addBlock(html,'bd-places');await sleep(350);
        await say('Kisi bhi jagah ko chuniye aur trip plan kariye 👇',500);
        addChips(PLACE_NAMES.concat(['🧳 Plan my trip']),['🧳 Plan my trip']);
    }
    async function showContact(){
        await say('Hamari team se seedha baat karein: 📞',500);
        addBlock('<a class="call-now" style="margin-top:0" href="tel:'+CALL_NUMBER+'">📞 Call '+CALL_SHOW+'</a><a class="wa-send" href="https://wa.me/'+WA_NUMBER+'" target="_blank" rel="noopener noreferrer">💬 Chat on WhatsApp</a>','summary');
        await sleep(300);addChips(['🧳 Plan my trip','📍 Destinations']);
    }
    async function startLead(preset){
        lead={};if(preset)lead.place=preset;step='name';setProgress();removeChips();
        if(preset){await say('Bahut badhiya choice — <b>'+escapeHtml(preset)+'</b>! 🤩<br>Chaliye trip plan karte hain.',500);}
        else{await say('Zaroor! Chaliye aapki trip plan karte hain. 🚗',500);}
        askStep();
    }
    async function askStep(){
        step=nextMissing();setProgress();
        if(step==='name'){await say('Aapka <b>naam</b> kya hai?',500);setInput('text','Apna naam likhiye...');}
        else if(step==='phone'){await say('Dhanyavad <b>'+escapeHtml(lead.name)+'</b> ji! 😊<br>Aapka <b>phone number</b> kya hai?',550);setInput('tel','10 digit mobile number...');}
        else if(step==='place'){await say('Aap <b>kahan jana chahte hain?</b> 📍<br><small>Chip chuniye ya khud likhiye.</small>',550);setInput('text','Destination likhiye...');addChips(PLACE_NAMES.concat(['Other']));}
        else if(step==='date'){await say('Trip ki <b>date</b> kya rahegi? 📅',550);setInput('date','');addChips(['Date abhi fix nahi'],['Date abhi fix nahi']);}
        else if(step==='members'){await say('Kitne <b>members</b> jaa rahe hain? 👨‍👩‍👧‍👧',550);setInput('number','Total members...');addChips(['1','2','3','4','5','6','8','10+']);}
        else{showSummary();}
    }
    async function showSummary(){
        step='done';setProgress();setInput('text','Kuch aur poochna hai?');
        var msg='Hello BeyondDrive! Mujhe Odisha trip ke liye enquiry karni hai.\n\nName: '+lead.name+'\nPhone: '+lead.phone+'\nDestination: '+lead.place+'\nTravel Date: '+lead.date+'\nMembers: '+lead.members;
        var link='https://wa.me/'+WA_NUMBER+'?text='+encodeURIComponent(msg);
        await say('✅ Perfect! Aapki details yeh hain:',550);
        addBlock('👤 <b>Name:</b> '+escapeHtml(lead.name)+'<br>📱 <b>Phone:</b> '+escapeHtml(lead.phone)+'<br>📍 <b>Destination:</b> '+escapeHtml(lead.place)+'<br>📅 <b>Date:</b> '+escapeHtml(lead.date)+'<br>👥 <b>Members:</b> '+escapeHtml(lead.members)+'<a class="wa-send" href="'+link+'" target="_blank" rel="noopener noreferrer">💬 Send Details on WhatsApp</a><a class="call-now" href="tel:'+CALL_NUMBER+'">📞 Call '+CALL_SHOW+'</a>','summary');
        await say('Upar wale <b>green button</b> par click karke details hume WhatsApp par bhej dein. Hamari team aapko jaldi contact karegi. 🙏',800);
        addChips(['✏️ Details badlein','📍 Destinations'],['✏️ Details badlein','📍 Destinations']);
    }
    async function intent(text){
        var lower=text.toLowerCase();
        var exact=PLACE_NAMES.filter(function(p){return lower===p.toLowerCase();})[0];
        if(exact&&exact!=='Other')return startLead(exact);
        if(/details badlein|change|edit|dubara|again/.test(lower))return startLead();
        if(/^(hi+|hello|hey|namaste|namaskar|hii+)\b/.test(lower)){await say('Namaste! 🙏 Main aapki kaise madad kar sakta hoon?',450);return addChips(MAIN_CHIPS);}
        if(/plan|book|trip|enquiry|inquiry|package|quote|price|cost|rate/.test(lower))return startLead();
        if(/destination|place|where|konark|koraput|daringbadi|bhitarkanika|bhitarakanika|puri|chilika|jagah/.test(lower))return showPlaces();
        if(/call|contact|number|phone|whatsapp|talk|baat/.test(lower))return showContact();
        await say('Aur jaankari ke liye call / WhatsApp karein: <a class="call-link" href="tel:'+CALL_NUMBER+'">'+CALL_SHOW+'</a> 📞<br>Ya neeche se chuniye 👇',550);
        addChips(MAIN_CHIPS);
    }
    async function handleInput(raw){
        var text=String(raw).trim();
        if(!text||locked)return;
        addUser(step==='date'&&/^\d{4}-\d{2}-\d{2}$/.test(text)?fmtDate(text):text);
        chatInput.value='';removeChips();
        if(THANKS_RE.test(text)){
            await say('Aapka bahut bahut dhanyavad! 🙏😊<br>BeyondDrive ke saath aapki Odisha yatra yaadgar banegi. <b>Happy &amp; Safe Journey!</b> 🌴🚗',600);
            if(step!=='idle'&&step!=='done'){await say('Chaliye, jahan the wahin se aage badhte hain 👇',500);return askStep();}
            return addChips(MAIN_CHIPS);
        }
        if(step==='name'){
            if(text.length<2||/^\d+$/.test(text)){await say('Kripya apna sahi <b>naam</b> likhiye. 🙂',400);return;}
            lead.name=text;return askStep();
        }
        if(step==='phone'){
            var digits=text.replace(/\D/g,''),last10=digits.slice(-10);
            if(digits.length<10||digits.length>13||!/^[6-9]/.test(last10)){await say('Kripya sahi <b>10 digit</b> mobile number likhiye. 📱',400);return;}
            lead.phone=last10;return askStep();
        }
        if(step==='place'){
            if(text.length<2){await say('Kripya destination ka naam likhiye. 📍',400);return;}
            if(text==='Other'){await say('Theek hai! Jis jagah jana chahte hain uska <b>naam likhiye</b>. ✍️',450);setInput('text','Destination ka naam...');return;}
            lead.place=text;return askStep();
        }
        if(step==='date'){
            if(/fix nahi|flexible|not sure|pata nahi/i.test(text)){lead.date='Flexible / Not decided';return askStep();}
            var d=new Date(text),today=new Date();today.setHours(0,0,0,0);
            if(isNaN(d)||d<today){await say('Kripya aaj ya aage ki sahi <b>date</b> chuniye. 📅',400);addChips(['Date abhi fix nahi'],['Date abhi fix nahi']);return;}
            lead.date=fmtDate(text);return askStep();
        }
        if(step==='members'){
            if(text==='10+'){await say('Kitne log jaa rahe hain? Number likhiye. 👥',450);setInput('number','Total members...');return;}
            var n=parseInt(text,10);
            if(!n||n<1||n>500){await say('Kripya members ki sahi <b>sankhya</b> likhiye. 👥',400);addChips(['1','2','3','4','5','6','8','10+']);return;}
            lead.members=String(n);return askStep();
        }
        return intent(text);
    }
    chatForm.addEventListener('submit',function(e){e.preventDefault();handleInput(chatInput.value);});
})();
</script>

<script>
function setDr(open){
    document.getElementById('dr').classList.toggle('on', open);
    document.getElementById('ov').classList.toggle('on', open);
    document.getElementById('menuBtn').setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
}
function adminLogout(){
    try{ localStorage.removeItem('tth_admin'); sessionStorage.removeItem('tth_admin'); }catch(e){}
    window.location.href = "{{ route('home') }}";
}
(function(){
    var top = document.getElementById('siteTop');
    function s(){ top.classList.toggle('scrolled', window.scrollY > 40); }
    window.addEventListener('scroll', s, {passive:true}); s();
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape') setDr(false); });
    document.querySelectorAll('#dr a').forEach(function(a){ a.addEventListener('click', function(){ setDr(false); }); });
})();
</script>

@stack('scripts')
</body>
</html>