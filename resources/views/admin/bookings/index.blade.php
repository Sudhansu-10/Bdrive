@extends('layouts.app')

@section('title', 'Admin - Bookings')

@section('content')

@php
    /* ---------- which tab ---------- */
    $tab = request('tab') === 'destinations' ? 'destinations' : 'packages';

    /* ---------- PACKAGE BOOKINGS (loaded here, no controller change needed) ---------- */
    $pq      = trim((string) request('pq'));
    $pstatus = request('pstatus');

    $pkgTotal    = \App\Models\PackageBooking::count();
    $pkgApproved = \App\Models\PackageBooking::whereNotNull('approved_at')->count();
    $pkgPending  = $pkgTotal - $pkgApproved;
    $pkgPersons  = (int) \App\Models\PackageBooking::sum('persons');

    $pkgBookings = collect();
    $usersById = $usersByEmail = $coinSums = collect();

    if ($tab === 'packages') {
        $pkgQuery = \App\Models\PackageBooking::with('package')->latest();

        if ($pq !== '') {
            $pkgQuery->where(function ($q) use ($pq) {
                $q->where('name', 'like', "%{$pq}%")
                  ->orWhere('contact', 'like', "%{$pq}%")
                  ->orWhere('email', 'like', "%{$pq}%")
                  ->orWhere('city', 'like', "%{$pq}%")
                  ->orWhereHas('package', fn ($p) => $p->where('title', 'like', "%{$pq}%"));
            });
        }

        if ($pstatus === 'approved') {
            $pkgQuery->whereNotNull('approved_at');
        } elseif ($pstatus === 'pending') {
            $pkgQuery->whereNull('approved_at');
        }

        $pkgBookings = $pkgQuery->paginate(15, ['*'], 'pkg_page')->withQueryString();

        $uids   = $pkgBookings->pluck('user_id')->filter()->unique();
        $emails = $pkgBookings->pluck('email')->filter()->unique();

        $usersById    = $uids->isEmpty() ? collect() : \App\Models\User::whereIn('id', $uids)->get()->keyBy('id');
        $usersByEmail = $emails->isEmpty() ? collect() : \App\Models\User::whereIn('email', $emails)->get()->keyBy('email');

        $coinSums = $uids->isEmpty() ? collect() : \App\Models\PackageBooking::whereIn('user_id', $uids)
            ->whereNotNull('approved_at')
            ->selectRaw('user_id, SUM(coins_awarded) as s')
            ->groupBy('user_id')
            ->pluck('s', 'user_id');
    }
@endphp

<style>

.booking-admin{
    max-width:1400px;
    margin:45px auto;
    padding:0 20px;
}

/* HEADER */

.booking-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    margin-bottom:25px;
}

.booking-header h1{
    margin:0;
    color:#06265d;
    font-size:30px;
    font-weight:900;
}

.booking-header p{
    margin:7px 0 0;
    color:#888;
    font-size:13px;
}


/* TABS */

.bk-tabs{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    margin-bottom:22px;
}

.bk-tab{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:11px 20px;
    border-radius:30px;
    border:1.5px solid #e3e3e3;
    background:#fff;
    color:#555;
    text-decoration:none;
    font-size:13px;
    font-weight:800;
    transition:.2s;
}

.bk-tab span{
    padding:2px 8px;
    border-radius:20px;
    background:#f1f1f1;
    font-size:11px;
}

.bk-tab:hover{
    border-color:#f58220;
    color:#f58220;
}

.bk-tab.on{
    background:#06265d;
    border-color:#06265d;
    color:#fff;
}

.bk-tab.on span{
    background:rgba(255,255,255,.2);
    color:#fff;
}


/* STATS */

.booking-stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:25px;
}

.stat-card{
    background:#fff;
    border:1px solid #eee;
    border-radius:13px;
    padding:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);
    transition:.25s;
}

.stat-card:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}

.stat-label{
    color:#888;
    font-size:11px;
    font-weight:700;
    text-transform:uppercase;
}

.stat-number{
    color:#06265d;
    font-size:27px;
    font-weight:900;
    margin-top:7px;
}

.stat-orange .stat-number{
    color:#f58220;
}


/* FILTER */

.filter-box{
    background:#fff;
    border:1px solid #eee;
    border-radius:13px;
    padding:18px;
    margin-bottom:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.04);
}

