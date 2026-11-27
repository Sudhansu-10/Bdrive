@extends('layouts.app')

@section('title', 'Login | Odisha Tourism')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=DM+Sans:wght@400;500;700&display=swap');

/* =========================================================
   LOGIN PAGE  (sirf UI, form/route/JS pehle jaisa)
========================================================= */
.login-page{
    --orange:#f47b20;--orange-d:#d9610c;--ink:#1b140e;--sand:#fbf7f1;--line:#eadfce;--muted:#7a6f63;
    --head:'Bricolage Grotesque',system-ui,sans-serif;--body:'DM Sans',system-ui,sans-serif;
    min-height:calc(100vh - 80px);
    display:flex;align-items:center;justify-content:center;
    padding:44px 16px;
    font-family:var(--body);color:var(--ink);
    background:
        radial-gradient(circle at 12% 18%,rgba(244,123,32,.16),transparent 42%),
        radial-gradient(circle at 88% 84%,rgba(244,123,32,.12),transparent 42%),
        radial-gradient(rgba(27,20,14,.07) 1px,transparent 1.4px) 0 0/22px 22px,
        var(--sand);
    overflow:hidden;
}
.login-page *{box-sizing:border-box}
.login-page :focus-visible{outline:3px solid var(--orange);outline-offset:2px}

.login-shell{
    width:100%;max-width:1020px;
    display:grid;grid-template-columns:1.05fr 1fr;
    background:#fff;border-radius:30px;overflow:hidden;
    box-shadow:0 34px 90px rgba(27,20,14,.18);
    animation:loginPop .8s cubic-bezier(.2,.8,.2,1) both;
}

/* ---------- LEFT: TRAVEL PHOTO ---------- */
.login-visual{
    position:relative;isolation:isolate;
    min-height:600px;padding:38px;
    display:flex;flex-direction:column;justify-content:flex-end;
    color:#fff;overflow:hidden;
    background:linear-gradient(140deg,#5a2a0c,#d9610c);
}
.login-photo{
    position:absolute;inset:0;z-index:-3;width:100%;height:100%;object-fit:cover;
    transform:scale(1.04);animation:loginZoom 22s ease-in-out infinite alternate;
}
.login-visual::before{
    content:"";position:absolute;inset:0;z-index:-2;
    background:
        linear-gradient(to top,rgba(20,12,6,.92) 0%,rgba(20,12,6,.45) 48%,rgba(20,12,6,.12) 100%),
        radial-gradient(circle at 85% 12%,rgba(244,123,32,.35),transparent 45%);
}
.login-route{position:absolute;left:0;top:0;z-index:-1;width:100%;height:62%;pointer-events:none;opacity:.8}
.login-route path{fill:none;stroke:rgba(255,255,255,.7);stroke-width:2;stroke-dasharray:2 9;stroke-linecap:round}
.login-plane{
    position:absolute;right:11%;top:11%;font-size:26px;
    transform:rotate(-12deg);animation:loginFloat 6s ease-in-out infinite;
    filter:drop-shadow(0 6px 10px rgba(0,0,0,.35));
}

.login-stamp{
    position:absolute;top:26px;left:26px;width:104px;height:104px;
    color:rgba(255,255,255,.92);transform:rotate(-10deg);
    animation:loginUp .9s .4s cubic-bezier(.2,.8,.2,1) both;
}
.login-stamp svg{width:100%;height:100%;display:block}

.login-visual-tag{
    display:inline-flex;align-items:center;gap:8px;width:max-content;
    background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);
    backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
    padding:8px 15px;border-radius:50px;font-size:12px;font-weight:700;margin-bottom:16px;
}
.login-visual-tag::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--orange);box-shadow:0 0 12px var(--orange)}
.login-visual h2{
    margin:0 0 12px;font-family:var(--head);
    font-size:clamp(30px,3.6vw,46px);line-height:1.02;letter-spacing:-1.6px;font-weight:800;max-width:420px;
}
.login-visual h2 em{color:#ff9c4a;font-style:normal}
.login-visual p{margin:0 0 20px;color:rgba(255,255,255,.82);font-size:14px;line-height:1.7;max-width:360px}
.login-chips{display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none}
.login-chips li{
    padding:7px 13px;border-radius:50px;font-size:12px;font-weight:700;
    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);
    backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
}

