@extends('layouts.app')

@section('title', 'Complete Profile | Beyond Drive+')
@section('body_class', 'solid')

@push('styles')
<style>
.ef{--navy:#0d2b45;--orange:#f47b20;--orange-d:#d9610c;--muted:#75808d;--line:#e3e9ef;--red:#c62828;--green:#16834e;
    background:#f5f7fa;min-height:80vh;padding:30px 18px 80px;color:#1b2733;overflow-x:clip}
.ef *{box-sizing:border-box}
.ef a{text-decoration:none}
.ef :focus-visible{outline:3px solid var(--orange);outline-offset:2px}
.ef-wrap{width:100%;max-width:820px;margin:0 auto}

/* hero */
.ef-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;padding:24px 26px;margin-bottom:18px;border-radius:20px;color:#fff;
    background:radial-gradient(circle at 92% 0%,rgba(244,123,32,.45),transparent 55%),var(--navy)}
.ef-hero h1{margin:0 0 4px;font-size:clamp(22px,3.2vw,30px);font-weight:800;line-height:1.2}
.ef-hero p{margin:0;color:#cbd8e4;font-size:14px;line-height:1.6;max-width:440px}
.ef-ring{--p:0;position:relative;width:86px;height:86px;flex-shrink:0;border-radius:50%;display:grid;place-items:center;
    background:conic-gradient(var(--orange) calc(var(--p) * 1%),rgba(255,255,255,.18) 0)}
.ef-ring::before{content:"";position:absolute;inset:8px;border-radius:50%;background:var(--navy)}
.ef-ring b{position:relative;font-size:19px;font-weight:800}

.ef-nav{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.ef-back{display:inline-flex;align-items:center;min-height:42px;padding:0 18px;border-radius:12px;border:1.5px solid var(--line);background:#fff;color:var(--navy);font-size:13px;font-weight:800;transition:.2s}
.ef-back:hover{border-color:var(--orange);color:var(--orange-d)}

.ef-flash{padding:13px 16px;margin-bottom:16px;border-radius:14px;background:#e9f8ee;border:1px solid #bfe8cf;color:var(--green);font-size:14px;font-weight:700}

.ef-card{padding:26px;margin-bottom:18px;border:1px solid #edf0f4;border-radius:20px;background:#fff;box-shadow:0 5px 18px rgba(13,43,69,.04)}
.ef-card h2{margin:0 0 4px;color:var(--navy);font-size:18px;font-weight:800}
.ef-card > p{margin:0 0 18px;color:var(--muted);font-size:13px}

/* photo */
.ef-photo{display:flex;align-items:center;gap:18px;flex-wrap:wrap}
.ef-av{width:92px;height:92px;flex-shrink:0;border-radius:50%;overflow:hidden;border:3px solid #ffd9bb;background:linear-gradient(135deg,#ffb36e,#f47b20);display:flex;align-items:center;justify-content:center;color:#fff;font-size:36px;font-weight:800;text-transform:uppercase}
.ef-av img{width:100%;height:100%;object-fit:cover;display:block}
.ef-photo-box{flex:1;min-width:220px}
.ef-photo-box input[type=file]{width:100%;padding:11px 12px;border:1.5px dashed #cdd6df;border-radius:12px;background:#fafbfc;font-size:13px}
.ef-remove{display:inline-flex;align-items:center;gap:8px;margin-top:10px;font-size:13px;font-weight:700;color:var(--red);cursor:pointer}
.ef-remove input{accent-color:var(--red);width:16px;height:16px}

/* fields */
.ef-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.ef-field{min-width:0}
.ef-field.full{grid-column:1/-1}
.ef-field label,.ef-label{display:block;margin-bottom:7px;color:#3b4856;font-size:13px;font-weight:700}
.ef-field label small,.ef-label small{font-weight:500;color:var(--muted)}
.ef-field input[type=text],.ef-field input[type=email],.ef-field input[type=tel],.ef-field input[type=date],.ef-field input[type=password],.ef-field select,.ef-field textarea{
    width:100%;height:50px;padding:0 15px;border:1.5px solid var(--line);border-radius:13px;background:#f9fafc;
    font:500 15px inherit;font-family:inherit;color:#1b2733;outline:0;transition:.2s}
.ef-field textarea{height:auto;padding:13px 15px;resize:vertical;line-height:1.6}
.ef-field input:focus,.ef-field select:focus,.ef-field textarea:focus{background:#fff;border-color:var(--orange);box-shadow:0 0 0 4px rgba(244,123,32,.13)}
.ef-err{margin-top:6px;color:var(--red);font-size:12px;font-weight:700}
.ef-count{margin-top:4px;text-align:right;color:var(--muted);font-size:11px;font-weight:700}

/* chips */
.ef-chips{display:flex;flex-wrap:wrap;gap:8px}
.ef-chip{position:relative;cursor:pointer}
.ef-chip input{position:absolute;opacity:0;pointer-events:none}
.ef-chip span{display:inline-block;padding:9px 16px;border-radius:30px;border:1.5px solid var(--line);background:#f9fafc;color:#3b4856;font-size:13px;font-weight:700;transition:.2s}
.ef-chip:hover span{border-color:#f0c9a6}
.ef-chip input:checked + span{background:var(--orange);border-color:var(--orange);color:#fff}
.ef-chip input:focus-visible + span{outline:3px solid var(--orange);outline-offset:2px}

/* buttons */
.ef-actions{display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:26px}
.ef-btn{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 32px;border:0;border-radius:14px;background:var(--orange);color:#fff;font:800 15px inherit;font-family:inherit;cursor:pointer;transition:.2s;box-shadow:0 10px 24px rgba(244,123,32,.3)}
.ef-btn:hover{background:var(--orange-d);transform:translateY(-2px)}
.ef-btn.navy{background:var(--navy);box-shadow:0 10px 24px rgba(13,43,69,.2)}
.ef-btn.navy:hover{background:#16466d}
.ef-btn.ghost{background:#fff;color:var(--navy);border:1.5px solid var(--line);box-shadow:none}
.ef-btn.ghost:hover{border-color:var(--orange);color:var(--orange-d);transform:none}
.ef-btn[disabled]{opacity:.65;cursor:wait;transform:none}

@media(max-width:600px){
    .ef{padding:18px 12px 55px}
    .ef-hero{padding:20px 18px;border-radius:16px}
    .ef-ring{width:70px;height:70px}
    .ef-ring b{font-size:16px}
    .ef-card{padding:20px 16px;border-radius:17px}
    .ef-grid{grid-template-columns:1fr}
    .ef-field input,.ef-field select,.ef-field textarea{font-size:16px}
    .ef-actions{flex-direction:column-reverse;align-items:stretch}
    .ef-actions .ef-btn{width:100%}
    .ef-back{width:100%;justify-content:center}
}
@media(prefers-reduced-motion:reduce){.ef-btn{transition:none}}
</style>
@endpush

@section('content')

@php
    $initial    = mb_substr(trim((string) ($user->name ?? 'U')), 0, 1);
    $profileUrl = route('profile.index');
    $selected   = old('travel_interests', $user->travel_interests ?? []);
    $selected   = is_array($selected) ? $selected : [];

    $checks = [$user->phone, $user->date_of_birth, $user->gender, $user->city, $user->state, $user->travel_interests, $user->about_me];
    $pct    = (int) round(collect($checks)->filter(fn ($v) => !empty($v))->count() / count($checks) * 100);
@endphp

<div class="ef">
<div class="ef-wrap">

    <header class="ef-hero">
        <div>
            <h1>{{ $pct < 100 ? 'Complete your profile' : 'Edit your profile' }}</h1>
            <p>Hi {{ \Illuminate\Support\Str::before($user->name, ' ') }}! Add your details below and press <b>Save profile</b>. Everything except name and email is optional.</p>
        </div>
        <div class="ef-ring" style="--p:{{ $pct }}" role="img" aria-label="Profile {{ $pct }}% complete"><b>{{ $pct }}%</b></div>
    </header>

    <div class="ef-nav">
        <a class="ef-back" href="{{ $profileUrl }}">← View my profile</a>
    </div>

    @if(session('success'))
        <div class="ef-flash" role="status">✓ {{ session('success') }}</div>
    @endif

    {{-- ============ PROFILE DETAILS ============ --}}
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="efForm">
        @csrf
        @method('PUT')

        <section class="ef-card">
            <h2>Profile photo</h2>
            <p>JPG, PNG or WebP, up to 2 MB.</p>

            <div class="ef-photo">
                <div class="ef-av" id="efAv">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/' . ltrim($user->profile_image, '/')) }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ $initial }}</span>
                    @endif
                </div>
                <div class="ef-photo-box">
                    <label class="ef-label" for="efPhoto">Upload photo</label>
                    <input type="file" name="profile_image" id="efPhoto" accept="image/png,image/jpeg,image/webp">
                    @error('profile_image') <div class="ef-err">{{ $message }}</div> @enderror
                    @if($user->profile_image)
                        <label class="ef-remove">
                            <input type="checkbox" name="remove_image" value="1" id="efRemove" @checked(old('remove_image'))>
                            Remove current photo
                        </label>
                    @endif
                </div>
            </div>
        </section>

        <section class="ef-card">
            <h2>Account</h2>
            <p>The name and email on your account.</p>

            <div class="ef-grid">
                <div class="ef-field">
                    <label for="efName">Full name</label>
                    <input type="text" name="name" id="efName" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    @error('name') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efEmail">Email</label>
                    <input type="email" name="email" id="efEmail" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    @error('email') <div class="ef-err">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="ef-card">
            <h2>Personal details</h2>
            <p>Optional, but it helps us personalise your trips.</p>

            <div class="ef-grid">
                <div class="ef-field">
                    <label for="efDob">Date of birth</label>
                    <input type="date" name="date_of_birth" id="efDob"
                           value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}"
                           min="1900-01-02" max="{{ now()->subDay()->format('Y-m-d') }}" autocomplete="bday">
                    @error('date_of_birth') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efGender">Gender</label>
                    <select name="gender" id="efGender">
                        <option value="">Select</option>
                        @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('gender', $user->gender) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    @error('gender') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field full">
                    <label for="efPhone">Phone</label>
                    <input type="tel" name="phone" id="efPhone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" autocomplete="tel">
                    @error('phone') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efCity">City</label>
                    <input type="text" name="city" id="efCity" value="{{ old('city', $user->city) }}" placeholder="Your city" autocomplete="address-level2">
                    @error('city') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efState">State</label>
                    <input type="text" name="state" id="efState" value="{{ old('state', $user->state) }}" placeholder="Your state" autocomplete="address-level1">
                    @error('state') <div class="ef-err">{{ $message }}</div> @enderror
                </div>
            </div>
        </section>

        <section class="ef-card">
            <h2>Travel interests</h2>
            <p>Pick anything you enjoy.</p>

            <div class="ef-chips">
                @foreach($interests as $interest)
                    <label class="ef-chip">
                        <input type="checkbox" name="travel_interests[]" value="{{ $interest }}" @checked(in_array($interest, $selected))>
                        <span>{{ $interest }}</span>
                    </label>
                @endforeach
            </div>
            @error('travel_interests') <div class="ef-err">{{ $message }}</div> @enderror
            @error('travel_interests.*') <div class="ef-err">{{ $message }}</div> @enderror

            <div class="ef-field" style="margin-top:20px">
                <label for="efAbout">About me</label>
                <textarea name="about_me" id="efAbout" rows="4" maxlength="500" placeholder="Tell us a little about yourself">{{ old('about_me', $user->about_me) }}</textarea>
                <div class="ef-count" id="efCount">0 / 500</div>
                @error('about_me') <div class="ef-err">{{ $message }}</div> @enderror
            </div>
        </section>

        <div class="ef-actions">
            <a class="ef-btn ghost" href="{{ $profileUrl }}">Cancel</a>
            <button type="submit" class="ef-btn" id="efSave">Save profile</button>
        </div>
    </form>

    {{-- ============ PASSWORD ============ --}}
    <form method="POST" action="{{ route('profile.password') }}">
        @csrf
        @method('PUT')

        <section class="ef-card">
            <h2>Change password</h2>
            <p>Use at least 6 characters.</p>

            <div class="ef-grid">
                <div class="ef-field full">
                    <label for="efCur">Current password</label>
                    <input type="password" name="current_password" id="efCur" required autocomplete="current-password">
                    @error('current_password', 'updatePassword') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efNew">New password</label>
                    <input type="password" name="password" id="efNew" required minlength="6" autocomplete="new-password">
                    @error('password', 'updatePassword') <div class="ef-err">{{ $message }}</div> @enderror
                </div>

                <div class="ef-field">
                    <label for="efConf">Confirm new password</label>
                    <input type="password" name="password_confirmation" id="efConf" required autocomplete="new-password">
                </div>
            </div>

            <div class="ef-actions" style="margin:18px 0 0">
                <button type="submit" class="ef-btn navy">Update password</button>
            </div>
        </section>
    </form>

</div>
</div>

@push('scripts')
<script>
(function(){
    var about = document.getElementById('efAbout'), count = document.getElementById('efCount');
    function upd(){ count.textContent = about.value.length + ' / 500'; }
    about.addEventListener('input', upd); upd();

    var photo = document.getElementById('efPhoto'), av = document.getElementById('efAv'), remove = document.getElementById('efRemove');
    photo.addEventListener('change', function(){
        var f = photo.files && photo.files[0];
        if(!f) return;
        if(f.size > 2 * 1024 * 1024){ alert('Photo must be 2 MB or smaller.'); photo.value = ''; return; }
        av.innerHTML = '';
        var img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.alt = 'New photo preview';
        av.appendChild(img);
        if(remove) remove.checked = false;
    });
    if(remove) remove.addEventListener('change', function(){ if(remove.checked) photo.value = ''; });

    document.getElementById('efForm').addEventListener('submit', function(){
        var b = document.getElementById('efSave');
        b.disabled = true; b.textContent = 'Saving...';
    });
})();
</script>
@endpush

@endsection