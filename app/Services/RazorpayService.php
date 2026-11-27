<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayService
{
    public function keyId(): string
    {
        return (string) config('services.razorpay.key');
    }

    private function secret(): string
    {
        return (string) config('services.razorpay.secret');
    }

    public function configured(): bool
    {
        return $this->keyId() !== '' && $this->secret() !== '';
    }

    /** "₹7,999" -> 7999 (text se pehla number nikalta hai) */
    public static function parseRupees(?string $text): ?float
    {
        if (!$text || !preg_match('/\d[\d,]*(?:\.\d+)?/', $text, $m)) {
            return null;
        }

        $n = (float) str_replace(',', '', $m[0]);

        return $n > 0 ? $n : null;
    }

    /**
     * Package ka total payable amount (rupees).
     * Price note mein "person" ho toh price x persons, warna price hi total.
     * Number na mile toh null (tab online payment nahi hoti).
     */
    public function amountFor(Package $package, int $persons): ?float
    {
        $unit = self::parseRupees($package->price);

        if ($unit === null) {
            return null;
        }

        $perPerson = stripos((string) $package->price_note, 'person') !== false;

        $total = round($perPerson ? $unit * max($persons, 1) : $unit, 2);

        return $total >= 1 ? $total : null;
    }

    /** Razorpay par order banata hai */
    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        $response = Http::withBasicAuth($this->keyId(), $this->secret())
            ->acceptJson()
            ->timeout(20)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount'   => $amountPaise,
                'currency' => 'INR',
                'receipt'  => substr($receipt, 0, 40),
                'notes'    => $notes,
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('Razorpay order failed: ' . $response->body());
        }

        return $response->json();
    }

    /** Payment ke baad signature check (isse pata chalta hai payment asli hai) */
    public function verifySignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->secret());

        return hash_equals($expected, $signature);
    }
}