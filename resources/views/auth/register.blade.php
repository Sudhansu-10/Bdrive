@extends('layouts.app')

@section('title', 'Register | Odisha Tourism')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=DM+Sans:wght@400;500;700&display=swap');

/* =========================================================
   REGISTER PAGE (name, email, password only)
========================================================= */
.register-page{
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
.register-page *{box-sizing:border-box}
.register-page :focus-visible{outline:3px solid var(--orange);outline-offset:2px}

.register-shell{
    width:100%;max-width:1020px;
    display:grid;grid-template-columns:1fr 1fr;
    background:#fff;border-radius:30px;overflow:hidden;
    box-shadow:0 34px 90px rgba(27,20,14,.18);
    animation:registerPop .8s cubic-bezier(.2,.8,.2,1) both;
}

/* ---------- LEFT: TRAVEL PHOTO ---------- */
.register-visual{
    position:relative;isolation:isolate;
    min-height:600px;padding:38px;
    display:flex;flex-direction:column;justify-content:flex-end;
    color:#fff;overflow:hidden;
    background:linear-gradient(140deg,#5a2a0c,#d9610c);
}
.register-photo{
    position:absolute;inset:0;z-index:-3;width:100%;height:100%;object-fit:cover;
    transform:scale(1.04);animation:registerZoom 22s ease-in-out infinite alternate;
}
.register-visual::before{
    content:"";position:absolute;inset:0;z-index:-2;
    background:
        linear-gradient(to top,rgba(20,12,6,.92) 0%,rgba(20,12,6,.45) 48%,rgba(20,12,6,.12) 100%),
        radial-gradient(circle at 85% 12%,rgba(244,123,32,.35),transparent 45%);
}
.register-route{position:absolute;left:0;top:0;z-index:-1;width:100%;height:62%;pointer-events:none;opacity:.8}
.register-route path{fill:none;stroke:rgba(255,255,255,.7);stroke-width:2;stroke-dasharray:2 9;stroke-linecap:round}
.register-plane{
    position:absolute;right:11%;top:11%;font-size:26px;
    transform:rotate(-12deg);animation:registerFloat 6s ease-in-out infinite;
    filter:drop-shadow(0 6px 10px rgba(0,0,0,.35));
}
.register-stamp{
    position:absolute;top:26px;left:26px;width:104px;height:104px;
    color:rgba(255,255,255,.92);transform:rotate(-10deg);
    animation:registerUp .9s .4s cubic-bezier(.2,.8,.2,1) both;
}
.register-stamp svg{width:100%;height:100%;display:block}

.register-visual-tag{
    display:inline-flex;align-items:center;gap:8px;width:max-content;
    background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);
    backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
    padding:8px 15px;border-radius:50px;font-size:12px;font-weight:700;margin-bottom:16px;
}
.register-visual-tag::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--orange);box-shadow:0 0 12px var(--orange)}
.register-visual h2{
    margin:0 0 12px;font-family:var(--head);
    font-size:clamp(30px,3.6vw,46px);line-height:1.02;letter-spacing:-1.6px;font-weight:800;max-width:420px;
}
.register-visual h2 em{color:#ff9c4a;font-style:normal}

.register-trip{
    margin:0 0 20px;padding:16px 18px;border-radius:20px;max-width:340px;
    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.26);
    backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);
}
.register-trip b{display:block;font-size:12px;font-weight:700;color:rgba(255,255,255,.75);margin-bottom:10px}
.register-trip ol{list-style:none;margin:0;padding:0;position:relative}
.register-trip ol::before{content:"";position:absolute;left:5px;top:8px;bottom:8px;border-left:2px dotted rgba(255,255,255,.55)}
.register-trip li{position:relative;padding:5px 0 5px 24px;font-size:14px;font-weight:700}
.register-trip li::before{content:"";position:absolute;left:0;top:50%;margin-top:-6px;width:12px;height:12px;border-radius:50%;background:var(--orange);box-shadow:0 0 0 3px rgba(244,123,32,.35)}
.register-trip li small{font-weight:500;opacity:.7;margin-left:6px}

