
@extends('layouts.app')

@section('title', 'Edit Destination')

@section('content')

<style>
.edit-page{
    max-width:1200px;
    margin:45px auto;
    padding:0 20px;
}

.edit-card{
    background:#fff;
    border-radius:18px;
    padding:30px;
    box-shadow:0 15px 50px rgba(0,0,0,.08);
}

.edit-header{
    margin-bottom:30px;
    border-bottom:1px solid #eee;
    padding-bottom:20px;
}

.edit-header h1{
    margin:0 0 8px;
    color:#06265d;
    font-size:30px;
}

.edit-header p{
    margin:0;
    color:#777;
    font-size:13px;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
    min-width:0;
}

.form-group.full{
    grid-column:1/-1;
}

.form-group label{
    font-size:12px;
    font-weight:800;
    color:#333;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    box-sizing:border-box;
    border:1px solid #ddd;
    border-radius:8px;
    padding:12px 13px;
    outline:none;
    font-family:inherit;
    font-size:13px;
    background:#fff;
    transition:.25s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
    border-color:#f58220;
    box-shadow:0 0 0 3px rgba(245,130,32,.10);
}

.form-group textarea{
    min-height:120px;
    resize:vertical;
}

/* STAY FIELDS */

.stay-fields{
    grid-column:1/-1;
    display:none;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:20px;
    padding:20px;
    background:#fff7f0;
    border:1px solid #ffe0c7;
    border-radius:12px;
}

.stay-fields.active{
    display:grid;
}

/* IMAGE SECTION */

.image-section{
    grid-column:1/-1;
    margin-top:10px;
}

.image-section-title{
    color:#06265d;
    font-size:20px;
    margin:0 0 5px;
}

.image-section-subtitle{
    color:#777;
    font-size:12px;
    margin-bottom:20px;
}

.image-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:18px;
}

.image-card{
    min-width:0;
    border:1px solid #e5e5e5;
    border-radius:12px;
    padding:12px;
    background:#fafafa;
    transition:.25s;
}

