<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageBooking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    /** 10 (login) + 90 (this) = 100 coins */
    public const BOOKING_COINS = 90;

    private function rules(): array
    {
        $rules = [
            'package_type'      => ['required', Rule::in(config('odisha.package_types'))],
            'tag_label'         => 'nullable|string|max:255',
            'title'             => 'required|string|max:255',
            'route_text'        => 'nullable|string|max:255',
            'duration'          => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:600',
            'description'       => 'nullable|string',

            'location'   => 'nullable|string|max:255',
            'area'       => 'nullable|string|max:255',
            'district'   => ['nullable', Rule::in(config('odisha.districts'))],
            'contact_no' => 'nullable|string|max:50',

            // Price: sab text (char) fields
            'old_price'  => 'nullable|string|max:100',
            'price'      => 'nullable|string|max:100',
            'price_note' => 'nullable|string|max:150',
        ];

        foreach (Package::IMAGE_FIELDS as $field) {
            $rules[$field] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        return $rules;
    }

    /* LIST */
    public function index()
    {
        $packages = Package::latest()->paginate(15);

        return view('admin.packages.index', compact('packages'));
    }

    /* CREATE */
    public function create()
    {
        return view('admin.packages.create');
    }

    /* STORE */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['is_active'] = $request->has('is_active');

        foreach (Package::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('packages', 'public');
            }
        }

        Package::create($data);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package added successfully.');
    }

    /* EDIT */
    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    /* UPDATE */
    public function update(Request $request, Package $package)
    {
        $data = $request->validate($this->rules());

        $data['is_active'] = $request->has('is_active');

        foreach (Package::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {

                if (
                    !empty($package->{$field}) &&
                    Storage::disk('public')->exists($package->{$field})
                ) {
                    Storage::disk('public')->delete($package->{$field});
                }

                $data[$field] = $request->file($field)->store('packages', 'public');
            }
        }

        $package->update($data);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    /* DELETE */
    public function destroy(Package $package)
    {
        foreach (Package::IMAGE_FIELDS as $field) {
            if (
                !empty($package->{$field}) &&
                Storage::disk('public')->exists($package->{$field})
            ) {
                Storage::disk('public')->delete($package->{$field});
            }
        }

        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | PACKAGE BOOKINGS (admin): tick / edit
    |--------------------------------------------------------------------------
    */

    /** Tick = booking approved (+ coins if the user has an account). Untick = removed. */
    public function toggle(Request $request, PackageBooking $packageBooking)
    {
        $message = $this->applyApproval($packageBooking, $request->boolean('approved'));

        return back()->with('success', $message);
    }

    /** Edit page of one package booking */
    public function bookingEdit(PackageBooking $packageBooking)
    {
        $packageBooking->load('package');

        return view('admin.package-bookings.edit', [
            'booking' => $packageBooking,
        ]);
    }

    /** Save the edit page */
    public function bookingUpdate(Request $request, PackageBooking $packageBooking)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'contact'      => 'required|string|max:20',
            'email'        => 'nullable|email|max:150',
            'city'         => 'required|string|max:100',
            'persons'      => 'required|integer|min:1|max:100',
            'booking_date' => 'required|date',
            'status'       => 'required|in:pending,paid,failed,cancelled',
        ]);

        $packageBooking->update($data);

        $message = 'Booking updated successfully.';

        // approval checkbox on the edit page
        $wantApproved = $request->boolean('approved');

        if ($wantApproved !== (bool) $packageBooking->approved_at) {
            $message .= ' ' . $this->applyApproval($packageBooking, $wantApproved);
        }

        return redirect()
            ->route('admin.bookings.index', ['tab' => 'packages'])
            ->with('success', $message);
    }

    /**
     * Approve / un-approve a package booking.
     * forceFill() is used so it works even if the model's $fillable does not list these columns.
     */
    private function applyApproval(PackageBooking $booking, bool $on): string
    {
        // ---------- UNTICK ----------
        if (!$on) {
            $booking->forceFill([
                'approved_at'    => null,
                'coins_awarded'  => 0,
                'reward_visible' => false,
            ])->save();

            return 'Approval removed. Coins taken back and the reward tag is hidden.';
        }

        // ---------- TICK ----------
        if ($booking->approved_at) {
            return 'Booking is already approved.';
        }

        // find the user account (by user_id, else by email)
        $userId = $booking->user_id
            ?: ($booking->email ? User::where('email', $booking->email)->value('id') : null);

        $coins = 0;

        if ($userId) {
            // coins are given only once per user
            $alreadyGotCoins = PackageBooking::where('user_id', $userId)
                ->where('id', '!=', $booking->id)
                ->whereNotNull('approved_at')
                ->where('coins_awarded', '>', 0)
                ->exists();

            $coins = $alreadyGotCoins ? 0 : self::BOOKING_COINS;
        }

        $booking->forceFill([
            'user_id'        => $userId ?: $booking->user_id,
            'approved_at'    => now(),
            'coins_awarded'  => $coins,
            'reward_visible' => $coins > 0,
        ])->save();

        if ($coins > 0) {
            return 'Approved. The user now has 100 coins and sees the reward on their profile.';
        }

        return $userId
            ? 'Approved. (This user already got coins from another booking.)'
            : 'Approved. (No user account found for this booking, so no coins were given.)';
    }
}