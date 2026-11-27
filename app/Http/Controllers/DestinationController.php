<?php

namespace App\Http\Controllers;

use App\Models\TouristPlace;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = TouristPlace::query()->where('is_available', true);

        if ($request->filled('area')) {
            $query->where('area', trim($request->area));
        }
        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }
        if ($request->filled('destination_type')) {
            $query->where('destination_type', $request->destination_type);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(NULLIF(discount_price,0), NULLIF(actual_price,0), 0) >= ?', [$request->min_price]);
        }
        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(NULLIF(discount_price,0), NULLIF(actual_price,0), 0) <= ?', [$request->max_price]);
        }

        $places = $query->latest()->paginate(12)->withQueryString();

        $categories = [
            'stay'       => 'Stay',
            'experience' => 'Experience',
            'explore'    => 'Explore',
        ];

        $destinationTypes = config('odisha.destination_types');

        // 30 districts + har ek ki available places ka count
        $counts = TouristPlace::where('is_available', true)
            ->whereNotNull('district')
            ->selectRaw('district, COUNT(*) as total')
            ->groupBy('district')
            ->pluck('total', 'district');

        $districts = collect(config('odisha.districts'))
            ->mapWithKeys(fn ($d) => [$d => (int) ($counts[$d] ?? 0)]);

        $areas = TouristPlace::whereNotNull('area')
            ->where('area', '!=', '')
            ->distinct()->orderBy('area')->pluck('area');

        $cities = TouristPlace::whereNotNull('city')
            ->where('city', '!=', '')
            ->when($request->filled('district'), fn ($q) => $q->where('district', $request->district))
            ->when($request->filled('area'), fn ($q) => $q->where('area', trim($request->area)))
            ->distinct()->orderBy('city')->pluck('city');

        return view('destinations', compact(
            'places', 'categories', 'districts', 'destinationTypes', 'areas', 'cities'
        ));
    }
}