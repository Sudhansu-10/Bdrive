<?php

namespace App\Http\Controllers;

use App\Models\PackageBooking;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Throwable;

class PackagePaymentController extends Controller
{
    /* PAYMENT PAGE: order banao aur Razorpay popup kholo */
    public function pay(PackageBooking $booking, RazorpayService $razorpay)
    {
        if ($booking->isPaid()) {
            return redirect()->route('packages.pay.success', $booking);
        }

        if (!$razorpay->configured()) {
            return redirect()
                ->route('packages.book', $booking->package_id)
                ->withErrors(['payment' => 'Online payment abhi available nahi hai. Kripya hume WhatsApp karein.']);
        }

        $amountPaise = (int) round($booking->amount * 100);

        // Order pehle se bana hai toh wahi reuse hoga
        if (!$booking->razorpay_order_id) {
            try {
                $order = $razorpay->createOrder(
                    $amountPaise,
                    'pkgbk_' . $booking->id,
                    [
                        'booking' => $booking->public_id,
                        'package' => mb_substr($booking->package->title, 0, 100),
                    ]
                );

                $booking->update(['razorpay_order_id' => $order['id']]);
            } catch (Throwable $e) {
                report($e);

                return redirect()
                    ->route('packages.book', $booking->package_id)
                    ->withErrors(['payment' => 'Payment shuru nahi ho paya. Kripya dobara try karein.']);
            }
        }

        return view('packages.pay', [
            'booking'     => $booking,
            'package'     => $booking->package,
            'keyId'       => $razorpay->keyId(),
            'amountPaise' => $amountPaise,
        ]);
    }

    /* PAYMENT ke baad verify */
    public function verify(Request $request, PackageBooking $booking, RazorpayService $razorpay)
    {
        if ($booking->isPaid()) {
            return redirect()->route('packages.pay.success', $booking);
        }

        $data = $request->validate([
            'razorpay_payment_id' => 'required|string|max:100',
            'razorpay_order_id'   => 'required|string|max:100',
            'razorpay_signature'  => 'required|string|max:255',
        ]);

        // Order isi booking ka hona chahiye
        $validOrder = $booking->razorpay_order_id
            && hash_equals($booking->razorpay_order_id, $data['razorpay_order_id']);

        $validSignature = $validOrder && $razorpay->verifySignature(
            $data['razorpay_order_id'],
            $data['razorpay_payment_id'],
            $data['razorpay_signature']
        );

        if (!$validSignature) {
            $booking->update(['status' => 'failed']);

            return redirect()
                ->route('packages.pay', $booking)
                ->withErrors(['payment' => 'Payment verify nahi ho paya. Agar paise kat gaye hain toh hume WhatsApp karein.']);
        }

        $booking->update([
            'status'              => 'paid',
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature'  => $data['razorpay_signature'],
            'paid_at'             => now(),
        ]);

        return redirect()->route('packages.pay.success', $booking);
    }

    /* SUCCESS PAGE */
    public function success(PackageBooking $booking)
    {
        abort_unless($booking->isPaid(), 404);

        $package = $booking->package;

        $lines = [
            'Hello Beyond Drive+, maine payment kar di hai:',
            '',
            'Package: ' . $package->title,
            'Booking ID: ' . strtoupper(substr($booking->public_id, 0, 8)),
            'Payment ID: ' . $booking->razorpay_payment_id,
            'Amount paid: ₹' . number_format($booking->amount, 2),
            '',
            'Name: ' . $booking->name,
            'Contact: ' . $booking->contact,
            'Persons: ' . $booking->persons,
            'Travel date: ' . $booking->booking_date->format('d-m-Y'),
        ];

        $waUrl = 'https://wa.me/' . config('odisha.whatsapp', '917077689719')
               . '?text=' . rawurlencode(implode("\n", $lines));

        return view('packages.payment-success', compact('booking', 'package', 'waUrl'));
    }
}