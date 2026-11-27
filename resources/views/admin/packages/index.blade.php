@extends('layouts.app')

@section('title', 'Admin - Packages')

@section('content')

<style>
.al{max-width:1350px;margin:45px auto;padding:0 20px}
.al *{box-sizing:border-box}
.al-head{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:25px}
.al-head h1{margin:0;color:#06265d;font-size:clamp(24px,3vw,30px);font-weight:800}
.al-head p{margin:7px 0 0;color:#777;font-size:13px}
.al-btns{display:flex;gap:10px;flex-wrap:wrap}
.al-add{display:inline-flex;align-items:center;gap:7px;background:#f58220;color:#fff;padding:13px 20px;border-radius:8px;font-size:12px;font-weight:800;text-decoration:none;transition:.25s;white-space:nowrap}
.al-add:hover{background:#06265d}
.al-alt{background:#eef3fb;color:#06265d}
.al-ok{background:#eaf8ef;border:1px solid #c9ebd5;color:#16833b;padding:13px 16px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:700}
.al-wrap{overflow-x:auto;background:#fff;border-radius:15px;box-shadow:0 10px 40px rgba(0,0,0,.07);border:1px solid #eee}
.al-table{width:100%;border-collapse:separate;border-spacing:0;min-width:980px}
.al-table th{background:#06265d;color:#fff;padding:15px 14px;text-align:left;font-size:11px;font-weight:800;letter-spacing:.4px;white-space:nowrap}
.al-table td{padding:13px 14px;border-bottom:1px solid #eee;font-size:12px;color:#444;vertical-align:middle}
.al-table tbody tr:hover{background:#fffaf5}
.al-table tbody tr:last-child td{border-bottom:0}
.al-img{width:70px;height:55px;border-radius:8px;overflow:hidden;background:#f1f1f1;border:1px solid #e5e5e5;display:flex;align-items:center;justify-content:center;color:#999;font-size:9px}
.al-img img{width:100%;height:100%;object-fit:cover}
.al-name strong{display:block;color:#06265d;font-size:13px;font-weight:800;margin-bottom:3px}
.al-name span{color:#999;font-size:10px}
.al-tag{display:inline-flex;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800;text-transform:uppercase;background:#fff1e6;color:#f58220}
.al-price{font-weight:800;color:#f58220;font-size:13px;white-space:nowrap}
.al-old{color:#999;text-decoration:line-through;margin-right:5px;font-size:10px;font-weight:500}
.al-st{display:inline-flex;align-items:center;gap:5px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800;white-space:nowrap}
.al-st i{width:6px;height:6px;border-radius:50%;background:currentColor}
.on{color:#16833b;background:#eaf8ef}.off{color:#c62828;background:#ffeded}
.al-act{display:flex;gap:7px;white-space:nowrap}
.al-edit,.al-del,.al-view{height:32px;padding:0 11px;display:inline-flex;align-items:center;border-radius:6px;font-size:10px;font-weight:800;text-decoration:none;border:0;cursor:pointer;font-family:inherit}
.al-edit{color:#06265d;background:#eef3fb}.al-edit:hover{background:#06265d;color:#fff}
.al-view{color:#16833b;background:#eaf8ef}.al-view:hover{background:#16833b;color:#fff}
.al-del{color:#d62828;background:#fff0f0}.al-del:hover{background:#d62828;color:#fff}
.al-empty{text-align:center;padding:60px 20px!important;color:#888!important}
.al-pager{margin-top:25px;display:flex;justify-content:center}
@media(max-width:700px){.al{margin:25px auto;padding:0 12px}.al-btns,.al-add{width:100%;justify-content:center}}
</style>

<div class="al">

    <div class="al-head">
        <div>
            <h1>Packages</h1>
            <p>Odisha tour packages manage karein: images, price aur status.</p>
        </div>

        <div class="al-btns">
            <a href="{{ route('admin.tourist-places.index') }}" class="al-add al-alt">← Destinations</a>
            <a href="{{ route('admin.packages.create') }}" class="al-add"><span>+</span> Add Package</a>
        </div>
    </div>

    @if(session('success'))
        <div class="al-ok">{{ session('success') }}</div>
    @endif

    <div class="al-wrap">
        <table class="al-table">
            <thead>
                <tr>
                    <th>IMAGE</th>
                    <th>PACKAGE</th>
                    <th>TYPE</th>
                    <th>DISTRICT</th>
                    <th>PRICE</th>
                    <th>DURATION</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
            @forelse($packages as $pk)
                <tr>
                    <td>
                        <div class="al-img">
                            @if($pk->cover)<img src="{{ $pk->cover }}" alt="{{ $pk->title }}">@else No Image @endif
                        </div>
                    </td>
                    <td>
                        <div class="al-name">
                            <strong>{{ $pk->title }}</strong>
                            <span>{{ $pk->tag_label }}{{ $pk->tag_label && $pk->route_text ? ' · ' : '' }}{{ $pk->route_text }}</span>
                        </div>
                    </td>
                    <td><span class="al-tag">{{ $pk->package_type }}</span></td>
                    <td>{{ $pk->district ?: '-' }}</td>
                    <td>
                        @if($pk->old_price)<span class="al-old">{{ $pk->old_price }}</span>@endif
                        <span class="al-price">{{ $pk->price ?: '—' }}</span>
                    </td>
                    <td>{{ $pk->duration ?: '—' }}</td>
                    <td>
                        @if($pk->is_active)
                            <span class="al-st on"><i></i>Active</span>
                        @else
                            <span class="al-st off"><i></i>Hidden</span>
                        @endif
                    </td>
                    <td>
                        <div class="al-act">
                            <a class="al-view" href="{{ route('packages.show', $pk) }}" target="_blank" rel="noopener">View</a>
                            <a class="al-edit" href="{{ route('admin.packages.edit', $pk) }}">Edit</a>
                            <form action="{{ route('admin.packages.destroy', $pk) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="al-del" onclick="return confirm('Delete this package?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="al-empty">
                        <div style="font-size:35px;margin-bottom:10px">🧳</div>
                        <strong style="display:block;color:#555;font-size:14px;margin-bottom:5px">No packages yet</strong>
                        Pehla Odisha package add karein.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($packages->hasPages())
        <div class="al-pager">{{ $packages->links() }}</div>
    @endif

</div>

@endsection