<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public const INTERESTS = ['Temples', 'Beaches', 'Wildlife', 'Culture', 'Adventure', 'Food', 'Heritage', 'Nature'];

    /** My Profile page (shown after login) */
    public function index()
    {
        $user = Auth::user();

        $hasUserId = Schema::hasColumn('bookings', 'user_id');
        $hasPhone  = Schema::hasColumn('users', 'phone') && !empty($user->phone);
        $userName  = mb_strtolower(trim((string) $user->name));

        // Bookings of this user: same account, same email, same phone, or same name
        $bookings = Booking::with('touristPlace')
            ->where(function ($q) use ($user, $hasUserId, $hasPhone, $userName) {
                $q->where('email', $user->email);

                if ($userName !== '') {
                    $q->orWhereRaw('LOWER(TRIM(name)) = ?', [$userName]);
                }
                if ($hasUserId) {
                    $q->orWhere('user_id', $user->id);
                }
                if ($hasPhone) {
                    $q->orWhere('contact', $user->phone);
                }
            })
            ->latest()
            ->get();

        // Link matched bookings to this account permanently
        if ($hasUserId) {
            $unlinked = $bookings->whereNull('user_id')->pluck('id');
            if ($unlinked->isNotEmpty()) {
                Booking::whereIn('id', $unlinked)->update(['user_id' => $user->id]);
            }
        }

        $bookings->each(function ($b) {
            $b->place_url = $b->tourist_place_id
                ? route('destination.show', $b->tourist_place_id)
                : null;
        });

        $active = $bookings->where('status', '!=', 'cancelled');

        $totalBookings     = $bookings->count();
        $confirmedBookings = $bookings->where('status', 'confirmed')->count();
        $pendingBookings   = $bookings->where('status', 'pending')->count();
        $totalPersons      = $active->sum('persons');
        $totalAmount       = $active->sum('price');

        return view('user.profile.index', compact(
            'user',
            'bookings',
            'totalBookings',
            'confirmedBookings',
            'pendingBookings',
            'totalPersons',
            'totalAmount'
        ));
    }

    /** Edit Profile page (create / update the profile details) */
    public function edit()
    {
        return view('user.profile.edit', [
            'user'      => Auth::user(),
            'interests' => self::INTERESTS,
        ]);
    }

    /**
     * Save profile details.
     * Sign-up only collects name, email and password, so every other
     * field is optional here: the user can fill them in any time.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'              => 'nullable|string|max:20',
            'date_of_birth'      => 'nullable|date|before:today|after:1900-01-01',
            'gender'             => 'nullable|in:male,female,other',
            'city'               => 'nullable|string|max:100',
            'state'              => 'nullable|string|max:100',
            'travel_interests'   => 'nullable|array',
            'travel_interests.*' => ['string', Rule::in(self::INTERESTS)],
            'about_me'           => 'nullable|string|max:500',
            'profile_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image'       => 'nullable|boolean',
        ]);

        // Unchecked boxes send nothing, so save an empty list explicitly
        $data['travel_interests'] = $request->input('travel_interests', []);

        // Remove current photo
        if ($request->boolean('remove_image') && $user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
            $data['profile_image'] = null;
        }

        // Upload new photo (replaces the old one)
        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        unset($data['remove_image']);

        $user->update($data);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed|different:current_password',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Current password is incorrect.'], 'updatePassword');
        }

        // 'hashed' cast on the User model hashes this automatically
        $user->update(['password' => $request->password]);

        return redirect()->route('profile.edit')->with('success', 'Password changed successfully.');
    }
}