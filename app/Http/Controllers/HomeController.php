<?php

namespace App\Http\Controllers;

use App\Models\TouristPlace;

class HomeController extends Controller
{
    public function index()
    {
        $imageFields = [
            'place_image_1', 'place_image_2', 'place_image_3', 'place_image_4', 'place_image_5',
            'activity_image_1', 'activity_image_2', 'activity_image_3',
        ];

        $all = TouristPlace::query()->latest('id')->get()->each(function ($p) use ($imageFields) {
            $img = null;
            foreach ($imageFields as $f) {
                if (!empty($p->{$f})) { $img = $p->{$f}; break; }
            }

            $actual   = (float) ($p->actual_price ?? 0);
            $discount = (float) ($p->discount_price ?? 0);
            $now      = $discount > 0 ? $discount : ($actual > 0 ? $actual : null);
            $off      = ($discount > 0 && $actual > $discount) ? (int) round((1 - $discount / $actual) * 100) : 0;

            $p->setAttribute('cover', $img ? asset('storage/' . $img) : null);
            $p->setAttribute('price_now', $now);
            $p->setAttribute('price_was', $off > 0 ? $actual : null);
            $p->setAttribute('off_pct', $off);
        });

        // Destinations page sirf available places dikhata hai, isliye counts bhi wahi se
        $avail = $all->filter(fn ($p) => (bool) $p->is_available)->values();

        // Hero search dropdowns
        $areas = $avail->pluck('area')
            ->map(fn ($a) => trim((string) $a))->filter()->unique()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)->values();

        $districtCounts = $avail->pluck('district')
            ->map(fn ($d) => trim((string) $d))->filter()->countBy();

        $districts = collect(config('odisha.districts'))
            ->mapWithKeys(fn ($d) => [$d => (int) ($districtCounts[$d] ?? 0)]);

        $destinationTypes = config('odisha.destination_types');

        // ---- 30 districts: har district ka sirf EK card ----
        $districtCards = collect(config('odisha.districts'))
            ->map(function ($d) use ($avail) {
                $in = $avail->filter(fn ($p) => trim((string) $p->district) === $d);

                return [
                    'name'  => $d,
                    'count' => $in->count(),
                    'image' => optional($in->first(fn ($p) => $p->cover))->cover,
                    'types' => $in->pluck('destination_type')->map(fn ($t) => trim((string) $t))
                                  ->filter()->unique()->take(2)->values()->all(),
                ];
            })
            ->sortByDesc('count')   // jin districts mein places hain wo pehle
            ->values();

        // ---- Destination type wise slides (Temple, Heritage, Iconic place ...) ----
        $typeSections = collect($destinationTypes)
            ->map(function ($t) use ($avail) {
                $in = $avail->filter(fn ($p) => trim((string) $p->destination_type) === $t)->values();

                return [
                    'name'   => $t,
                    'count'  => $in->count(),
                    'places' => $in->take(12)->values(),
                ];
            })
            ->filter(fn ($s) => $s['count'] > 0)
            ->values();

        // Hero captions + JSON-LD
        $cityCards = $avail->filter(fn ($p) => trim((string) $p->city) !== '')
            ->groupBy(fn ($p) => trim($p->city))
            ->map(fn ($g, $city) => [
                'city'  => $city,
                'count' => $g->count(),
                'image' => optional($g->first(fn ($p) => $p->cover))->cover,
                'from'  => $g->pluck('price_now')->filter()->min(),
            ])
            ->sortByDesc('count')->values()->take(12);

        $places = $avail->values()->take(24);

        $offerPlaces = $avail->filter(fn ($p) => $p->off_pct >= 1)
            ->sortByDesc('off_pct')->values()->take(12);

        return view('home', compact(
            'places', 'areas', 'cityCards', 'offerPlaces',
            'districts', 'destinationTypes', 'districtCards', 'typeSections'
        ));
    }
}