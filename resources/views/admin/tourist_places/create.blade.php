@extends('layouts.app')

@section('content')

<style>

.admin-wrap{
    max-width:1150px;
    margin:40px auto;
    padding:20px;
}

.admin-card{
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 50px rgba(0,0,0,.08);
}

.admin-header{
    margin-bottom:30px;
}

.admin-header h1{
    margin:0;
    color:#06265d;
    font-size:30px;
    font-weight:800;
}

.admin-header p{
    margin:8px 0 0;
    color:#777;
    font-size:13px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
}

.form-group.full{
    grid-column:1/-1;
}

.form-group label{
    font-size:13px;
    font-weight:700;
    color:#333;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    box-sizing:border-box;
    border:1px solid #ddd;
    border-radius:9px;
    padding:12px 13px;
    font-size:13px;
    outline:none;
    background:#fff;
    transition:.25s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    border-color:#f58220;
    box-shadow:0 0 0 3px rgba(245,130,32,.08);
}

.form-group textarea{
    min-height:110px;
    resize:vertical;
}

.section-title{
    grid-column:1/-1;
    margin-top:15px;
    padding-bottom:10px;
    border-bottom:1px solid #eee;
    color:#06265d;
    font-size:18px;
    font-weight:800;
}

.stay-fields{
    grid-column:1/-1;
    display:none;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.stay-fields.active{
    display:grid;
}

/* IMAGE */

.image-box{
    background:#fafafa;
    border:1px solid #e5e5e5;
    border-radius:12px;
    padding:16px;
    transition:.25s;
}

.image-box:hover{
    border-color:#f58220;
    transform:translateY(-2px);
}

.image-box input[type="file"]{
    padding:10px;
    cursor:pointer;
    background:#fff;
}

.image-note{
    font-size:11px;
    color:#999;
}

.image-preview{
    display:none;
    width:100%;
    height:160px;
    margin-top:10px;
    overflow:hidden;
    border-radius:9px;
    background:#eee;
}

.image-preview img{
    width:100%;
    height:100%;
    object-fit:cover;
}

/* AVAILABLE */

.available-row{
    display:flex;
    align-items:center;
    gap:10px;
}

.available-row input{
    width:18px;
    height:18px;
    accent-color:#f58220;
}

/* BUTTON */

.submit-btn{
    margin-top:30px;
    border:0;
    padding:14px 30px;
    border-radius:9px;
    background:#f58220;
    color:#fff;
    font-weight:800;
    cursor:pointer;
    transition:.25s;
}

.submit-btn:hover{
    background:#d9670c;
    transform:translateY(-2px);
}

/* ERROR */

.error-box{
    background:#fff0f0;
    border:1px solid #ffcccc;
    color:#c62828;
    padding:14px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:13px;
}

.error-box ul{
    margin:0;
    padding-left:20px;
}

/* MOBILE */

@media(max-width:700px){

    .admin-wrap{
        margin:20px auto;
        padding:10px;
    }

    .admin-card{
        padding:20px 15px;
        border-radius:14px;
    }

    .admin-header h1{
        font-size:24px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }

    .form-group.full{
        grid-column:auto;
    }

    .section-title{
        grid-column:auto;
    }

    .stay-fields.active{
        grid-column:auto;
        grid-template-columns:1fr;
    }

}

</style>


<div class="admin-wrap">

    <div class="admin-card">


        {{-- HEADER --}}

        <div class="admin-header">

            <h1>
                Add Destination
            </h1>

            <p>
                Add Stay, Experience or Explore destination.
            </p>

        </div>


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="error-box">

                <strong>
                    Please fix the following errors:
                </strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- FORM --}}

        <form
            action="{{ route('admin.tourist-places.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="form-grid">


                {{-- =====================================
                     BASIC INFORMATION
                ====================================== --}}

                <div class="section-title">
                    Basic Information
                </div>


                {{-- CATEGORY --}}

                <div class="form-group">

                    <label>
                        Category *
                    </label>

                    <select
                        name="category"
                        id="category"
                        required
                    >

                        <option value="">
                            Select Category
                        </option>

                        <option
                            value="stay"
                            {{ old('category') == 'stay' ? 'selected' : '' }}
                        >
                            Stay
                        </option>

                        <option
                            value="experience"
                            {{ old('category') == 'experience' ? 'selected' : '' }}
                        >
                            Experience
                        </option>

                        <option
                            value="explore"
                            {{ old('category') == 'explore' ? 'selected' : '' }}
                        >
                            Explore
                        </option>

                    </select>

                </div>


                {{-- DISTRICT --}}
