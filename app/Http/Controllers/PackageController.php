<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PackageBooking;
use App\Services\RazorpayService;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /* LISTING */
    public function index(Request $request)
    {
        $query = Package::query()->where('is_active', true);

        if ($request->filled('package_type')) {
            $query->where('package_type', $request->package_type);
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('q')) {
            $term = '%' . $request->q . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('route_text', 'like', $term)
                  ->orWhere('location', 'like', $term);
            });
        }

        $packages = $query->latest()->paginate(9)->withQueryString();

        $types     = config('odisha.package_types');
        $districts = config('odisha.districts');

        return view('packages.index', compact('packages', 'types', 'districts'));
    }

    /* DETAILS (View More) */
    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);

        $related = Package::where('is_active', true)
            ->where('id', '!=', $package->id)
            ->where('package_type', $package->package_type)
            ->latest()
            ->take(3)
            ->get();

        return view('packages.show', compact('package', 'related'));
    }

    /* ENQUIRY (chhota form) -> WhatsApp */
    public function enquiry(Request $request, Package $package)
    {
        abort_unless($package->is_active, 404);

        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'phone'       => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'travel_date' => 'nullable|date',
            'persons'     => 'nullable|integer|min:1|max:100',
            'message'     => 'nullable|string|max:500',
        ]);

        $lines = [
            'Hello Beyond Drive+, mujhe is package ki details chahiye:',
            '',
            'Package: ' . $package->title,
            'Type: ' . $package->package_type,
        ];

        if ($package->duration) $lines[] = 'Duration: ' . $package->duration;
        if ($package->price)    $lines[] = 'Price: ' . $package->price;

        $lines[] = 'Link: ' . route('packages.show', $package);
        $lines[] = '';
        $lines[] = 'Name: ' . $data['name'];
        $lines[] = 'Phone: ' . $data['phone'];

        if (!empty($data['travel_date'])) $lines[] = 'Travel date: ' . $data['travel_date'];
        if (!empty($data['persons']))     $lines[] = 'Persons: ' . $data['persons'];
        if (!empty($data['message']))     $lines[] = 'Message: ' . $data['message'];

        return redirect()->away($this->waUrl($lines));
    }

    /* BOOKING PAGE ("Book this now" par khulta hai) */
    public function book(Package $package)
    {
        abort_unless($package->is_active, 404);

        return view('packages.book', compact('package'));
    }

    /* BOOKING SUBMIT -> booking save -> payment page */
    public function bookStore(Request $request, Package $package, RazorpayService $razorpay)
    {
        abort_unless($package->is_active, 404);

        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'contact'      => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email'        => 'nullable|email|max:150',
            'city'         => 'required|string|max:100',
            'persons'      => 'required|integer|min:1|max:100',
            'booking_date' => 'required|date|after_or_equal:today',
        ]);

        $amount = $razorpay->amountFor($package, (int) $data['persons']);

        // Razorpay set nahi hai ya price number nahi hai -> purana WhatsApp tareeka
        if (!$razorpay->configured() || $amount === null) {
            return redirect()->away($this->waUrl($this->bookingLines($package, $data)));
        }

        $booking = PackageBooking::create([
            'package_id'   => $package->id,
            'user_id'      => auth()->id(),
            'name'         => $data['name'],
            'contact'      => $data['contact'],
            'email'        => $data['email'] ?? null,
            'city'         => $data['city'],
            'persons'      => (int) $data['persons'],
            'booking_date' => $data['booking_date'],
            'amount'       => $amount,
            'currency'     => 'INR',
            'status'       => 'pending',
        ]);

        return redirect()->route('packages.pay', $booking);
    }

    /* WhatsApp message ki lines (fallback ke liye) */
    private function bookingLines(Package $package, array $data): array
    {
        $lines = [
            'Hello Beyond Drive+, mujhe ye package book karna hai:',
            '',
            'Package: ' . $package->title,
            'Type: ' . $package->package_type,
        ];

        if ($package->tag_label)  $lines[] = 'Tag: ' . $package->tag_label;
        if ($package->route_text) $lines[] = 'Route: ' . $package->route_text;
        if ($package->duration)   $lines[] = 'Duration: ' . $package->duration;
        if ($package->price)      $lines[] = 'Price: ' . $package->price . ($package->price_note ? ' (' . $package->price_note . ')' : '');

        $lines[] = 'Link: ' . route('packages.show', $package);
        $lines[] = '';
        $lines[] = '--- Booking Details ---';
        $lines[] = 'Name: ' . $data['name'];
        $lines[] = 'Contact: ' . $data['contact'];

        if (!empty($data['email'])) $lines[] = 'Email: ' . $data['email'];

        $lines[] = 'Travelling from: ' . $data['city'];
        $lines[] = 'Persons: ' . $data['persons'];
        $lines[] = 'Booking date: ' . $data['booking_date'];

        return $lines;
    }

    private function waUrl(array $lines): string
    {
        return 'https://wa.me/' . config('odisha.whatsapp', '917205804011
')
             . '?text=' . rawurlencode(implode("\n", $lines));
    }
}