.filter-form{
    display:grid;
    grid-template-columns:2fr 1fr 1fr auto auto;
    gap:10px;
}

.filter-form.pkg{
    grid-template-columns:3fr 1fr auto auto;
}

.filter-form input,
.filter-form select{
    width:100%;
    box-sizing:border-box;
    padding:12px;
    border:1px solid #ddd;
    border-radius:7px;
    outline:none;
    font-size:12px;
}

.filter-form input:focus,
.filter-form select:focus{
    border-color:#f58220;
}

.filter-btn{
    border:0;
    background:#06265d;
    color:#fff;
    padding:0 20px;
    border-radius:7px;
    cursor:pointer;
    font-weight:800;
    font-size:11px;
    transition:.25s;
}

.filter-btn:hover{
    background:#f58220;
}

.clear-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    padding:0 15px;
    border-radius:7px;
    background:#f3f3f3;
    color:#555;
    text-decoration:none;
    font-size:11px;
    font-weight:700;
    transition:.25s;
}

.clear-btn:hover{
    background:#ddd;
}


/* PLACE STATS */

.place-stats{
    background:#fff;
    border:1px solid #eee;
    border-radius:13px;
    padding:20px;
    margin-bottom:25px;
    box-shadow:0 8px 25px rgba(0,0,0,.04);
}

.place-stats h2{
    margin:0 0 15px;
    color:#06265d;
    font-size:18px;
}

.place-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
}

.place-card{
    border:1px solid #eee;
    border-radius:9px;
    padding:13px;
    background:#fafafa;
    transition:.25s;
}

.place-card:hover{
    transform:translateY(-2px);
    border-color:#f58220;
}

.place-name{
    color:#06265d;
    font-size:12px;
    font-weight:900;
    margin-bottom:7px;
}

.place-info{
    display:flex;
    justify-content:space-between;
    font-size:10px;
    color:#888;
    margin-top:4px;
}

.place-info strong{
    color:#f58220;
}


/* TABLE */

.table-wrap{
    overflow-x:auto;
    background:#fff;
    border-radius:15px;
    border:1px solid #eee;
    box-shadow:0 10px 35px rgba(0,0,0,.06);
}

.booking-table{
    width:100%;
    min-width:1350px;
    border-collapse:separate;
    border-spacing:0;
}

.booking-table.pkg{
    min-width:1200px;
}

.booking-table th{
    background:#06265d;
    color:#fff;
    padding:14px;
    text-align:left;
    font-size:10px;
    white-space:nowrap;
}

.booking-table th:first-child{
    border-radius:14px 0 0 0;
}

.booking-table th:last-child{
    border-radius:0 14px 0 0;
}

.booking-table td{
    padding:13px 14px;
    border-bottom:1px solid #eee;
    font-size:11px;
    color:#444;
    vertical-align:middle;
}

.booking-table tbody tr{
    transition:.2s;
}

.booking-table tbody tr.main-row:hover td{
    background:#fffaf5;
}


/* CUSTOMER */

.customer-name{
    color:#06265d;
    font-weight:900;
    font-size:12px;
}

.customer-contact{
    color:#888;
    margin-top:3px;
    font-size:10px;
}


/* PACKAGE */

.package-name{
    color:#06265d;
    font-weight:900;
}

.package-category{
    display:inline-block;
    margin-top:4px;
    padding:4px 7px;
    background:#fff1e6;
    color:#f58220;
    border-radius:15px;
    font-size:8px;
    font-weight:800;
    text-transform:uppercase;
}


/* STATUS */

.status{
    display:inline-flex;
    padding:6px 9px;
    border-radius:20px;
    font-size:9px;
    font-weight:800;
    text-transform:capitalize;
    white-space:nowrap;
}

.status-pending{
    background:#fff4df;
    color:#c77700;
}

.status-confirmed,
.status-paid,
.status-approved{
    background:#e9f8ee;
    color:#16833b;
}

.status-cancelled,
.status-failed{
    background:#ffeded;
    color:#c62828;
}


/* PRICE */

.price{
    color:#f58220;
    font-weight:900;
    white-space:nowrap;
}


/* ACTIONS */

.action-buttons{
    display:flex;
    align-items:center;
    gap:6px;
    white-space:nowrap;
}