/* ---------- RIGHT: FORM ---------- */
.login-card{padding:50px 46px;display:flex;flex-direction:column;justify-content:center;background:#fff}
.login-card > *{animation:loginUp .7s cubic-bezier(.2,.8,.2,1) both}
.login-card > *:nth-child(1){animation-delay:.12s}
.login-card > *:nth-child(2){animation-delay:.19s}
.login-card > *:nth-child(3){animation-delay:.26s}
.login-card > *:nth-child(4){animation-delay:.33s}
.login-card > *:nth-child(5){animation-delay:.40s}

.login-card h1{margin:0 0 6px;font-family:var(--head);font-size:36px;font-weight:800;letter-spacing:-1.4px;line-height:1.05;color:var(--ink)}
.login-sub{color:var(--muted);font-size:14px;line-height:1.6;margin:0 0 26px}

.login-notice{
    display:flex;align-items:center;gap:10px;
    background:#fff4ea;color:#b45309;border:1px solid #fde0c2;
    padding:12px 14px;border-radius:14px;font-size:13px;font-weight:700;margin-bottom:18px;
}

.login-group{margin-bottom:16px;position:relative}
.login-group label{display:block;font-size:13px;font-weight:700;color:#4a4036;margin-bottom:7px}

.login-input{position:relative}
.login-input .ico{
    position:absolute;left:15px;top:50%;transform:translateY(-50%);
    width:20px;height:20px;color:#a89c8e;pointer-events:none;transition:color .25s;display:flex;
}
.login-input .ico svg{width:100%;height:100%}
.login-input:focus-within .ico{color:var(--orange)}
.login-input input{
    width:100%;height:56px;padding:0 48px 0 48px;
    border:1.5px solid var(--line);border-radius:15px;
    font:500 15px var(--body);color:var(--ink);
    background:var(--sand);outline:0;transition:.25s;
}
.login-input input::placeholder{color:#b1a699}
.login-input input:hover{border-color:#e2cfb5}
.login-input input:focus{background:#fff;border-color:var(--orange);box-shadow:0 0 0 4px rgba(244,123,32,.14)}

.login-eye{
    position:absolute;right:7px;top:50%;transform:translateY(-50%);
    width:42px;height:42px;border:0;background:transparent;cursor:pointer;
    font-size:16px;border-radius:50%;transition:.2s;
}
.login-eye:hover{background:rgba(27,20,14,.06)}

.login-error{color:#c62828;font-size:12px;margin-top:6px;font-weight:700;animation:loginShake .4s}

.login-check{display:flex;align-items:center;gap:9px;font-size:13px;color:#5a5046;margin-bottom:22px;cursor:pointer;width:max-content;max-width:100%}
.login-check input{accent-color:var(--orange);width:18px;height:18px;margin:0}

.login-btn{
    position:relative;overflow:hidden;width:100%;min-height:58px;
    border:0;border-radius:16px;
    background:linear-gradient(135deg,var(--orange),var(--orange-d));
    color:#fff;font:800 15px var(--body);cursor:pointer;transition:.3s;
    box-shadow:0 14px 32px rgba(244,123,32,.34);
}
.login-btn::before{
    content:"";position:absolute;top:0;left:-120%;width:60%;height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.45),transparent);
    transform:skewX(-20deg);transition:.7s;
}
.login-btn:hover{transform:translateY(-3px);box-shadow:0 20px 42px rgba(244,123,32,.44)}
.login-btn:hover::before{left:140%}
.login-btn:active{transform:translateY(-1px)}
.login-btn.loading{pointer-events:none;opacity:.85}
.login-btn.loading::after{
    content:"";display:inline-block;width:15px;height:15px;margin-left:10px;
    border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;
    vertical-align:-3px;animation:loginSpin .7s linear infinite;
}

.login-switch{text-align:center;margin-top:24px;padding-top:20px;border-top:1px dashed var(--line);font-size:14px;color:var(--muted)}
.login-switch a{color:var(--orange-d);font-weight:800;text-decoration:none}
.login-switch a:hover{text-decoration:underline}

/* ---------- ANIMATIONS ---------- */
@keyframes loginPop{from{opacity:0;transform:translateY(40px) scale(.97)}to{opacity:1;transform:none}}
@keyframes loginUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
@keyframes loginFloat{0%,100%{transform:translateY(0) rotate(-12deg)}50%{transform:translateY(-14px) rotate(-12deg)}}
@keyframes loginZoom{from{transform:scale(1.04)}to{transform:scale(1.16)}}
@keyframes loginShake{0%,100%{transform:translateX(0)}25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}
@keyframes loginSpin{to{transform:rotate(360deg)}}

/* ---------- RESPONSIVE ---------- */
@media(max-width:900px){
    .login-page{padding:28px 14px;align-items:flex-start}
    .login-shell{grid-template-columns:1fr;max-width:520px}
    .login-visual{min-height:230px;padding:24px}
    .login-visual p,.login-chips{display:none}
    .login-visual h2{font-size:28px;margin:0;max-width:300px}
    .login-stamp{width:78px;height:78px;top:18px;left:auto;right:18px}
    .login-plane{display:none}
    .login-route{height:100%}
    .login-card{padding:32px 26px 28px}
}
@media(max-width:480px){
    .login-page{padding:0;min-height:calc(100vh - 64px);background:#fff}
    .login-shell{border-radius:0;box-shadow:none;max-width:none}
    .login-visual{min-height:200px;padding:20px}
    .login-visual h2{font-size:25px}
    .login-card{padding:26px 18px 32px}
    .login-card h1{font-size:30px}
    .login-input input{height:54px;font-size:16px}
}
@media(max-height:560px) and (orientation:landscape){
    .login-visual{min-height:0}
}
@media (prefers-reduced-motion:reduce){
    *{animation:none !important;transition:none !important}
}
</style>


<div class="login-page">
    <div class="login-shell">

        <!-- LEFT -->
        <div class="login-visual">
            <img class="login-photo"
                 src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1400&q=80"
                 alt="Odisha temple and travel landscape" decoding="async" onerror="this.style.display='none'">

            <svg class="login-route" viewBox="0 0 400 360" preserveAspectRatio="none" aria-hidden="true">
                <path d="M20 330 C 110 150, 230 330, 370 60"/>
            </svg>
            <span class="login-plane" aria-hidden="true">✈️</span>

            <div class="login-stamp" aria-hidden="true">
                <svg viewBox="0 0 120 120" fill="none" stroke="currentColor">
                    <defs><path id="loginStampArc" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/></defs>
                    <circle cx="60" cy="60" r="57" stroke-width="2" stroke-dasharray="3 4"/>
                    <circle cx="60" cy="60" r="31" stroke-width="1.5"/>
                    <text fill="currentColor" stroke="none" font-size="10" font-weight="700" letter-spacing="2.2" font-family="DM Sans,sans-serif">
                        <textPath href="#loginStampArc">INCREDIBLE INDIA • VISIT ODISHA •</textPath>
                    </text>
                    <text x="60" y="65" text-anchor="middle" fill="currentColor" stroke="none" font-size="13" font-weight="800" font-family="Bricolage Grotesque,sans-serif">Odisha</text>
                </svg>
            </div>

            <span class="login-visual-tag">Odisha Tourism</span>
            <h2>Your next trip to <em>Odisha</em> starts here.</h2>
            <p>Login to book stays, experiences and unforgettable journeys across Odisha.</p>
            <ul class="login-chips">
                <li>🛕 Temples</li>
                <li>🏖️ Beaches</li>
                <li>🐊 Wildlife</li>
                <li>⛰️ Hills</li>
            </ul>
        </div>

        <!-- RIGHT -->
        <div class="login-card">

            <h1>Welcome back 👋</h1>
            <p class="login-sub">Login to continue your booking.</p>

            @if(session('url.intended'))
                <div class="login-notice">🔒 Please login or register to continue booking.</div>
            @else
                <span></span>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                @csrf

                <div class="login-group">
                    <label for="loginEmail">Email</label>
                    <div class="login-input">
                        <input type="email" name="email" id="loginEmail" value="{{ old('email') }}" placeholder="you@example.com" required autofocus autocomplete="email">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3.5 7l8.5 6 8.5-6"/></svg>
                        </span>
                    </div>
                    @error('email') <div class="login-error">{{ $message }}</div> @enderror
                </div>

                <div class="login-group">
                    <label for="loginPassword">Password</label>
                    <div class="login-input">
                        <input type="password" name="password" id="loginPassword" placeholder="••••••••" required autocomplete="current-password">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        </span>
                        <button type="button" class="login-eye" id="loginEye" aria-label="Show password">👁️</button>
                    </div>
                    @error('password') <div class="login-error">{{ $message }}</div> @enderror
                </div>

                <label class="login-check">
                    <input type="checkbox" name="remember" value="1"> Remember me
                </label>

                <button type="submit" class="login-btn" id="loginBtn">Login →</button>
            </form>

            <div class="login-switch">
                New here? <a href="{{ route('register') }}">Create an account</a>
            </div>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
    var pw = document.getElementById('loginPassword');
    var eye = document.getElementById('loginEye');
    var form = document.getElementById('loginForm');
    var btn = document.getElementById('loginBtn');

    eye.addEventListener('click',function(){
        var show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        eye.textContent = show ? '🙈' : '👁️';
    });

    form.addEventListener('submit',function(){
        btn.classList.add('loading');
        btn.firstChild.textContent = 'Signing in';
    });
});
</script>

@endsection