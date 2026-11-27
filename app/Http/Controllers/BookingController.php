<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TouristPlace;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    public function adminIndex(Request $request)
    {
        $query = Booking::with('touristPlace')->latest();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contact', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('place_name', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(15)->withQueryString();

        $totalBookings     = Booking::count();
        $totalPersons      = Booking::sum('persons');
        $pendingBookings   = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        $placeStats = Booking::select(
                'place_name',
                DB::raw('COUNT(*) as total_bookings'),
                DB::raw('SUM(persons) as total_persons')
            )
            ->groupBy('place_name')
            ->orderByDesc('total_bookings')
            ->get();

        return view('admin.bookings.index', compact(
            'bookings',
            'totalBookings',
            'totalPersons',
            'pendingBookings',
            'confirmedBookings',
            'placeStats'
        ));
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'contact'      => 'required|string|max:20',
            'email'        => 'nullable|email|max:150',
            'city'         => 'required|string|max:100',
            'persons'      => 'required|integer|min:1|max:100',
            'booking_date' => 'required|date',
            'status'       => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking->update($validated);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    public function adminDestroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | USER BOOKING
    |--------------------------------------------------------------------------
    */

    public function create(TouristPlace $touristPlace)
    {
        return view('booking', compact('touristPlace'));
    }

    public function store(Request $request, TouristPlace $touristPlace, RazorpayService $razorpay)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'contact'      => 'required|string|max:20',
            'email'        => 'nullable|email|max:150',
            'city'         => 'required|string|max:100',
            'persons'      => 'required|integer|min:1|max:100',
            'booking_date' => 'required|date|after_or_equal:today',
        ]);

        $persons = (int) $validated['persons'];
        $price   = $touristPlace->discount_price ?: $touristPlace->actual_price;
        $amount  = $this->amountFor($touristPlace, $persons);

        $booking = Booking::create([
            'public_id'    => (string) Str::uuid(),
            'user_id'      => auth()->id(),

            'name'         => $validated['name'],
            'contact'      => $validated['contact'],
            'email'        => $validated['email'] ?? null,
            'city'         => $validated['city'],
            'persons'      => $persons,
            'booking_date' => $validated['booking_date'],

            'tourist_place_id' => $touristPlace->id,
            'place_name'       => $touristPlace->name,
            'category'         => $touristPlace->category,
            'price'            => $price,

            'amount'         => $amount,
            'payment_status' => 'unpaid',
            'status'         => 'pending',
        ]);

        // Razorpay set hai aur amount mila -> payment page
        if ($razorpay->configured() && $amount !== null) {
            return redirect()->route('booking.pay', $booking->public_id);
        }

        // Warna purana tareeka: seedha WhatsApp
        return redirect($this->whatsappUrl($booking));
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    /**
     * Total payable amount.
     * Stay: price hi total. Baaki (experience / explore): price x persons.
     * Price na ho toh null (online payment nahi hogi).
     */
    private function amountFor(TouristPlace $place, int $persons): ?float
    {
        $unit = (float) ($place->discount_price ?: $place->actual_price);

        if ($unit <= 0) {
            return null;
        }

        $total = $place->category === 'stay'
            ? $unit
            : $unit * max($persons, 1);

        $total = round($total, 2);

        return $total >= 1 ? $total : null;
    }

    private function whatsappUrl(Booking $booking): string
    {
        $message  = "🌴 NEW TOUR BOOKING\n\n";

        $message .= "👤 Customer Details\n";
        $message .= "Name: " . $booking->name . "\n";
        $message .= "Contact: " . $booking->contact . "\n";

        if ($booking->email) {
            $message .= "Email: " . $booking->email . "\n";
        }

        $message .= "City: " . $booking->city . "\n\n";

        $message .= "📅 Booking Details\n";
        $message .= "Date: " . $booking->booking_date->format('d M Y') . "\n";
        $message .= "Persons: " . $booking->persons . "\n\n";

        $message .= "📍 Package Details\n";
        $message .= "Place: " . $booking->place_name . "\n";
        $message .= "Category: " . ucfirst($booking->category) . "\n";
        $message .= "Price: ₹" . number_format((float) $booking->price, 2) . "\n\n";

        $message .= "Booking ID: #" . $booking->id . "\n";
        $message .= "Status: Pending";

        return 'https://wa.me/' . config('odisha.whatsapp', '917205804011')
             . '?text=' . urlencode($message);
    }
}