.register-perks{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.register-perks li{display:flex;align-items:center;gap:10px;font-size:13px;color:rgba(255,255,255,.88);animation:registerUp .7s ease both}
.register-perks li:nth-child(1){animation-delay:.5s}
.register-perks li:nth-child(2){animation-delay:.65s}
.register-perks li:nth-child(3){animation-delay:.8s}
.register-perks li span{width:24px;height:24px;flex-shrink:0;display:grid;place-items:center;border-radius:50%;background:var(--orange);font-size:11px;font-weight:800}

/* ---------- RIGHT: FORM ---------- */
.register-card{padding:44px;display:flex;flex-direction:column;justify-content:center;background:#fff}
.register-card > *{animation:registerUp .7s cubic-bezier(.2,.8,.2,1) both}
.register-card > *:nth-child(1){animation-delay:.12s}
.register-card > *:nth-child(2){animation-delay:.19s}
.register-card > *:nth-child(3){animation-delay:.26s}
.register-card > *:nth-child(4){animation-delay:.33s}
.register-card > *:nth-child(5){animation-delay:.40s}

.register-card h1{margin:0 0 6px;font-family:var(--head);font-size:36px;font-weight:800;letter-spacing:-1.4px;line-height:1.05;color:var(--ink)}
.register-sub{color:var(--muted);font-size:14px;line-height:1.6;margin:0 0 22px}

.register-notice{
    display:flex;align-items:center;gap:10px;
    background:#fff4ea;color:#b45309;border:1px solid #fde0c2;
    padding:12px 14px;border-radius:14px;font-size:13px;font-weight:700;margin-bottom:18px;
}

.register-group{margin-bottom:16px;position:relative}
.register-group label{display:block;font-size:13px;font-weight:700;color:#4a4036;margin-bottom:7px}

.register-input{position:relative}
.register-input .ico{
    position:absolute;left:15px;top:50%;transform:translateY(-50%);
    width:20px;height:20px;color:#a89c8e;pointer-events:none;transition:color .25s;display:flex;
}
.register-input .ico svg{width:100%;height:100%}
.register-input:focus-within .ico{color:var(--orange)}
.register-input input{
    width:100%;height:54px;padding:0 48px 0 48px;
    border:1.5px solid var(--line);border-radius:15px;
    font:500 15px var(--body);color:var(--ink);
    background:var(--sand);outline:0;transition:.25s;
}
.register-input input::placeholder{color:#b1a699}
.register-input input:hover{border-color:#e2cfb5}
.register-input input:focus{background:#fff;border-color:var(--orange);box-shadow:0 0 0 4px rgba(244,123,32,.14)}

.register-eye{
    position:absolute;right:7px;top:50%;transform:translateY(-50%);
    width:42px;height:42px;border:0;background:transparent;cursor:pointer;
    font-size:16px;border-radius:50%;transition:.2s;
}
.register-eye:hover{background:rgba(27,20,14,.06)}

.register-error{color:#c62828;font-size:12px;margin-top:6px;font-weight:700;animation:registerShake .4s}

.register-strength{display:flex;gap:5px;margin-top:8px}
.register-strength i{flex:1;height:4px;border-radius:4px;background:#ebe3d6;transition:.35s}
.register-strength.s1 i:nth-child(-n+1){background:#e53935}
.register-strength.s2 i:nth-child(-n+2){background:#fb8c00}
.register-strength.s3 i:nth-child(-n+3){background:#fdd835}
.register-strength.s4 i:nth-child(-n+4){background:#16b45f}
.register-strength-text{font-size:11px;color:var(--muted);margin-top:5px;font-weight:700;min-height:14px}

.register-btn{
    position:relative;overflow:hidden;width:100%;min-height:58px;margin-top:6px;
    border:0;border-radius:16px;
    background:linear-gradient(135deg,var(--orange),var(--orange-d));
    color:#fff;font:800 15px var(--body);cursor:pointer;transition:.3s;
    box-shadow:0 14px 32px rgba(244,123,32,.34);
}
.register-btn::before{
    content:"";position:absolute;top:0;left:-120%;width:60%;height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.45),transparent);
    transform:skewX(-20deg);transition:.7s;
}
.register-btn:hover{transform:translateY(-3px);box-shadow:0 20px 42px rgba(244,123,32,.44)}
.register-btn:hover::before{left:140%}
.register-btn:active{transform:translateY(-1px)}
.register-btn.loading{pointer-events:none;opacity:.85}
.register-btn.loading::after{
    content:"";display:inline-block;width:15px;height:15px;margin-left:10px;
    border:2px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;
    vertical-align:-3px;animation:registerSpin .7s linear infinite;
}

.register-switch{text-align:center;margin-top:20px;padding-top:18px;border-top:1px dashed var(--line);font-size:14px;color:var(--muted)}
.register-switch a{color:var(--orange-d);font-weight:800;text-decoration:none}
.register-switch a:hover{text-decoration:underline}

/* ---------- ANIMATIONS ---------- */
@keyframes registerPop{from{opacity:0;transform:translateY(40px) scale(.97)}to{opacity:1;transform:none}}
@keyframes registerUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
@keyframes registerFloat{0%,100%{transform:translateY(0) rotate(-12deg)}50%{transform:translateY(-14px) rotate(-12deg)}}
@keyframes registerZoom{from{transform:scale(1.04)}to{transform:scale(1.16)}}
@keyframes registerShake{0%,100%{transform:translateX(0)}25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}
@keyframes registerSpin{to{transform:rotate(360deg)}}

/* ---------- RESPONSIVE ---------- */
@media(max-width:900px){
    .register-page{padding:28px 14px;align-items:flex-start}
    .register-shell{grid-template-columns:1fr;max-width:520px}
    .register-visual{min-height:220px;padding:24px}
    .register-visual h2{font-size:28px;margin:0;max-width:300px}
    .register-stamp{width:78px;height:78px;top:18px;left:auto;right:18px}
    .register-plane,.register-trip,.register-perks{display:none}
    .register-route{height:100%}
    .register-card{padding:32px 26px 28px}
}
@media(max-width:480px){
    .register-page{padding:0;min-height:calc(100vh - 64px);background:#fff}
    .register-shell{border-radius:0;box-shadow:none;max-width:none}
    .register-visual{min-height:190px;padding:20px}
    .register-visual h2{font-size:25px}
    .register-card{padding:26px 18px 32px}
    .register-card h1{font-size:30px}
    .register-input input{height:54px;font-size:16px}
}
@media(max-height:560px) and (orientation:landscape){
    .register-visual{min-height:0}
}
@media (prefers-reduced-motion:reduce){
    *{animation:none !important;transition:none !important}
}
</style>

<div class="register-page">
    <div class="register-shell">

        <!-- LEFT -->
        <div class="register-visual">
            <img class="register-photo"
                 src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1400&q=80"
                 alt="Travel landscape in India" decoding="async" onerror="this.style.display='none'">

            <svg class="register-route" viewBox="0 0 400 360" preserveAspectRatio="none" aria-hidden="true">
                <path d="M20 330 C 110 150, 230 330, 370 60"/>
            </svg>
            <span class="register-plane" aria-hidden="true">✈️</span>

            <div class="register-stamp" aria-hidden="true">
                <svg viewBox="0 0 120 120" fill="none" stroke="currentColor">
                    <defs><path id="registerStampArc" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/></defs>
                    <circle cx="60" cy="60" r="57" stroke-width="2" stroke-dasharray="3 4"/>
                    <circle cx="60" cy="60" r="31" stroke-width="1.5"/>
                    <text fill="currentColor" stroke="none" font-size="10" font-weight="700" letter-spacing="2.2" font-family="DM Sans,sans-serif">
                        <textPath href="#registerStampArc">NEW TRAVELLER • WELCOME ABOARD •</textPath>
                    </text>
                    <text x="60" y="65" text-anchor="middle" fill="currentColor" stroke="none" font-size="13" font-weight="800" font-family="Bricolage Grotesque,sans-serif">Odisha</text>
                </svg>
            </div>

            <span class="register-visual-tag">Join Odisha Tourism</span>
            <h2>Create your account, explore <em>Odisha.</em></h2>

            <div class="register-trip" aria-hidden="true">
                <b>Popular first trip</b>
                <ol>
                    <li>Bhubaneswar <small>temple city</small></li>
                    <li>Puri <small>beach &amp; Jagannath</small></li>
                    <li>Konark <small>Sun Temple</small></li>
                </ol>
            </div>

            <ul class="register-perks">
                <li><span>✓</span> Book stays and experiences in minutes</li>
                <li><span>✓</span> Track all your bookings in one place</li>
                <li><span>✓</span> Handpicked destinations across Odisha</li>
            </ul>
        </div>

        <!-- RIGHT -->
        <div class="register-card">

            <h1>Create account ✨</h1>
            <p class="register-sub">Sign up in seconds. You can complete your profile after logging in.</p>

            @if(session('url.intended'))
                <div class="register-notice">🔒 Please register or login to continue booking.</div>
            @else
                <span></span>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" id="registerForm">
                @csrf

                <div class="register-group">
                    <label for="regName">Full Name</label>
                    <div class="register-input">
                        <input type="text" name="name" id="regName" value="{{ old('name') }}" placeholder="Your name" required autofocus autocomplete="name">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
                        </span>
                    </div>
                    @error('name') <div class="register-error">{{ $message }}</div> @enderror
                </div>

                <div class="register-group">
                    <label for="regEmail">Email</label>
                    <div class="register-input">
                        <input type="email" name="email" id="regEmail" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3.5 7l8.5 6 8.5-6"/></svg>
                        </span>
                    </div>
                    @error('email') <div class="register-error">{{ $message }}</div> @enderror
                </div>

                <div class="register-group">
                    <label for="regPassword">Password</label>
                    <div class="register-input">
                        <input type="password" name="password" id="regPassword" placeholder="Min 8 characters" required minlength="6" autocomplete="new-password">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        </span>
                        <button type="button" class="register-eye" id="regEye" aria-label="Show password">👁️</button>
                    </div>
                    <div class="register-strength" id="regStrength"><i></i><i></i><i></i><i></i></div>
                    <div class="register-strength-text" id="regStrengthText"></div>
                    @error('password') <div class="register-error">{{ $message }}</div> @enderror
                </div>

                <div class="register-group">
                    <label for="regConfirm">Confirm Password</label>
                    <div class="register-input">
                        <input type="password" name="password_confirmation" id="regConfirm" placeholder="Repeat password" required autocomplete="new-password">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6l8-3z"/><path d="M9 12l2.2 2.2L15.5 10"/></svg>
                        </span>
                    </div>
                    <div class="register-strength-text" id="regMatch"></div>
                </div>

                <button type="submit" class="register-btn" id="registerBtn">Create Account →</button>
            </form>

            <div class="register-switch">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </div>

        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',function(){
    var pw = document.getElementById('regPassword');
    var cf = document.getElementById('regConfirm');
    var eye = document.getElementById('regEye');
    var bar = document.getElementById('regStrength');
    var txt = document.getElementById('regStrengthText');
    var match = document.getElementById('regMatch');
    var form = document.getElementById('registerForm');
    var btn = document.getElementById('registerBtn');

    eye.addEventListener('click',function(){
        var show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        cf.type = pw.type;
        eye.textContent = show ? '🙈' : '👁️';
    });

    pw.addEventListener('input',function(){
        var v = pw.value, s = 0;
        if(v.length >= 6) s++;
        if(v.length >= 10) s++;
        if(/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
        if(/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
        if(v.length === 0) s = 0;

        bar.className = 'register-strength' + (s ? ' s' + s : '');
        txt.textContent = ['','Weak','Okay','Good','Strong'][s];
        checkMatch();
    });

    function checkMatch(){
        if(!cf.value){ match.textContent = ''; return; }
        var ok = pw.value === cf.value;
        match.textContent = ok ? '✓ Passwords match' : '✕ Not matching';
        match.style.color = ok ? '#16b45f' : '#c62828';
    }
    cf.addEventListener('input',checkMatch);

    form.addEventListener('submit',function(){
        btn.classList.add('loading');
        btn.firstChild.textContent = 'Creating account';
    });
});
</script>

@endsection