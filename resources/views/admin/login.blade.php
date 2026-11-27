<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Admin Login | Travel Tech Hub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{--navy:#06265d;--navy-dark:#03183d;--blue:#0b79bd;--orange:#f58220;--orange-light:#ff9c4a;--text:#202020;--muted:#6c7480}
        *{margin:0;padding:0;box-sizing:border-box}
        html,body{min-height:100%}
        body{font-family:'DM Sans',sans-serif;color:var(--text);background:var(--navy-dark);overflow-x:hidden}
        a{text-decoration:none;color:inherit}
        button,input{font-family:inherit}

        .wrap{min-height:100vh;display:grid;grid-template-columns:1.05fr 1fr}

        /* ---------- LEFT PANEL ---------- */
        .brand-panel{position:relative;overflow:hidden;padding:56px 7%;display:flex;flex-direction:column;justify-content:space-between;color:#fff;background:linear-gradient(145deg,var(--navy-dark),var(--navy) 60%,#0a4a8f)}
        .orb{position:absolute;border-radius:50%;filter:blur(60px);pointer-events:none;animation:float 10s ease-in-out infinite}
        .orb.o1{width:340px;height:340px;background:var(--orange);opacity:.28;top:-90px;right:-80px}
        .orb.o2{width:300px;height:300px;background:var(--blue);opacity:.4;bottom:-80px;left:-60px;animation-delay:-5s}
        .orb.o3{width:160px;height:160px;background:var(--orange-light);opacity:.18;top:48%;left:55%;animation-delay:-2s}
        @keyframes float{0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,36px)}}
        .grid-lines{position:absolute;inset:0;opacity:.07;background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:48px 48px;pointer-events:none}

        .brand{position:relative;z-index:2;font-family:'Playfair Display',serif;font-size:30px;font-weight:800;animation:fadeUp .8s both}
        .brand span{color:var(--orange)}
        .brand-copy{position:relative;z-index:2;max-width:480px}
        .tag{display:inline-flex;align-items:center;gap:9px;padding:8px 16px;margin-bottom:22px;border-radius:30px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(8px);font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;animation:fadeUp .8s .15s both}
        .tag i{width:8px;height:8px;border-radius:50%;background:var(--orange);animation:ping 1.8s infinite}
        @keyframes ping{0%{box-shadow:0 0 0 0 rgba(245,130,32,.7)}100%{box-shadow:0 0 0 12px rgba(245,130,32,0)}}
        .brand-copy h1{font-family:'Playfair Display',serif;font-size:clamp(38px,4.6vw,60px);line-height:1.05;margin-bottom:18px;animation:fadeUp .9s .25s both}
        .brand-copy h1 em{font-style:normal;color:var(--orange)}
        .brand-copy p{color:#c4d0e6;line-height:1.8;font-size:15px;margin-bottom:30px;animation:fadeUp .9s .4s both}
        .features{display:grid;gap:12px}
        .feature{display:flex;align-items:center;gap:14px;padding:14px 18px;border-radius:16px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(8px);transition:.35s;animation:fadeUp .9s both}
        .feature:nth-child(1){animation-delay:.55s}
        .feature:nth-child(2){animation-delay:.7s}
        .feature:hover{background:rgba(255,255,255,.14);transform:translateX(8px)}
        .feature b{width:42px;height:42px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:12px;background:var(--orange);font-size:18px}
        .feature strong{display:block;font-size:14px}
        .feature small{color:#b5c3dd;font-size:12px}
        .brand-foot{position:relative;z-index:2;font-size:12px;color:#8ea0c0}

        /* ---------- RIGHT PANEL ---------- */
        .form-panel{display:flex;align-items:center;justify-content:center;padding:40px 6%;background:#f4f6fa;position:relative}
        .card{width:min(440px,100%);background:#fff;border-radius:26px;padding:42px 38px;box-shadow:0 30px 80px rgba(6,38,93,.15);animation:cardIn .9s .2s cubic-bezier(.2,.7,.2,1) both;position:relative;overflow:hidden}
        .card::before{content:"";position:absolute;left:0;top:0;right:0;height:5px;background:linear-gradient(90deg,var(--navy),var(--blue),var(--orange))}
        @keyframes cardIn{from{opacity:0;transform:translateY(40px) scale(.96)}to{opacity:1;transform:none}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:none}}
        .lock{width:64px;height:64px;margin-bottom:22px;display:flex;align-items:center;justify-content:center;border-radius:20px;background:linear-gradient(135deg,var(--navy),var(--blue));color:#fff;font-size:28px;box-shadow:0 14px 30px rgba(6,38,93,.3);animation:bob 3.5s ease-in-out infinite}
        @keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
        .card h2{font-family:'Playfair Display',serif;font-size:34px;color:var(--navy);margin-bottom:8px}
        .card .sub{color:var(--muted);font-size:14px;line-height:1.6;margin-bottom:28px}

        .field{margin-bottom:18px}
        .field label{display:block;margin-bottom:8px;color:#4a5568;font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase}
        .input{position:relative;display:flex;align-items:center;background:#f6f8fb;border:1.5px solid #e3e8f0;border-radius:14px;transition:.3s}
        .input:hover{border-color:#c7d2e4}
        .input:focus-within{background:#fff;border-color:var(--blue);box-shadow:0 0 0 4px rgba(11,121,189,.12)}
        .input .ico{width:50px;text-align:center;font-size:17px;flex-shrink:0;transition:transform .4s cubic-bezier(.3,1.6,.5,1)}
        .input:focus-within .ico{transform:scale(1.2) rotate(-8deg)}
        .input input{flex:1;min-width:0;height:54px;border:0;outline:0;background:transparent;font-size:15px;font-weight:600;color:var(--navy)}
        .input input::placeholder{color:#a0aabb;font-weight:500}
        .eye{width:50px;height:54px;border:0;background:none;cursor:pointer;font-size:17px;opacity:.6;transition:.25s}
        .eye:hover{opacity:1;transform:scale(1.15)}

        .row{display:flex;align-items:center;justify-content:space-between;margin:4px 0 24px;font-size:13px}
        .check{display:flex;align-items:center;gap:9px;color:#4a5568;cursor:pointer;user-select:none}
        .check input{width:17px;height:17px;accent-color:var(--orange);cursor:pointer}

        .btn{position:relative;overflow:hidden;width:100%;height:56px;border:0;border-radius:14px;background:linear-gradient(135deg,var(--orange),var(--orange-light));color:#fff;font-size:15px;font-weight:800;letter-spacing:.4px;cursor:pointer;transition:.3s;box-shadow:0 14px 30px rgba(245,130,32,.35)}
        .btn::after{content:"";position:absolute;top:0;left:-80%;width:50%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.5),transparent);transform:skewX(-20deg);transition:left .7s}
        .btn:hover{transform:translateY(-3px);box-shadow:0 20px 40px rgba(245,130,32,.45)}
        .btn:hover::after{left:130%}
        .btn:disabled{cursor:wait;opacity:.9}
        .btn .spin{display:none;width:20px;height:20px;border:3px solid rgba(255,255,255,.4);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;margin:auto}
        .btn.loading .label{display:none}
        .btn.loading .spin{display:block}
        @keyframes spin{to{transform:rotate(360deg)}}

        .alert{display:none;align-items:center;gap:10px;margin-bottom:18px;padding:13px 16px;border-radius:12px;background:#fff1f0;border:1px solid #ffd0cc;color:#c0392b;font-size:13px;font-weight:700}
        .alert.show{display:flex;animation:fadeUp .4s both}
        .shake{animation:shake .5s}
        @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-10px)}40%,80%{transform:translateX(10px)}}

        .back{display:inline-flex;align-items:center;gap:8px;margin-top:24px;color:var(--muted);font-size:13px;font-weight:700;transition:.3s}
        .back:hover{color:var(--orange);transform:translateX(-5px)}

        /* success overlay */
        .success{position:absolute;inset:0;z-index:5;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;background:#fff;opacity:0;visibility:hidden;transition:.4s;text-align:center;padding:30px}
        .success.show{opacity:1;visibility:visible}
        .tick{width:84px;height:84px;border-radius:50%;background:#e6f8ec;display:flex;align-items:center;justify-content:center;font-size:40px;color:#1fa855;transform:scale(0);transition:transform .6s .1s cubic-bezier(.3,1.7,.5,1)}
        .success.show .tick{transform:scale(1)}
        .success h3{font-family:'Playfair Display',serif;font-size:28px;color:var(--navy)}
        .success p{color:var(--muted);font-size:14px}
        .bar{width:160px;height:4px;border-radius:4px;background:#e8edf5;overflow:hidden}
        .bar i{display:block;height:100%;width:0;background:var(--orange)}
        .success.show .bar i{animation:fill 1.4s linear forwards}
        @keyframes fill{to{width:100%}}

        /* ---------- RESPONSIVE ---------- */
        @media(max-width:980px){
            .wrap{grid-template-columns:1fr}
            .brand-panel{padding:34px 7% 40px}
            .brand-copy{max-width:none;margin-top:30px}
            .brand-copy p{margin-bottom:0}
            .features,.brand-foot{display:none}
            .form-panel{padding:34px 5% 50px;margin-top:-20px;border-radius:28px 28px 0 0}
        }
        @media(max-width:520px){
            .brand{font-size:25px}
            .brand-copy h1{font-size:34px}
            .card{padding:32px 22px;border-radius:22px}
            .card h2{font-size:29px}
            .row{flex-direction:column;align-items:flex-start;gap:12px}
        }
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
    </style>
</head>

<body>

<div class="wrap">

    {{-- ================= LEFT: BRAND ================= --}}
    <section class="brand-panel">
        <span class="orb o1"></span><span class="orb o2"></span><span class="orb o3"></span>
        <div class="grid-lines"></div>

        <a href="{{ url('/') }}" class="brand">Beyond<span>drive+</span></a>

        <div class="brand-copy">
            <div class="tag"><i></i> Admin Panel</div>
            <h1>Manage your <em>travel business</em> in one place.</h1>
            <p>Sign in to view client requests and manage tourist places across Odisha.</p>

            <div class="features">
                <div class="feature">
                    <b>📩</b>
                    <div><strong>Client Requests</strong><small>See and manage all booking requests</small></div>
                </div>
                <div class="feature">
                    <b>🗺️</b>
                    <div><strong>Tourist Places</strong><small>Add, edit and organise destinations</small></div>
                </div>
            </div>
        </div>

        <div class="brand-foot">© {{ date('Y') }} Travel Tech Hub. All Rights Reserved.</div>
    </section>


    {{-- ================= RIGHT: FORM ================= --}}
    <section class="form-panel">

        <div class="card" id="loginCard">

            <div class="lock">🔐</div>
            <h2>Admin Login</h2>
            <p class="sub">Enter your admin credentials to continue.</p>

            <div class="alert" id="alertBox"><span>⚠️</span><span id="alertText">Invalid email or password.</span></div>

            <form id="adminForm" novalidate>

                <div class="field">
                    <label for="email">Email Address</label>
                    <div class="input">
                        <span class="ico">✉️</span>
                        <input type="email" id="email" placeholder="Enter admin email" autocomplete="username" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input">
                        <span class="ico">🔑</span>
                        <input type="password" id="password" placeholder="Enter password" autocomplete="current-password" required>
                        <button type="button" class="eye" id="eyeBtn" aria-label="Show password">👁️</button>
                    </div>
                </div>

                <div class="row">
                    <label class="check"><input type="checkbox" id="remember" checked> Keep me signed in</label>
                </div>

                <button type="submit" class="btn" id="loginBtn">
                    <span class="label">Login to Admin →</span>
                    <span class="spin"></span>
                </button>

            </form>

            <a href="{{ url('/') }}" class="back">← Back to website</a>

            {{-- success overlay --}}
            <div class="success" id="success">
                <div class="tick">✓</div>
                <h3>Welcome, Admin!</h3>
                <p>Redirecting to Client Requests…</p>
                <div class="bar"><i></i></div>
            </div>

        </div>

    </section>

</div>

<script>
    /* ---------- ADMIN CREDENTIALS ---------- */
    const ADMIN_EMAIL = 'admin@123gmail.com';
    const ADMIN_PASSWORD = '123456';
    const STORAGE_KEY = 'tth_admin';
    const REDIRECT_URL = "{{ url('/admin/bookings') }}";

    /* already logged in -> go straight to client requests */
    if (localStorage.getItem(STORAGE_KEY) === '1' || sessionStorage.getItem(STORAGE_KEY) === '1') {
        window.location.replace(REDIRECT_URL);
    }

    const form = document.getElementById('adminForm');
    const card = document.getElementById('loginCard');
    const alertBox = document.getElementById('alertBox');
    const alertText = document.getElementById('alertText');
    const btn = document.getElementById('loginBtn');
    const pass = document.getElementById('password');

    /* show / hide password */
    document.getElementById('eyeBtn').addEventListener('click', function () {
        const show = pass.type === 'password';
        pass.type = show ? 'text' : 'password';
        this.textContent = show ? '🙈' : '👁️';
    });

    function showError(msg) {
        alertText.textContent = msg;
        alertBox.classList.add('show');
        card.classList.remove('shake');
        void card.offsetWidth;           /* restart animation */
        card.classList.add('shake');
        btn.disabled = false;
        btn.classList.remove('loading');
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        alertBox.classList.remove('show');

        const email = document.getElementById('email').value.trim().toLowerCase();
        const password = pass.value;

        if (!email || !password) { showError('Please enter email and password.'); return; }

        btn.disabled = true;
        btn.classList.add('loading');

        setTimeout(function () {
            if (email === ADMIN_EMAIL && password === ADMIN_PASSWORD) {

                const keep = document.getElementById('remember').checked;
                (keep ? localStorage : sessionStorage).setItem(STORAGE_KEY, '1');

                document.getElementById('success').classList.add('show');
                setTimeout(() => window.location.href = REDIRECT_URL, 1500);

            } else {
                showError('Invalid email or password.');
            }
        }, 700);
    });
</script>

</body>
</html>