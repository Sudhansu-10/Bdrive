@extends('layouts.app')

@section('title', 'Admin - Destinations')

@section('content')

<style>

/* =========================================================
   ADMIN DESTINATIONS PAGE
========================================================= */

.admin-list{
    max-width:1350px;
    margin:45px auto;
    padding:0 20px;
}
.admin-list *{box-sizing:border-box}

/* ---------- HEADER ---------- */

.admin-list-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.admin-list-title h1{
    margin:0;
    color:#06265d;
    font-size:clamp(24px,3vw,30px);
    font-weight:800;
}

.admin-list-title p{
    margin:7px 0 0;
    color:#777;
    font-size:13px;
}

.header-buttons{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

/* ---------- BUTTONS ---------- */

.add-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    background:#f58220;
    color:#fff;
    padding:13px 20px;
    border-radius:8px;
    font-size:12px;
    font-weight:800;
    text-decoration:none;
    transition:.25s;
    white-space:nowrap;
}

.add-btn:hover{
    background:#06265d;
    color:#fff;
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(6,38,93,.20);
}

.add-btn.light{
    background:#eef3fb;
    color:#06265d;
}

.add-btn.light:hover{
    background:#06265d;
    color:#fff;
}

.add-btn.navy{
    background:#06265d;
}

.add-btn.navy:hover{
    background:#f58220;
}

/* ---------- SUCCESS MESSAGE ---------- */

.flash-ok{
    background:#eaf8ef;
    border:1px solid #c9ebd5;
    color:#16833b;
    padding:13px 16px;
    border-radius:10px;
    margin-bottom:18px;
    font-size:13px;
    font-weight:700;
}

/* ---------- TABLE CARD ---------- */

.table-wrap{
    overflow-x:auto;
    background:#fff;
    border-radius:15px;
    box-shadow:0 10px 40px rgba(0,0,0,.07);
    border:1px solid #eee;
}

.admin-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    min-width:1050px;
}

.admin-table thead th{
    background:#06265d;
    color:#fff;
    padding:15px 14px;
    text-align:left;
    font-size:11px;
    font-weight:800;
    letter-spacing:.4px;
    white-space:nowrap;
}

.admin-table thead th:first-child{ border-radius:14px 0 0 0; }
.admin-table thead th:last-child{ border-radius:0 14px 0 0; }

.admin-table tbody tr{ transition:.25s; }
.admin-table tbody tr:hover{ background:#fffaf5; }

.admin-table td{
    padding:13px 14px;
    border-bottom:1px solid #eee;
    font-size:12px;
    color:#444;
    vertical-align:middle;
}

.admin-table tbody tr:last-child td{ border-bottom:0; }

/* ---------- IMAGE ---------- */

.place-image{
    width:70px;
    height:55px;
    border-radius:8px;
    overflow:hidden;
    background:#f1f1f1;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1px solid #e5e5e5;
}

.place-image img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.35s;
}

.admin-table tr:hover .place-image img{ transform:scale(1.08); }

.no-image{
    color:#999;
    font-size:9px;
    text-align:center;
}

/* ---------- NAME ---------- */

.destination-name{ min-width:180px; }

.destination-name strong{
    display:block;
    color:#06265d;
    font-size:13px;
    font-weight:800;
    margin-bottom:4px;
}

.destination-location{
    color:#999;
    font-size:10px;
}

/* ---------- CATEGORY / TYPE ---------- */

.category{
    display:inline-flex;
    padding:6px 9px;
    border-radius:20px;
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.5px;
    background:#fff1e6;
    color:#f58220;
}

.type-tag{
    display:inline-flex;
    padding:6px 9px;
    border-radius:20px;
    font-size:9px;
    font-weight:800;
    background:#eaf0fb;
    color:#06265d;
}

/* ---------- PRICE ---------- */

.price-box{ white-space:nowrap; }

.price{
    font-weight:800;
    color:#f58220;
    font-size:13px;
}

.old-price{
    color:#999;
    text-decoration:line-through;
    margin-right:5px;
    font-size:10px;
}

.duration{
    color:#555;
    font-weight:600;
    white-space:nowrap;
}

/* ---------- STATUS ---------- */

.status{
    display:inline-flex;
    align-items:center;
    gap:5px;
    padding:6px 9px;
    border-radius:20px;
    font-size:9px;
    font-weight:800;
    white-space:nowrap;
}

.status-dot{
    width:6px;
    height:6px;
    border-radius:50%;
    background:currentColor;
}

