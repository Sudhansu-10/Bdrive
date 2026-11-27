<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Throwable;

class BookingPaymentController extends Controller
{
    /* PAYMENT PAGE: order banao aur Razorpay popup kholo */
    public function pay(Booking $booking, RazorpayService $razorpay)
    {
        $this->authorizeOwner($booking);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.pay.success', $booking->public_id);
        }

        if (!$razorpay->configured() || (float) $booking->amount < 1) {
            return redirect()
                ->route('booking', $booking->tourist_place_id)
                ->withErrors(['payment' => 'Online payment abhi available nahi hai. Kripya hume WhatsApp karein.']);
        }

        $amountPaise = (int) round($booking->amount * 100);

        // Order pehle se bana hai toh wahi reuse hoga
        if (!$booking->razorpay_order_id) {
            try {
                $order = $razorpay->createOrder(
                    $amountPaise,
                    'dstbk_' . $booking->id,
                    [
                        'booking' => $booking->public_id,
                        'place'   => mb_substr((string) $booking->place_name, 0, 100),
                    ]
                );

                $booking->update(['razorpay_order_id' => $order['id']]);
            } catch (Throwable $e) {
                report($e);

                return redirect()
                    ->route('booking', $booking->tourist_place_id)
                    ->withErrors(['payment' => 'Payment shuru nahi ho paya. Kripya dobara try karein.']);
            }
        }

        $place = $booking->touristPlace;

        return view('booking-pay', [
            'booking'     => $booking,
            'place'       => $place,
            'keyId'       => $razorpay->keyId(),
            'amountPaise' => $amountPaise,
        ]);
    }

    /* PAYMENT ke baad verify */
    public function verify(Request $request, Booking $booking, RazorpayService $razorpay)
    {
        $this->authorizeOwner($booking);

        if ($booking->payment_status === 'paid') {
            return redirect()->route('booking.pay.success', $booking->public_id);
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
            $booking->update(['payment_status' => 'failed']);

            return redirect()
                ->route('booking.pay', $booking->public_id)
                ->withErrors(['payment' => 'Payment verify nahi ho paya. Agar paise kat gaye hain toh hume WhatsApp karein.']);
        }

        $booking->update([
            'payment_status'      => 'paid',
            'status'              => 'confirmed',
            'razorpay_payment_id' => $data['razorpay_payment_id'],
            'razorpay_signature'  => $data['razorpay_signature'],
            'paid_at'             => now(),
        ]);

        return redirect()->route('booking.pay.success', $booking->public_id);
    }

    /* SUCCESS PAGE */
    public function success(Booking $booking)
    {
        $this->authorizeOwner($booking);

        abort_unless($booking->payment_status === 'paid', 404);

        $lines = [
            'Hello Beyond Drive+, maine payment kar di hai:',
            '',
            'Place: ' . $booking->place_name,
            'Booking ID: #' . $booking->id,
            'Payment ID: ' . $booking->razorpay_payment_id,
            'Amount paid: ₹' . number_format((float) $booking->amount, 2),
            '',
            'Name: ' . $booking->name,
            'Contact: ' . $booking->contact,
            'Persons: ' . $booking->persons,
            'Date: ' . $booking->booking_date->format('d-m-Y'),
        ];

        $waUrl = 'https://wa.me/' . config('odisha.whatsapp', '917077689719')
               . '?text=' . rawurlencode(implode("\n", $lines));

        return view('booking-payment-success', compact('booking', 'waUrl'));
    }

    /* Sirf booking karne wala user hi payment page dekh sake */
    private function authorizeOwner(Booking $booking): void
    {
        abort_unless(
            $booking->user_id !== null && (int) $booking->user_id === (int) auth()->id(),
            403
        );
    }
}