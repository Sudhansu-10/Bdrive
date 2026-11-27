{{-- $package = null (create) ya Package (edit) --}}
@php $p = $package ?? null; @endphp

<style>
.pf-wrap{max-width:1150px;margin:40px auto;padding:0 20px}
.pf-wrap *{box-sizing:border-box}
.pf-card{background:#fff;border-radius:18px;padding:30px;box-shadow:0 15px 50px rgba(0,0,0,.08)}
.pf-head h1{margin:0;color:#06265d;font-size:clamp(24px,3vw,30px);font-weight:800}
.pf-head p{margin:8px 0 26px;color:#777;font-size:13px}
.pf-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.pf-group{display:flex;flex-direction:column;gap:7px;min-width:0}
.pf-group.full{grid-column:1/-1}
.pf-group label{font-size:13px;font-weight:700;color:#333}
.pf-group input,.pf-group select,.pf-group textarea{width:100%;border:1px solid #ddd;border-radius:9px;padding:12px 13px;font-size:13px;outline:none;background:#fff;font-family:inherit;transition:.25s}
.pf-group input:focus,.pf-group select:focus,.pf-group textarea:focus{border-color:#f58220;box-shadow:0 0 0 3px rgba(245,130,32,.08)}
.pf-group textarea{min-height:110px;resize:vertical}
.pf-hint{font-size:11px;color:#999}
.pf-title{grid-column:1/-1;margin-top:12px;padding-bottom:10px;border-bottom:1px solid #eee;color:#06265d;font-size:18px;font-weight:800}
.pf-img{background:#fafafa;border:1px solid #e5e5e5;border-radius:12px;padding:14px}
.pf-img input[type=file]{background:#fff;padding:9px}
.pf-prev{margin-top:8px;width:100%;height:150px;border-radius:9px;overflow:hidden;background:#eee;display:flex;align-items:center;justify-content:center;color:#999;font-size:11px}
.pf-prev img{width:100%;height:100%;object-fit:cover}
.pf-check{display:flex;align-items:center;gap:10px;font-weight:700}
.pf-check input{width:18px;height:18px;accent-color:#f58220}
.pf-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.pf-btn{border:0;padding:14px 30px;border-radius:9px;background:#f58220;color:#fff;font-weight:800;cursor:pointer;font-size:13px;font-family:inherit;transition:.25s}
.pf-btn:hover{background:#d9670c}
.pf-back{padding:14px 24px;border-radius:9px;background:#eee;color:#333;font-weight:800;font-size:13px;text-decoration:none}
.pf-err{background:#fff0f0;border:1px solid #ffcccc;color:#c62828;padding:14px;border-radius:10px;margin-bottom:20px;font-size:13px}
.pf-err ul{margin:6px 0 0;padding-left:20px}
@media(max-width:760px){
    .pf-wrap{margin:20px auto;padding:0 12px}
    .pf-card{padding:20px 15px;border-radius:14px}
    .pf-grid{grid-template-columns:minmax(0,1fr)}
}
</style>

<div class="pf-wrap">
<div class="pf-card">

    <div class="pf-head">
        <h1>{{ $p ? 'Edit Package' : 'Add Package' }}</h1>
        <p>Odisha tour package ki details bharein. Price sab text (char) field hain.</p>
    </div>

    @if($errors->any())
        <div class="pf-err">
            <strong>Please fix the following errors:</strong>
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $p ? route('admin.packages.update', $p) : route('admin.packages.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($p) @method('PUT') @endif

        <div class="pf-grid">

            <div class="pf-title">Basic Information</div>

            <div class="pf-group">
                <label for="package_type">Package Type *</label>
                <select name="package_type" id="package_type" required>
                    <option value="">Select Type</option>
                    @foreach(config('odisha.package_types') as $t)
                        <option value="{{ $t }}" {{ old('package_type', $p->package_type ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pf-group">
                <label for="tag_label">Tag / Label</label>
                <input type="text" id="tag_label" name="tag_label" value="{{ old('tag_label', $p->tag_label ?? '') }}" placeholder="Odisha Tour 01">
            </div>

            <div class="pf-group full">
                <label for="title">Package Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $p->title ?? '') }}" placeholder="Odisha Golden Triangle" required>
            </div>

            <div class="pf-group">
                <label for="route_text">Route</label>
                <input type="text" id="route_text" name="route_text" value="{{ old('route_text', $p->route_text ?? '') }}" placeholder="Bhubaneswar→Puri→Konark→Pipili">
            </div>

            <div class="pf-group">
                <label for="duration">Duration</label>
                <input type="text" id="duration" name="duration" value="{{ old('duration', $p->duration ?? '') }}" placeholder="4 days / 3 nights">
            </div>

            <div class="pf-group full">
                <label for="short_description">Short Description (card par dikhegi)</label>
                <textarea id="short_description" name="short_description" maxlength="600" style="min-height:80px"
                    placeholder="Explore Bhubaneswar, Puri, Konark, Pipili and nearby attractions with this regional Odisha tour.">{{ old('short_description', $p->short_description ?? '') }}</textarea>
            </div>

            <div class="pf-group full">
                <label for="description">Full Details (View More page par dikhegi)</label>
                <textarea id="description" name="description" style="min-height:160px"
                    placeholder="Day wise plan, inclusions, exclusions...">{{ old('description', $p->description ?? '') }}</textarea>
            </div>


            <div class="pf-title">Location &amp; Contact</div>

            <div class="pf-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="{{ old('location', $p->location ?? '') }}" placeholder="Bhubaneswar, Puri, Konark">
            </div>

            <div class="pf-group">
                <label for="area">Area / Region</label>
                <input type="text" id="area" name="area" value="{{ old('area', $p->area ?? '') }}" placeholder="Coastal Odisha">
            </div>

            <div class="pf-group">
                <label for="district">District</label>
                <select name="district" id="district">
                    <option value="">Select District</option>
                    @foreach(config('odisha.districts') as $d)
                        <option value="{{ $d }}" {{ old('district', $p->district ?? '') === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pf-group">
                <label for="contact_no">Phone No.</label>
                <input type="text" id="contact_no" name="contact_no" value="{{ old('contact_no', $p->contact_no ?? '') }}" placeholder="+91 70776 89719">
            </div>


            <div class="pf-title">Price (text field)</div>

            <div class="pf-group">
                <label for="old_price">Old Price</label>
                <input type="text" id="old_price" name="old_price" value="{{ old('old_price', $p->old_price ?? '') }}" placeholder="up to ₹9,499">
                <span class="pf-hint">Card par kata hua dikhega</span>
            </div>

            <div class="pf-group">
                <label for="price">Price</label>
                <input type="text" id="price" name="price" value="{{ old('price', $p->price ?? '') }}" placeholder="₹7,999">
            </div>

            <div class="pf-group full">
                <label for="price_note">Price Note</label>
                <input type="text" id="price_note" name="price_note" value="{{ old('price_note', $p->price_note ?? 'Estimated price / person') }}" placeholder="Estimated price / person">
            </div>


            <div class="pf-title">Package Images (4)</div>

            @for($i = 1; $i <= 4; $i++)
                @php $img = $p->{'image_' . $i} ?? null; @endphp
                <div class="pf-group pf-img">
                    <label for="image_{{ $i }}">Image {{ $i }}</label>
                    <input type="file" id="image_{{ $i }}" name="image_{{ $i }}" accept="image/jpeg,image/png,image/webp" data-prev="prev_{{ $i }}">
                    <span class="pf-hint">JPG, PNG or WEBP — Max 5MB{{ $p ? ' · naya chunne par purani replace hogi' : '' }}</span>
                    <div class="pf-prev" id="prev_{{ $i }}">
                        @if($img)
                            <img src="{{ asset('storage/' . $img) }}" alt="Image {{ $i }}">
                        @else
                            No image
                        @endif
                    </div>
                </div>
            @endfor


            <div class="pf-group full">
                <label class="pf-check">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $p->is_active ?? true) ? 'checked' : '' }}>
                    Active (website par dikhao)
                </label>
            </div>

        </div>

        <div class="pf-actions">
            <button type="submit" class="pf-btn">{{ $p ? 'Update Package' : 'Add Package' }}</button>
            <a href="{{ route('admin.packages.index') }}" class="pf-back">Cancel</a>
        </div>
    </form>

</div>
</div>

<script>
document.querySelectorAll('input[type=file][data-prev]').forEach(function(inp){
    inp.addEventListener('change', function(){
        var box = document.getElementById(inp.dataset.prev), f = inp.files && inp.files[0];
        if(!f || !f.type.startsWith('image/')) return;
        var r = new FileReader();
        r.onload = function(e){ box.innerHTML = '<img src="' + e.target.result + '" alt="Preview">'; };
        r.readAsDataURL(f);
    });
});
</script>