<div class="form-group">
    <label for="district">District *</label>
    <select name="district" id="district" required>
        <option value="">Select District</option>
        @foreach(config('odisha.districts') as $d)
            <option value="{{ $d }}" {{ old('district') === $d ? 'selected' : '' }}>{{ $d }}</option>
        @endforeach
    </select>
</div>

{{-- DESTINATION TYPE --}}
<div class="form-group">
    <label for="destination_type">Destination Type *</label>
    <select name="destination_type" id="destination_type" required>
        <option value="">Select Destination Type</option>
        @foreach(config('odisha.destination_types') as $t)
            <option value="{{ $t }}" {{ old('destination_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
        @endforeach
    </select>
</div>


                {{-- NAME --}}

                <div class="form-group">

                    <label>
                        Name *
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Puri Beach"
                        required
                    >

                </div>


                {{-- CITY --}}

                <div class="form-group">

                    <label>
                        City
                    </label>

                    <input
                        type="text"
                        name="city"
                        value="{{ old('city') }}"
                        placeholder="Puri"
                    >

                </div>


                {{-- AREA --}}

                <div class="form-group">

                    <label>
                        Area
                    </label>

                    <input
                        type="text"
                        name="area"
                        value="{{ old('area') }}"
                        placeholder="Sea Beach"
                    >

                </div>


                {{-- STATE --}}

                <div class="form-group">

                    <label>
                        State
                    </label>

                    <input
                        type="text"
                        name="state"
                        value="{{ old('state', 'Odisha') }}"
                    >

                </div>


                {{-- COUNTRY --}}

                <div class="form-group">

                    <label>
                        Country
                    </label>

                    <input
                        type="text"
                        name="country"
                        value="{{ old('country', 'India') }}"
                    >

                </div>


                {{-- DESCRIPTION --}}

                <div class="form-group full">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        placeholder="Write destination description..."
                    >{{ old('description') }}</textarea>

                </div>


                {{-- HIGHLIGHTS --}}

                <div class="form-group full">

                    <label>
                        Highlights
                    </label>

                    <textarea
                        name="highlights"
                        placeholder="Beach, Temple, Sunset..."
                    >{{ old('highlights') }}</textarea>

                </div>


                {{-- THINGS TO DO --}}

                <div class="form-group full">

                    <label>
                        Things To Do
                    </label>

                    <textarea
                        name="things_to_do"
                        placeholder="Boating, sightseeing, photography..."
                    >{{ old('things_to_do') }}</textarea>

                </div>



                {{-- =====================================
                     PRICING & DURATION
                ====================================== --}}

                <div class="section-title">
                    Pricing & Duration
                </div>


                {{-- ACTUAL PRICE --}}

                <div class="form-group">

                    <label>
                        Actual Price
                    </label>

                    <input
                        type="number"
                        name="actual_price"
                        value="{{ old('actual_price') }}"
                        min="0"
                        step="0.01"
                        placeholder="5999"
                    >

                </div>


                {{-- DISCOUNT PRICE --}}

                <div class="form-group">

                    <label>
                        Discount Price
                    </label>

                    <input
                        type="number"
                        name="discount_price"
                        value="{{ old('discount_price') }}"
                        min="0"
                        step="0.01"
                        placeholder="4499"
                    >

                </div>


                {{-- TIME --}}

                <div class="form-group">

                    <label>
                        Time Taking / Duration
                    </label>

                    <input
                        type="text"
                        name="time_taking"
                        value="{{ old('time_taking') }}"
                        placeholder="2 Days / 1 Night"
                    >

                </div>


                {{-- CONTACT --}}

                <div class="form-group">

                    <label>
                        Contact Number
                    </label>

                    <input
                        type="text"
                        name="contact_no"
                        value="{{ old('contact_no') }}"
                        placeholder="+91 XXXXX XXXXX"
                    >

                </div>



                {{-- =====================================
                     STAY INFORMATION
                ====================================== --}}

                <div
                    class="stay-fields"
                    id="stayFields"
                >


                    {{-- DAYS --}}

                    <div class="form-group">

                        <label>
                            Stay Days
                        </label>

                        <input
                            type="number"
                            name="stay_days"
                            value="{{ old('stay_days') }}"
                            min="1"
                            placeholder="2"
                        >

                    </div>


                    {{-- PERSONS --}}

                    <div class="form-group">

                        <label>
                            Persons
                        </label>

                        <input
                            type="number"
                            name="persons"
                            value="{{ old('persons') }}"
                            min="1"
                            placeholder="2"
                        >

                    </div>


                    {{-- ROOM --}}

                    <div class="form-group">

                        <label>
                            Room Details
                        </label>

                        <input
                            type="text"
                            name="room_text"
                            value="{{ old('room_text') }}"
                            placeholder="Deluxe AC Room"
                        >

                    </div>


                </div>



                {{-- =====================================
                     IMAGES
                ====================================== --}}

                <div class="section-title">
                    Destination Images
                </div>


                {{-- ACTIVITY 1 --}}

                <div class="form-group image-box">

                    <label>
                        Activity Image 1
                    </label>

                    <input
                        type="file"
                        name="activity_image_1"
                        id="activity_image_1"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_activity_image_1"
                    >

                        <img
                            src=""
                            alt="Activity Image 1 Preview"
                        >

                    </div>

                </div>


                {{-- ACTIVITY 2 --}}

                <div class="form-group image-box">

                    <label>
                        Activity Image 2
                    </label>

                    <input
                        type="file"
                        name="activity_image_2"
                        id="activity_image_2"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_activity_image_2"
                    >

                        <img
                            src=""
                            alt="Activity Image 2 Preview"
                        >

                    </div>

                </div>


                {{-- ACTIVITY 3 --}}

                <div class="form-group image-box">

                    <label>
                        Activity Image 3
                    </label>

                    <input
                        type="file"
                        name="activity_image_3"
                        id="activity_image_3"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_activity_image_3"
                    >

                        <img
                            src=""
                            alt="Activity Image 3 Preview"
                        >

                    </div>

                </div>


                {{-- PLACE 1 --}}

                <div class="form-group image-box">

                    <label>
                        Place Image 1
                    </label>

                    <input
                        type="file"
                        name="place_image_1"
                        id="place_image_1"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_place_image_1"
                    >

                        <img
                            src=""
                            alt="Place Image 1 Preview"
                        >

                    </div>

                </div>


                {{-- PLACE 2 --}}

                <div class="form-group image-box">

                    <label>
                        Place Image 2
                    </label>

                    <input
                        type="file"
                        name="place_image_2"
                        id="place_image_2"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_place_image_2"
                    >

                        <img
                            src=""
                            alt="Place Image 2 Preview"
                        >

                    </div>

                </div>


                {{-- PLACE 3 --}}

                <div class="form-group image-box">

                    <label>
                        Place Image 3
                    </label>

                    <input
                        type="file"
                        name="place_image_3"
                        id="place_image_3"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_place_image_3"
                    >

                        <img
                            src=""
                            alt="Place Image 3 Preview"
                        >

                    </div>

                </div>


                {{-- PLACE 4 --}}

                <div class="form-group image-box">

                    <label>
                        Place Image 4
                    </label>

                    <input
                        type="file"
                        name="place_image_4"
                        id="place_image_4"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_place_image_4"
                    >

                        <img
                            src=""
                            alt="Place Image 4 Preview"
                        >

                    </div>

                </div>


                {{-- PLACE 5 --}}

                <div class="form-group image-box">

                    <label>
                        Place Image 5
                    </label>

                    <input
                        type="file"
                        name="place_image_5"
                        id="place_image_5"
                        accept="image/jpeg,image/jpg,image/png,image/webp"
                    >

                    <span class="image-note">
                        JPG, JPEG, PNG or WEBP — Max 5MB
                    </span>

                    <div
                        class="image-preview"
                        id="preview_place_image_5"
                    >

                        <img
                            src=""
                            alt="Place Image 5 Preview"
                        >

                    </div>

                </div>


                



                {{-- =====================================
                     MAP & OTHER INFORMATION
                ====================================== --}}

                <div class="section-title">
                    Map & Additional Information
                </div>


                {{-- MAP --}}

                <div class="form-group full">

                    <label>
                        Google Map Link
                    </label>

                    <textarea
                        name="google_map_link"
                        placeholder="Paste Google Maps embed/link..."
                    >{{ old('google_map_link') }}</textarea>

                </div>


                {{-- NEARBY --}}

                <div class="form-group full">

                    <label>
                        Nearby Attractions
                    </label>

                    <textarea
                        name="nearby_attractions"
                        placeholder="Konark Temple, Chilika Lake..."
                    >{{ old('nearby_attractions') }}</textarea>

                </div>


                
{{-- PDF UPLOAD --}}

<div class="section-title">
    Destination PDF
</div>

<div class="form-group full image-box">

    <label for="pdf_file">
        Upload Destination PDF
    </label>

    <input
        type="file"
        name="pdf_file"
        id="pdf_file"
        accept=".pdf,application/pdf"
    >

    <span class="image-note">
        PDF only — Maximum 10MB
    </span>

    @error('pdf_file')
        <span style="color:#c62828;font-size:12px;">
            {{ $message }}
        </span>
    @enderror

</div>



                {{-- AVAILABLE --}}

                <div class="form-group full">

                    <label>
                        Availability
                    </label>

                    <label class="available-row">

                        <input
                            type="checkbox"
                            name="is_available"
                            value="1"
                            {{ old('is_available', true) ? 'checked' : '' }}
                        >

                        Available for booking

                    </label>

                </div>


            </div>


            {{-- SUBMIT --}}

            <button
                type="submit"
                class="submit-btn"
            >
                Add Destination
            </button>


    

        </form>

    </div>

</div>



<script>

/* =====================================
   CATEGORY / STAY
===================================== */

const category =
    document.getElementById('category');

const stayFields =
    document.getElementById('stayFields');


function checkCategory(){

    if(category.value === 'stay'){

        stayFields.classList.add('active');

    }else{

        stayFields.classList.remove('active');

    }

}


category.addEventListener(
    'change',
    checkCategory
);

checkCategory();



/* =====================================
   IMAGE PREVIEW
===================================== */

const imageFields = [

    'activity_image_1',
    'activity_image_2',
    'activity_image_3',

    'place_image_1',
    'place_image_2',
    'place_image_3',
    'place_image_4',
    'place_image_5'

];


imageFields.forEach(function(field){

    const input =
        document.getElementById(field);

    const preview =
        document.getElementById(
            'preview_' + field
        );

    const image =
        preview.querySelector('img');


    input.addEventListener(
        'change',
        function(event){

            const file =
                event.target.files[0];

            if(!file){

                preview.style.display = 'none';

                return;

            }


            if(!file.type.startsWith('image/')){

                preview.style.display = 'none';

                return;

            }


            const reader =
                new FileReader();


            reader.onload =
                function(e){

                    image.src =
                        e.target.result;

                    preview.style.display =
                        'block';

                };


            reader.readAsDataURL(file);

        }
    );

});

</script>

@endsection 