.available{ color:#16833b; background:#eaf8ef; }
.unavailable{ color:#c62828; background:#ffeded; }

/* ---------- ACTIONS ---------- */

.action-buttons{
    display:flex;
    align-items:center;
    gap:7px;
    white-space:nowrap;
}

.edit-btn,
.delete-btn{
    height:32px;
    padding:0 11px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:6px;
    font-size:10px;
    font-weight:800;
    text-decoration:none;
    transition:.25s;
    font-family:inherit;
}

.edit-btn{ color:#06265d; background:#eef3fb; }
.edit-btn:hover{ background:#06265d; color:#fff; }

.delete-btn{
    color:#d62828;
    border:0;
    background:#fff0f0;
    cursor:pointer;
}
.delete-btn:hover{ background:#d62828; color:#fff; }

.action-buttons form{ margin:0; }

/* ---------- EMPTY ---------- */

.empty-row{
    text-align:center;
    padding:60px 20px !important;
    color:#888 !important;
}

.empty-icon{ font-size:35px; margin-bottom:10px; }

.empty-row strong{
    display:block;
    color:#555;
    font-size:14px;
    margin-bottom:5px;
}

/* ---------- PAGINATION ---------- */

.pagination-wrap{
    margin-top:25px;
    display:flex;
    justify-content:center;
    overflow-x:auto;
}


/* =========================================================
   TABLET: buttons thode chhote
========================================================= */

@media(max-width:1100px){
    .add-btn{ padding:12px 16px; }
}


/* =========================================================
   MOBILE / TABLET: table -> cards
========================================================= */

@media(max-width:900px){

    .admin-list{
        margin:25px auto;
        padding:0 12px;
    }

    .admin-list-header{
        flex-direction:column;
        align-items:stretch;
    }

    .header-buttons{
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:8px;
    }

    .add-btn{
        width:100%;
        padding:12px 8px;
        font-size:11px;
    }

    /* table ko cards mein badlo */
    .table-wrap{
        background:none;
        border:0;
        box-shadow:none;
        overflow:visible;
    }

    .admin-table,
    .admin-table tbody,
    .admin-table tr,
    .admin-table td{
        display:block;
        width:100%;
    }

    .admin-table{ min-width:0; }

    .admin-table thead{ display:none; }

    .admin-table tbody tr{
        background:#fff;
        border:1px solid #eee;
        border-radius:16px;
        margin-bottom:16px;
        padding:12px;
        box-shadow:0 8px 26px rgba(0,0,0,.06);
    }

    .admin-table tbody tr:hover{ background:#fff; }

    .admin-table td{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:14px;
        padding:10px 2px;
        border-bottom:1px dashed #e8e8e8;
        text-align:right;
    }

    .admin-table tbody tr td:last-child{ border-bottom:0; }

    .admin-table td::before{
        content:attr(data-label);
        flex-shrink:0;
        color:#999;
        font-size:10px;
        font-weight:800;
        letter-spacing:.6px;
        text-align:left;
    }

    /* image: poori width ka card top */
    .admin-table td.td-image{
        display:block;
        padding:0 0 10px;
        border-bottom:0;
    }
    .admin-table td.td-image::before{ display:none; }

    .place-image{
        width:100%;
        height:190px;
        border-radius:12px;
    }

    .destination-name{ min-width:0; text-align:right; }

    /* action buttons */
    .admin-table td.td-action{
        display:block;
        padding-top:12px;
    }
    .admin-table td.td-action::before{ display:none; }

    .action-buttons{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:10px;
    }

    .action-buttons form{ display:block; }

    .edit-btn,
    .delete-btn{
        width:100%;
        height:40px;
        font-size:12px;
    }

    /* empty state */
    .admin-table td.empty-row{
        display:block;
        background:#fff;
        border-radius:16px;
        border:1px solid #eee;
        text-align:center;
    }
    .admin-table td.empty-row::before{ display:none; }
}


/* =========================================================
   SMALL PHONES
========================================================= */

@media(max-width:520px){

    .header-buttons{
        grid-template-columns:minmax(0,1fr);
    }

    .place-image{ height:170px; }
}

</style>


<div class="admin-list">


    {{-- =====================================================
         HEADER  (sirf ek baar)
    ====================================================== --}}

    <div class="admin-list-header">

        <div class="admin-list-title">

            <h1>Destinations</h1>

            <p>
                Manage your Odisha tourist destinations, images,
                pricing and availability.
            </p>

        </div>

        <div class="header-buttons">

            {{-- Packages list --}}
            <a href="{{ route('admin.packages.index') }}" class="add-btn light">
                🧳 Packages
            </a>

            {{-- Add Package --}}
            <a href="{{ route('admin.packages.create') }}" class="add-btn navy">
                <span>+</span>
                Add Package
            </a>

            {{-- Add Destination --}}
            <a href="{{ route('admin.tourist-places.create') }}" class="add-btn">
                <span>+</span>
                Add Destination
            </a>

        </div>

    </div>


    {{-- Success message --}}
    @if(session('success'))
        <div class="flash-ok">{{ session('success') }}</div>
    @endif


    {{-- =====================================================
         TABLE
    ====================================================== --}}

    <div class="table-wrap">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>IMAGE</th>
                    <th>DESTINATION</th>
                    <th>CATEGORY</th>
                    <th>TYPE</th>
                    <th>DISTRICT</th>
                    <th>PRICE</th>
                    <th>DURATION</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($places as $place)

                    @php
                        $imageFields = [
                            'place_image_1',
                            'place_image_2',
                            'place_image_3',
                            'place_image_4',
                            'place_image_5',
                            'activity_image_1',
                            'activity_image_2',
                            'activity_image_3',
                        ];

                        $image = null;

                        foreach ($imageFields as $field) {
                            if (!empty($place->{$field})) {
                                $image = $place->{$field};
                                break;
                            }
                        }

                        $actual   = (float) $place->actual_price;
                        $discount = (float) $place->discount_price;
                    @endphp

                    <tr>

                        {{-- IMAGE --}}
                        <td class="td-image">
                            <div class="place-image">
                                @if($image)
                                    <img
                                        src="{{ asset('storage/' . $image) }}"
                                        alt="{{ $place->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="no-image">No Image</span>
                                @endif
                            </div>
                        </td>

                        {{-- DESTINATION --}}
                        <td data-label="DESTINATION">
                            <div class="destination-name">
                                <strong>{{ $place->name }}</strong>
                                <span class="destination-location">
                                    {{ collect([$place->area, $place->city])->filter()->implode(', ') }}
                                </span>
                            </div>
                        </td>

                        {{-- CATEGORY --}}
                        <td data-label="CATEGORY">
                            <span class="category">{{ ucfirst($place->category) }}</span>
                        </td>

                        {{-- TYPE --}}
                        <td data-label="TYPE">
                            @if($place->destination_type)
                                <span class="type-tag">{{ $place->destination_type }}</span>
                            @else
                                —
                            @endif
                        </td>

                        {{-- DISTRICT --}}
                        <td data-label="DISTRICT">
                            {{ $place->district ?: '—' }}
                        </td>

                        {{-- PRICE --}}
                        <td data-label="PRICE">
                            <div class="price-box">
                                @if($actual > 0 && $discount > 0)
                                    <span class="old-price">₹{{ number_format($actual) }}</span>
                                    <span class="price">₹{{ number_format($discount) }}</span>
                                @elseif($actual > 0)
                                    <span class="price">₹{{ number_format($actual) }}</span>
                                @elseif($discount > 0)
                                    <span class="price">₹{{ number_format($discount) }}</span>
                                @else
                                    <span class="price">—</span>
                                @endif
                            </div>
                        </td>

                        {{-- DURATION --}}
                        <td data-label="DURATION">
                            <span class="duration">{{ $place->time_taking ?: '—' }}</span>
                        </td>

                        {{-- STATUS --}}
                        <td data-label="STATUS">
                            @if($place->is_available)
                                <span class="status available">
                                    <span class="status-dot"></span>
                                    Available
                                </span>
                            @else
                                <span class="status unavailable">
                                    <span class="status-dot"></span>
                                    Not Available
                                </span>
                            @endif
                        </td>

                        {{-- ACTION --}}
                        <td class="td-action">
                            <div class="action-buttons">

                                <a
                                    href="{{ route('admin.tourist-places.edit', $place) }}"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.tourist-places.destroy', $place) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-btn"
                                        onclick="return confirm('Delete this destination?')"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="empty-row">

                            <div class="empty-icon">📍</div>

                            <strong>No destinations found</strong>

                            <span>Add your first Odisha destination.</span>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- =====================================================
         PAGINATION
    ====================================================== --}}

    @if($places->hasPages())
        <div class="pagination-wrap">
            {{ $places->links() }}
        </div>
    @endif


</div>

@endsection