.image-card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.image-preview{
    width:100%;
    height:150px;
    border-radius:9px;
    overflow:hidden;
    background:#eee;
    margin-bottom:12px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.image-preview img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.no-image{
    color:#999;
    font-size:11px;
    text-align:center;
}

.image-card label{
    display:block;
    color:#06265d;
    font-size:11px;
    font-weight:800;
    margin-bottom:8px;
}

.image-card input[type="file"]{
    width:100%;
    box-sizing:border-box;
    border:1px solid #ddd;
    background:#fff;
    padding:8px;
    border-radius:7px;
    font-size:10px;
}

/* PDF SECTION */

.pdf-section{
    grid-column:1/-1;
    margin-top:10px;
    padding:22px;
    background:#f8faff;
    border:1px solid #e1e7f0;
    border-radius:12px;
}

.pdf-section-title{
    margin:0 0 6px;
    color:#06265d;
    font-size:20px;
}

.pdf-section-subtitle{
    margin:0 0 18px;
    color:#777;
    font-size:12px;
    line-height:1.6;
}

.pdf-current{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    flex-wrap:wrap;
    padding:15px;
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:10px;
    margin-bottom:18px;
}

.pdf-file-info{
    display:flex;
    align-items:center;
    gap:12px;
    min-width:0;
    flex:1;
}

.pdf-icon{
    width:46px;
    height:46px;
    flex:0 0 46px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#fff0f0;
    color:#c62828;
    border-radius:9px;
    font-size:13px;
    font-weight:900;
}

.pdf-file-name{
    color:#06265d;
    font-size:13px;
    font-weight:800;
    overflow-wrap:anywhere;
}

.pdf-status{
    color:#777;
    font-size:11px;
    margin-top:5px;
}

.pdf-actions{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.pdf-link{
    display:inline-block;
    padding:10px 14px;
    background:#06265d;
    color:#fff !important;
    border-radius:7px;
    text-decoration:none;
    font-size:12px;
    font-weight:800;
    transition:.2s;
}

.pdf-link:hover{
    background:#f58220;
}

.pdf-empty{
    padding:15px;
    margin-bottom:18px;
    background:#fff;
    border:1px dashed #cbd5e1;
    border-radius:10px;
    color:#777;
    font-size:12px;
}

.pdf-upload-group{
    margin-top:10px;
}

.pdf-upload-group input[type="file"]{
    background:#fff;
}

.pdf-upload-note{
    margin:2px 0 0;
    color:#777;
    font-size:11px;
    line-height:1.6;
}

.pdf-remove{
    display:flex;
    align-items:center;
    gap:9px;
    padding:12px;
    margin-bottom:18px;
    color:#b42318;
    background:#fff5f5;
    border:1px solid #ffd6d6;
    border-radius:8px;
    font-size:12px;
    font-weight:700;
    cursor:pointer;
}

.pdf-remove input{
    width:16px;
    height:16px;
    margin:0;
    flex:0 0 16px;
}

/* MAP / EXTRA */

.extra-section{
    grid-column:1/-1;
    margin-top:10px;
    padding-top:20px;
    border-top:1px solid #eee;
}

/* AVAILABILITY */

.available-row{
    display:flex !important;
    flex-direction:row !important;
    align-items:center;
    gap:10px;
    cursor:pointer;
    background:#f1fff5;
    border:1px solid #ccebd7;
    padding:14px;
    border-radius:8px;
}

.available-row input{
    width:18px;
    height:18px;
    flex:0 0 18px;
}

/* BUTTON */

.submit-btn{
    margin-top:30px;
    border:0;
    background:#06265d;
    color:#fff;
    padding:14px 28px;
    border-radius:8px;
    font-size:13px;
    font-weight:800;
    cursor:pointer;
    transition:.25s;
}

.submit-btn:hover{
    background:#f58220;
    transform:translateY(-2px);
}

/* ERRORS */

.error-box{
    background:#fff0f0;
    border:1px solid #ffcaca;
    color:#c62828;
    padding:15px;
    border-radius:10px;
    margin-bottom:25px;
    font-size:12px;
}

.error-box ul{
    margin:8px 0 0;
    padding-left:20px;
}

/* MOBILE */

@media(max-width:900px){
    .image-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .stay-fields{
        grid-template-columns:1fr;
    }
}

@media(max-width:700px){
    .edit-page{
        margin:25px auto;
        padding:0 12px;
    }

    .edit-card{
        padding:18px;
        border-radius:12px;
    }

    .edit-header h1{
        font-size:24px;
    }

    .form-grid{
        grid-template-columns:minmax(0,1fr);
    }

    .form-group.full,
    .stay-fields,
    .image-section,
    .pdf-section,
    .extra-section{
        grid-column:1;
    }

    .stay-fields{
        grid-template-columns:minmax(0,1fr);
    }

    .image-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px;
    }

    .image-preview{
        height:120px;
    }

    .pdf-section{
        padding:15px;
    }

    .pdf-current{
        align-items:flex-start;
        flex-direction:column;
    }
}

@media(max-width:450px){
    .image-grid{
        grid-template-columns:minmax(0,1fr);
    }

    .image-preview{
        height:180px;
    }

    .submit-btn{
        width:100%;
    }
}
</style>

<div class="edit-page">
    <div class="edit-card">

        <div class="edit-header">
            <h1>Edit Destination</h1>
            <p>Update destination details, pricing, images and PDF.</p>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="error-box">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.tourist-places.update', $touristPlace) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- CATEGORY --}}
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select name="category" id="category" required>
                        <option value="stay" {{ old('category', $touristPlace->category) === 'stay' ? 'selected' : '' }}>Stay</option>
                        <option value="experience" {{ old('category', $touristPlace->category) === 'experience' ? 'selected' : '' }}>Experience</option>
                        <option value="explore" {{ old('category', $touristPlace->category) === 'explore' ? 'selected' : '' }}>Explore</option>
                    </select>
                </div>


                {{-- DISTRICT --}}
<div class="form-group">
    <label for="district">District *</label>
    <select name="district" id="district" required>
        <option value="">Select District</option>
        @foreach(config('odisha.districts') as $d)
            <option value="{{ $d }}" {{ old('district', $touristPlace->district) === $d ? 'selected' : '' }}>{{ $d }}</option>
        @endforeach
    </select>
</div>

{{-- DESTINATION TYPE --}}
<div class="form-group">
    <label for="destination_type">Destination Type *</label>
    <select name="destination_type" id="destination_type" required>
        <option value="">Select Destination Type</option>
        @foreach(config('odisha.destination_types') as $t)
            <option value="{{ $t }}" {{ old('destination_type', $touristPlace->destination_type) === $t ? 'selected' : '' }}>{{ $t }}</option>
        @endforeach
    </select>
</div>


                {{-- NAME --}}
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $touristPlace->name) }}"
                        required
                    >
                </div>

                {{-- CITY --}}
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $touristPlace->city) }}">
                </div>

                {{-- AREA --}}
                <div class="form-group">
                    <label for="area">Area</label>
                    <input type="text" id="area" name="area" value="{{ old('area', $touristPlace->area) }}">
                </div>

                {{-- STATE --}}
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" value="{{ old('state', $touristPlace->state) }}">
                </div>

                {{-- COUNTRY --}}
                <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" id="country" name="country" value="{{ old('country', $touristPlace->country) }}">
                </div>

                {{-- DESCRIPTION --}}
                <div class="form-group full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $touristPlace->description) }}</textarea>
                </div>

                {{-- HIGHLIGHTS --}}
                <div class="form-group full">
                    <label for="highlights">Highlights</label>
                    <textarea id="highlights" name="highlights">{{ old('highlights', $touristPlace->highlights) }}</textarea>
                </div>

                {{-- THINGS TO DO --}}
                <div class="form-group full">
                    <label for="things_to_do">Things To Do</label>
                    <textarea id="things_to_do" name="things_to_do">{{ old('things_to_do', $touristPlace->things_to_do) }}</textarea>
                </div>

                {{-- ACTUAL PRICE --}}
                <div class="form-group">
                    <label for="actual_price">Actual Price</label>
                    <input
                        type="number"
                        id="actual_price"
                        step="0.01"
                        min="0"
                        name="actual_price"
                        value="{{ old('actual_price', $touristPlace->actual_price) }}"
                    >
                </div>

                {{-- DISCOUNT PRICE --}}
                <div class="form-group">
                    <label for="discount_price">Discount Price</label>
                    <input
                        type="number"
                        id="discount_price"
                        step="0.01"
                        min="0"
                        name="discount_price"
                        value="{{ old('discount_price', $touristPlace->discount_price) }}"
                    >
                </div>

                {{-- TIME --}}
                <div class="form-group">
                    <label for="time_taking">Time Taking</label>
                    <input
                        type="text"
                        id="time_taking"
                        name="time_taking"
                        value="{{ old('time_taking', $touristPlace->time_taking) }}"
                        placeholder="Example: 2 Hours"
                    >
                </div>

                {{-- CONTACT --}}
                <div class="form-group">
                    <label for="contact_no">Contact Number</label>
                    <input
                        type="text"
                        id="contact_no"
                        name="contact_no"
                        value="{{ old('contact_no', $touristPlace->contact_no) }}"
                    >
                </div>

                {{-- STAY FIELDS --}}
                <div
                    class="stay-fields {{ old('category', $touristPlace->category) === 'stay' ? 'active' : '' }}"
                    id="stayFields"
                >
                    <div class="form-group">
                        <label for="stay_days">Stay Days</label>
                        <input
                            type="number"
                            id="stay_days"
                            name="stay_days"
                            min="1"
                            value="{{ old('stay_days', $touristPlace->stay_days) }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="persons">Persons</label>
                        <input
                            type="number"
                            id="persons"
                            name="persons"
                            min="1"
                            value="{{ old('persons', $touristPlace->persons) }}"
                        >
                    </div>

                    <div class="form-group">
                        <label for="room_text">Room Details</label>
                        <input
                            type="text"
                            id="room_text"
                            name="room_text"
                            value="{{ old('room_text', $touristPlace->room_text) }}"
                        >
                    </div>
                </div>

                {{-- DESTINATION IMAGES --}}
                <div class="image-section">
                    <h2 class="image-section-title">Destination Images</h2>
                    <p class="image-section-subtitle">
                        Existing images are shown below. Select a new image only if you want to replace it.
                    </p>

                    <div class="image-grid">
                        @foreach([
                            'activity_image_1',
                            'activity_image_2',
                            'activity_image_3',
                            'place_image_1',
                            'place_image_2',
                            'place_image_3',
                            'place_image_4',
                            'place_image_5'
                        ] as $image)
                            <div class="image-card">
                                <div class="image-preview" id="preview_box_{{ $image }}">
                                    @if($touristPlace->$image)
                                        <img
                                            src="{{ asset('storage/' . $touristPlace->$image) }}"
                                            alt="{{ $touristPlace->name }}"
                                            id="preview_{{ $image }}"
                                        >
                                    @else
                                        <span class="no-image" id="no_image_{{ $image }}">No Image</span>
                                    @endif
                                </div>

                                <label for="{{ $image }}">
                                    {{ ucwords(str_replace('_', ' ', $image)) }}
                                </label>

                                <input
                                    type="file"
                                    id="{{ $image }}"
                                    name="{{ $image }}"
                                    accept="image/jpeg,image/png,image/webp"
                                    onchange="previewImage(this, '{{ $image }}')"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- PDF EDIT SECTION --}}
                <div class="pdf-section">

                    <h2 class="pdf-section-title">Destination PDF</h2>

                    <p class="pdf-section-subtitle">
                        View the existing PDF, upload a replacement, or remove the current file.
                        If you do not select a new file, the existing PDF will remain unchanged.
                    </p>

                    @if($touristPlace->pdf_file)

                        <div class="pdf-current">
                            <div class="pdf-file-info">
                                <div class="pdf-icon">PDF</div>

                                <div>
                                    <div class="pdf-file-name">
                                        {{ basename($touristPlace->pdf_file) }}
                                    </div>
                                    <div class="pdf-status">
                                        Current PDF uploaded
                                    </div>
                                </div>
                            </div>

                            <div class="pdf-actions">
                                <a
                                    href="{{ asset('storage/' . $touristPlace->pdf_file) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="pdf-link"
                                >
                                    View PDF
                                </a>
                            </div>
                        </div>

                        <label class="pdf-remove" for="remove_pdf">
                            <input
                                type="checkbox"
                                id="remove_pdf"
                                name="remove_pdf"
                                value="1"
                                {{ old('remove_pdf') ? 'checked' : '' }}
                            >
                            Remove current PDF when saving
                        </label>

                    @else

                        <div class="pdf-empty">
                            No PDF is currently uploaded. You can add one below.
                        </div>

                    @endif

                    <div class="form-group pdf-upload-group">
                        <label for="pdf_file">
                            {{ $touristPlace->pdf_file ? 'Replace PDF (optional)' : 'Upload PDF (optional)' }}
                        </label>

                        <input
                            type="file"
                            id="pdf_file"
                            name="pdf_file"
                            accept=".pdf,application/pdf"
                        >

                        <p class="pdf-upload-note" id="pdfUploadNote">
                            PDF format only. Maximum file size: 10 MB.
                        </p>
                    </div>

                    <div class="pdf-status" id="selectedPdfName" aria-live="polite"></div>
                </div>

                {{-- GOOGLE MAP --}}
                <div class="extra-section">
                    <div class="form-group full">
                        <label for="google_map_link">Google Map Link</label>
                        <textarea
                            id="google_map_link"
                            name="google_map_link"
                            placeholder="Paste Google Maps link"
                        >{{ old('google_map_link', $touristPlace->google_map_link) }}</textarea>
                    </div>
                </div>

                {{-- NEARBY ATTRACTIONS --}}
                <div class="form-group full">
                    <label for="nearby_attractions">Nearby Attractions</label>
                    <textarea
                        id="nearby_attractions"
                        name="nearby_attractions"
                        placeholder="Example: Dhauli, Konark Temple, Puri Beach"
                    >{{ old('nearby_attractions', $touristPlace->nearby_attractions) }}</textarea>
                </div>



                

                {{-- AVAILABILITY --}}
                <div class="form-group full">
                    <label class="available-row" for="is_available">
                        <input
                            type="checkbox"
                            id="is_available"
                            name="is_available"
                            value="1"
                            {{ old('is_available', $touristPlace->is_available) ? 'checked' : '' }}
                        >
                        Available for booking
                    </label>
                </div>

            </div>

            <button type="submit" class="submit-btn">
                Update Destination
            </button>

        </form>
    </div>