/* EDIT */

.edit-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:7px 11px;
    border-radius:6px;
    background:#eef3fb;
    color:#06265d;
    text-decoration:none;
    font-size:9px;
    font-weight:800;
    border:0;
    cursor:pointer;
    font-family:inherit;
    transition:.25s;
}

.edit-btn:hover{
    background:#06265d;
    color:#fff;
    transform:translateY(-1px);
}


/* DELETE */

.delete-btn{
    border:0;
    background:#fff0f0;
    color:#d62828;
    padding:7px 11px;
    border-radius:6px;
    cursor:pointer;
    font-size:9px;
    font-weight:800;
    transition:.25s;
}

.delete-btn:hover{
    background:#d62828;
    color:#fff;
}


/* COINS + TICK (package bookings) */

.coin-cell{
    min-width:120px;
}

.coin-num{
    color:#c98a00;
    font-size:16px;
    font-weight:900;
    line-height:1;
}

.coin-num small{
    color:#999;
    font-size:10px;
    font-weight:700;
}

.coin-bar{
    height:6px;
    margin-top:7px;
    border-radius:6px;
    background:#eee;
    overflow:hidden;
}

.coin-bar i{
    display:block;
    height:100%;
    background:linear-gradient(90deg,#ffd76a,#f4a400);
}

.no-account{
    color:#b0b0b0;
    font-size:10px;
    font-weight:700;
}

.tick-form{
    margin:0;
}

.tick-label{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 11px;
    border:1.5px solid #e1e1e1;
    border-radius:9px;
    background:#fff;
    cursor:pointer;
    font-size:10px;
    font-weight:800;
    color:#555;
    white-space:nowrap;
    transition:.2s;
}

.tick-label:hover{
    border-color:#16833b;
}

.tick-label input{
    width:18px;
    height:18px;
    accent-color:#16833b;
    cursor:pointer;
    margin:0;
}

.tick-label.on{
    border-color:#16833b;
    background:#e9f8ee;
    color:#16833b;
}


/* DETAILS ROW */

.detail-row td{
    padding:0 !important;
    background:#fbfcfe;
}

.detail-box{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:14px;
    padding:18px;
}

.detail-card{
    background:#fff;
    border:1px solid #eee;
    border-radius:11px;
    padding:14px 16px;
}

.detail-card h4{
    margin:0 0 10px;
    color:#06265d;
    font-size:12px;
    font-weight:900;
}

.detail-card dl{
    margin:0;
}

.detail-card dl div{
    display:flex;
    justify-content:space-between;
    gap:12px;
    padding:6px 0;
    border-bottom:1px solid #f1f1f1;
    font-size:11px;
}

.detail-card dl div:last-child{
    border-bottom:0;
}

.detail-card dt{
    color:#888;
    flex-shrink:0;
}

.detail-card dd{
    margin:0;
    color:#06265d;
    font-weight:800;
    text-align:right;
    overflow-wrap:anywhere;
    min-width:0;
}

.detail-total dd{
    color:#c98a00;
}


/* EMPTY */

.empty-row{
    text-align:center;
    padding:60px !important;
    color:#888 !important;
}


/* SUCCESS MESSAGE */

.success-message{
    background:#e9f8ee;
    color:#16833b;
    border:1px solid #ccebd6;
    border-radius:9px;
    padding:12px 15px;
    margin-bottom:20px;
    font-size:12px;
    font-weight:700;
}


/* PAGINATION */

.pagination-wrap{
    display:flex;
    justify-content:center;
    margin-top:25px;
}


/* RESPONSIVE */

@media(max-width:1100px){

    .booking-stats{
        grid-template-columns:repeat(2,1fr);
    }

    .place-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .filter-form,
    .filter-form.pkg{
        grid-template-columns:1fr 1fr;
    }

    .filter-form.pkg input[type=text]{
        grid-column:1 / -1;
    }

    .filter-btn,
    .clear-btn{
        min-height:42px;
    }

    .detail-box{
        grid-template-columns:1fr;
    }

}

@media(max-width:600px){

    .booking-admin{
        margin:25px auto;
        padding:0 12px;
    }

    .booking-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .booking-header h1{
        font-size:24px;
    }

    .booking-stats{
        grid-template-columns:1fr 1fr;
        gap:10px;
    }

    .stat-card{
        padding:15px;
    }

    .stat-number{
        font-size:22px;
    }

    .stat-label{
        font-size:9px;
    }

    .place-grid{
        grid-template-columns:1fr;
    }

    .filter-form,
    .filter-form.pkg{
        grid-template-columns:1fr;
    }

    .filter-btn,
    .clear-btn{
        height:42px;
    }

    .table-wrap{
        border-radius:10px;
    }

    .bk-tab{
        flex:1;
        justify-content:center;
        padding:10px 12px;
    }

}

</style>


<div class="booking-admin">


    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="success-message">
            {{ session('success') }}
        </div>

    @endif


    {{-- HEADER --}}

    <div class="booking-header">

        <div>

            <h1>Booking Management</h1>

            <p>
                View and manage all customer bookings and selected packages.
            </p>

        </div>

    </div>


    {{-- TABS --}}

    <div class="bk-tabs">

        <a
            href="{{ route('admin.bookings.index', ['tab' => 'packages']) }}"
            class="bk-tab {{ $tab === 'packages' ? 'on' : '' }}"
        >
            📦 Package Bookings <span>{{ $pkgTotal }}</span>
        </a>

        <a
            href="{{ route('admin.bookings.index', ['tab' => 'destinations']) }}"
            class="bk-tab {{ $tab === 'destinations' ? 'on' : '' }}"
        >
            📍 Destination Bookings <span>{{ number_format($totalBookings) }}</span>
        </a>

    </div>


@if($tab === 'packages')

    {{-- ===================== PACKAGE BOOKINGS ===================== --}}

    {{-- STATS --}}

    <div class="booking-stats">

        <div class="stat-card">
            <div class="stat-label">Package Bookings</div>
            <div class="stat-number">{{ number_format($pkgTotal) }}</div>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-label">Total Persons</div>
            <div class="stat-number">{{ number_format($pkgPersons) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Waiting for Tick</div>
            <div class="stat-number">{{ number_format($pkgPending) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">100 Coins Given</div>
            <div class="stat-number">{{ number_format($pkgApproved) }}</div>
        </div>

    </div>


    {{-- FILTER --}}

    <div class="filter-box">

        <form
            action="{{ route('admin.bookings.index') }}"
            method="GET"
            class="filter-form pkg"
        >

            <input type="hidden" name="tab" value="packages">

            <input
                type="text"
                name="pq"
                value="{{ $pq }}"
                placeholder="Search customer, phone, email, city or package..."
            >

            <select name="pstatus">
                <option value="">All</option>
                <option value="pending"  {{ $pstatus === 'pending'  ? 'selected' : '' }}>Waiting for tick</option>
                <option value="approved" {{ $pstatus === 'approved' ? 'selected' : '' }}>Ticked (coins given)</option>
            </select>

            <button type="submit" class="filter-btn">Filter</button>

            <a
                href="{{ route('admin.bookings.index', ['tab' => 'packages']) }}"
                class="clear-btn"
            >
                Clear
            </a>

        </form>

    </div>


    {{-- TABLE --}}

    <div class="table-wrap">

        <table class="booking-table pkg">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>CUSTOMER</th>
                    <th>PACKAGE</th>
                    <th>TRAVEL DATE</th>
                    <th>PERSONS</th>
                    <th>AMOUNT</th>
                    <th>PAYMENT</th>
                    <th>USER COINS</th>
                    <th>GIVE 100 COINS</th>
                    <th>BOOKED ON</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pkgBookings as $pb)

                    @php
                        $pkg  = $pb->package;
                        $acc  = $pb->user_id
                                    ? $usersById->get($pb->user_id)
                                    : ($pb->email ? $usersByEmail->get($pb->email) : null);
                        $coins = $acc
                                    ? min(100, 10 + (int) ($coinSums[$acc->id] ?? 0))
                                    : null;
                        $on   = (bool) $pb->approved_at;
                        $pay  = $pb->status ?: 'pending';
                    @endphp

                    <tr class="main-row">

                        <td>#{{ $pb->id }}</td>

                        {{-- CUSTOMER --}}
                        <td>
                            <div class="customer-name">{{ $pb->name }}</div>
                            <div class="customer-contact">{{ $pb->contact }}</div>
                            @if($pb->email)
                                <div class="customer-contact">{{ $pb->email }}</div>
                            @endif
                            <div class="customer-contact">📍 {{ $pb->city }}</div>
                        </td>

                        {{-- PACKAGE --}}
                        <td>
                            <div class="package-name">{{ $pkg->title ?? 'Package removed' }}</div>
                            @if(!empty($pkg->package_type))
                                <span class="package-category">{{ $pkg->package_type }}</span>
                            @endif
                        </td>

                        {{-- DATE --}}
                        <td>
                            {{ $pb->booking_date ? $pb->booking_date->format('d M Y') : '-' }}
                        </td>

                        {{-- PERSONS --}}
                        <td><strong>{{ $pb->persons }}</strong></td>

                        {{-- AMOUNT --}}
                        <td>
                            @if((float) $pb->amount > 0)
                                <span class="price">₹{{ number_format((float) $pb->amount) }}</span>
                            @else
                                <span class="customer-contact">{{ $pkg->price ?? '-' }}</span>
                            @endif
                        </td>

                        {{-- PAYMENT --}}
                        <td>
                            <span class="status status-{{ $pay }}">{{ ucfirst($pay) }}</span>
                        </td>

                        {{-- USER COINS --}}
                        <td class="coin-cell">
                            @if($acc)
                                <div class="coin-num">🪙 {{ $coins }} <small>/ 100</small></div>
                                <div class="coin-bar"><i style="width:{{ $coins }}%"></i></div>
                            @else
                                <span class="no-account">No account</span>
                            @endif
                        </td>

                        {{-- TICK --}}
                        <td>
                            <form
                                class="tick-form"
                                action="{{ route('admin.package-bookings.toggle', $pb) }}"
                                method="POST"
                            >
                                @csrf

                                <label class="tick-label {{ $on ? 'on' : '' }}">
                                    <input
                                        type="checkbox"
                                        name="approved"
                                        value="1"
                                        {{ $on ? 'checked' : '' }}
                                        onchange="this.form.submit()"
                                    >
                                    {{ $on ? 'Given' : 'Tick to give' }}
                                </label>
                            </form>
                        </td>

                        {{-- BOOKED ON --}}
                        <td>
                            {{ $pb->created_at->format('d M Y') }}
                            <br>
                            <span style="color:#999;font-size:9px;">{{ $pb->created_at->format('h:i A') }}</span>
                        </td>

                        {{-- ACTION --}}
                        <td>
                            <div class="action-buttons">
                                <button type="button" class="edit-btn" data-toggle="d-{{ $pb->id }}">
                                    Details ▾
                                </button>
                            </div>
                        </td>

                    </tr>

                    {{-- DETAILS (opens on click) --}}
                    <tr class="detail-row" id="d-{{ $pb->id }}" style="display:none;">
                        <td colspan="11">

                            <div class="detail-box">

                                {{-- USER --}}
                                <div class="detail-card">
                                    <h4>👤 User details</h4>
                                    @if($acc)
                                        <dl>
                                            <div><dt>Name</dt><dd>{{ $acc->name }}</dd></div>
                                            <div><dt>Email</dt><dd>{{ $acc->email }}</dd></div>
                                            <div><dt>Phone</dt><dd>{{ $acc->phone ?: '-' }}</dd></div>
                                            <div><dt>City / State</dt><dd>{{ collect([$acc->city, $acc->state])->filter()->implode(', ') ?: '-' }}</dd></div>
                                            <div><dt>Member since</dt><dd>{{ $acc->created_at ? $acc->created_at->format('d M Y') : '-' }}</dd></div>
                                        </dl>
                                    @else
                                        <dl>
                                            <div><dt>Name</dt><dd>{{ $pb->name }}</dd></div>
                                            <div><dt>Contact</dt><dd>{{ $pb->contact }}</dd></div>
                                            <div><dt>Email</dt><dd>{{ $pb->email ?: '-' }}</dd></div>
                                            <div><dt>Account</dt><dd>Not registered</dd></div>
                                        </dl>
                                    @endif
                                </div>

                                {{-- BOOKING + PACKAGE --}}
                                <div class="detail-card">
                                    <h4>📦 Booking &amp; package</h4>
                                    <dl>
                                        <div><dt>Package</dt><dd>{{ $pkg->title ?? '-' }}</dd></div>
                                        @if(!empty($pkg->route_text))
                                            <div><dt>Route</dt><dd>{{ $pkg->route_text }}</dd></div>
                                        @endif
                                        @if(!empty($pkg->duration))
                                            <div><dt>Duration</dt><dd>{{ $pkg->duration }}</dd></div>
                                        @endif
                                        @if(!empty($pkg->price))
                                            <div><dt>Package price</dt><dd>{{ $pkg->price }}</dd></div>
                                        @endif
                                        <div><dt>Travelling from</dt><dd>{{ $pb->city }}</dd></div>
                                        <div><dt>Persons</dt><dd>{{ $pb->persons }}</dd></div>
                                        @if($pb->paid_at)
                                            <div><dt>Paid on</dt><dd>{{ $pb->paid_at->format('d M Y, h:i A') }}</dd></div>
                                        @endif
                                    </dl>
                                </div>

                                {{-- COINS --}}
                                <div class="detail-card">
                                    <h4>🪙 Coins</h4>
                                    <dl>
                                        <div><dt>Login bonus</dt><dd>{{ $acc ? '+10' : '-' }}</dd></div>
                                        <div><dt>This booking (tick)</dt><dd>{{ $on ? '+' . (int) $pb->coins_awarded : '0' }}</dd></div>
                                        <div class="detail-total"><dt>Total coins</dt><dd>{{ $acc ? $coins . ' / 100' : '-' }}</dd></div>
                                        <div>
                                            <dt>Shown on user profile</dt>
                                            <dd>{{ ($on && $pb->reward_visible) ? 'Yes (green tag)' : 'No' }}</dd>
                                        </div>
                                    </dl>
                                </div>

                            </div>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="11" class="empty-row">
                            No package bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    @if($pkgBookings instanceof \Illuminate\Contracts\Pagination\Paginator && $pkgBookings->hasPages())

        <div class="pagination-wrap">
            {{ $pkgBookings->links() }}
        </div>

    @endif


@else

    {{-- ===================== DESTINATION BOOKINGS ===================== --}}

    {{-- STATS --}}

    <div class="booking-stats">

        <div class="stat-card">

            <div class="stat-label">
                Total Bookings
            </div>

            <div class="stat-number">
                {{ number_format($totalBookings) }}
            </div>

        </div>


        <div class="stat-card stat-orange">

            <div class="stat-label">
                Total Persons
            </div>

            <div class="stat-number">
                {{ number_format($totalPersons) }}
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-label">
                Pending
            </div>

            <div class="stat-number">
                {{ number_format($pendingBookings) }}
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-label">
                Confirmed
            </div>

            <div class="stat-number">
                {{ number_format($confirmedBookings) }}
            </div>

        </div>

    </div>


    {{-- FILTER --}}

    <div class="filter-box">

        <form
            action="{{ route('admin.bookings.index') }}"
            method="GET"
            class="filter-form"
        >

            <input type="hidden" name="tab" value="destinations">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search customer, phone, city or place..."
            >


            <select name="category">

                <option value="">
                    All Categories
                </option>

                <option
                    value="stay"
                    {{ request('category') == 'stay' ? 'selected' : '' }}
                >
                    Stay
                </option>

                <option
                    value="experience"
                    {{ request('category') == 'experience' ? 'selected' : '' }}
                >
                    Experience
                </option>

                <option
                    value="explore"
                    {{ request('category') == 'explore' ? 'selected' : '' }}
                >
                    Explore
                </option>

            </select>


            <select name="status">

                <option value="">
                    All Status
                </option>

                <option
                    value="pending"
                    {{ request('status') == 'pending' ? 'selected' : '' }}
                >
                    Pending
                </option>

                <option
                    value="confirmed"
                    {{ request('status') == 'confirmed' ? 'selected' : '' }}
                >
                    Confirmed
                </option>

                <option
                    value="cancelled"
                    {{ request('status') == 'cancelled' ? 'selected' : '' }}
                >
                    Cancelled
                </option>

            </select>


            <button
                type="submit"
                class="filter-btn"
            >
                Filter
            </button>


            <a
                href="{{ route('admin.bookings.index', ['tab' => 'destinations']) }}"
                class="clear-btn"
            >
                Clear
            </a>

        </form>

    </div>


    {{-- PLACE-WISE BOOKINGS --}}

    <div class="place-stats">

        <h2>
            📍 Place-wise Bookings
        </h2>


        <div class="place-grid">

            @forelse($placeStats as $place)

                <div class="place-card">

                    <div class="place-name">
                        {{ $place->place_name }}
                    </div>

                    <div class="place-info">

                        <span>
                            Bookings
                        </span>

                        <strong>
                            {{ $place->total_bookings }}
                        </strong>

                    </div>

                    <div class="place-info">

                        <span>
                            Persons
                        </span>

                        <strong>
                            {{ $place->total_persons }}
                        </strong>

                    </div>

                </div>

            @empty

                <div style="color:#888;font-size:12px;">
                    No booking data available.
                </div>

            @endforelse

        </div>

    </div>


    {{-- BOOKINGS TABLE --}}

    <div class="table-wrap">

        <table class="booking-table">

            <thead>

                <tr>

                    <th>ID</th>

                    <th>CUSTOMER</th>

                    <th>CITY</th>

                    <th>BOOKING DATE</th>

                    <th>PERSONS</th>

                    <th>PLACE</th>

                    <th>CATEGORY</th>

                    <th>PRICE</th>

                    <th>STATUS</th>

                    <th>BOOKED ON</th>

                    <th>ACTION</th>

                </tr>

            </thead>


            <tbody>

                @forelse($bookings as $booking)

                    <tr class="main-row">

                        {{-- ID --}}

                        <td>
                            #{{ $booking->id }}
                        </td>


                        {{-- CUSTOMER --}}

                        <td>

                            <div class="customer-name">
                                {{ $booking->name }}
                            </div>

                            <div class="customer-contact">
                                {{ $booking->contact }}
                            </div>

                            @if($booking->email)

                                <div class="customer-contact">
                                    {{ $booking->email }}
                                </div>

                            @endif

                        </td>


                        {{-- CITY --}}

                        <td>
                            {{ $booking->city }}
                        </td>


                        {{-- BOOKING DATE --}}

                        <td>

                            @if($booking->booking_date)

                                {{ $booking->booking_date->format('d M Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- PERSONS --}}

                        <td>

                            <strong>
                                {{ $booking->persons }}
                            </strong>

                        </td>


                        {{-- PLACE --}}

                        <td>

                            <div class="package-name">
                                {{ $booking->place_name }}
                            </div>

                        </td>


                        {{-- CATEGORY --}}

                        <td>

                            <span class="package-category">
                                {{ ucfirst($booking->category) }}
                            </span>

                        </td>


                        {{-- PRICE --}}

                        <td>

                            <span class="price">

                                ₹{{ number_format($booking->price) }}

                            </span>

                        </td>


                        {{-- STATUS --}}

                        <td>

                            <span class="status status-{{ $booking->status }}">

                                {{ ucfirst($booking->status) }}

                            </span>

                        </td>


                        {{-- BOOKED ON --}}

                        <td>

                            {{ $booking->created_at->format('d M Y') }}

                            <br>

                            <span style="color:#999;font-size:9px;">
                                {{ $booking->created_at->format('h:i A') }}
                            </span>

                        </td>


                        {{-- ACTION --}}

                        <td>

                            <div class="action-buttons">


                                {{-- EDIT --}}

                                <a
                                    href="{{ route('admin.bookings.edit', $booking) }}"
                                    class="edit-btn"
                                >
                                    Edit
                                </a>


                                {{-- DELETE --}}

                                <form
                                    action="{{ route('admin.bookings.destroy', $booking) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this booking?')"
                                    style="display:inline;"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-btn"
                                    >
                                        Delete
                                    </button>

                                </form>


                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="11"
                            class="empty-row"
                        >

                            No bookings found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION --}}

    @if($bookings->hasPages())

        <div class="pagination-wrap">

            {{ $bookings->links() }}

        </div>

    @endif

@endif

</div>

<script>
document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var row = document.getElementById(btn.getAttribute('data-toggle'));
        if (!row) return;

        var open = row.style.display !== 'none';
        row.style.display = open ? 'none' : '';
        btn.innerHTML = open ? 'Details ▾' : 'Hide ▴';
    });
});
</script>

@endsection