</div>

<script>
/* CATEGORY / STAY FIELDS */
const categorySelect = document.getElementById('category');
const stayFields = document.getElementById('stayFields');

function checkCategory() {
    if (!categorySelect || !stayFields) return;

    stayFields.classList.toggle(
        'active',
        categorySelect.value === 'stay'
    );
}

if (categorySelect) {
    categorySelect.addEventListener('change', checkCategory);
    checkCategory();
}

/* IMAGE PREVIEW */
function previewImage(input, field) {
    const file = input.files && input.files[0];

    if (!file) return;

    const previewBox = document.getElementById('preview_box_' + field);

    if (!previewBox) return;

    if (!file.type.startsWith('image/')) {
        input.value = '';
        alert('Please select a valid image file.');
        return;
    }

    const reader = new FileReader();

    reader.onload = function(event) {
        previewBox.innerHTML = '';

        const img = document.createElement('img');
        img.src = event.target.result;
        img.alt = 'Selected image preview';

        previewBox.appendChild(img);
    };

    reader.readAsDataURL(file);
}

/* PDF SELECTED FILE NAME */
const pdfInput = document.getElementById('pdf_file');
const selectedPdfName = document.getElementById('selectedPdfName');
const removePdfCheckbox = document.getElementById('remove_pdf');

if (pdfInput) {
    pdfInput.addEventListener('change', function() {
        const file = this.files && this.files[0];

        if (!file) {
            selectedPdfName.textContent = '';
            return;
        }

        const isPdf = file.type === 'application/pdf'
            || file.name.toLowerCase().endsWith('.pdf');

        if (!isPdf) {
            this.value = '';
            selectedPdfName.textContent = '';
            alert('Please select a PDF file.');
            return;
        }

        selectedPdfName.textContent = 'Selected PDF: ' + file.name;

        // A replacement takes priority over the remove checkbox.
        if (removePdfCheckbox) {
            removePdfCheckbox.checked = false;
        }
    });
}

/* Removing PDF and uploading a replacement are mutually exclusive in the UI. */
if (removePdfCheckbox && pdfInput) {
    removePdfCheckbox.addEventListener('change', function() {
        if (this.checked) {
            pdfInput.value = '';
            selectedPdfName.textContent = '';
        }
    });
}
</script>

@endsection
