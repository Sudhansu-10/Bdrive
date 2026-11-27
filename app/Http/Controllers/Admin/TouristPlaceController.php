<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TouristPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TouristPlaceController extends Controller
{
    /** Saare image fields ek hi jagah */
    private const IMAGE_FIELDS = [
        'activity_image_1',
        'activity_image_2',
        'activity_image_3',
        'place_image_1',
        'place_image_2',
        'place_image_3',
        'place_image_4',
        'place_image_5',
    ];

    /** Store aur update dono ke validation rules */
    private function rules(): array
    {
        $rules = [
            'category' => 'required|in:stay,experience,explore',

            // NEW
            'district' => ['required', Rule::in(config('odisha.districts'))],
            'destination_type' => ['required', Rule::in(config('odisha.destination_types'))],

            'name' => 'required|string|max:255',

            'description' => 'nullable|string',
            'highlights' => 'nullable|string',
            'things_to_do' => 'nullable|string',

            'city' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',

            'actual_price' => 'nullable|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',

            'time_taking' => 'nullable|string|max:255',

            'stay_days' => 'nullable|integer|min:1',
            'persons' => 'nullable|integer|min:1',
            'room_text' => 'nullable|string',

            'google_map_link' => 'nullable|string',
            'nearby_attractions' => 'nullable|string',

            'contact_no' => 'nullable|string|max:50',

            // PDF: max 10 MB
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'remove_pdf' => 'nullable|boolean',
        ];

        foreach (self::IMAGE_FIELDS as $field) {
            $rules[$field] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        return $rules;
    }

    /* INDEX */
    public function index()
    {
        $places = TouristPlace::latest()->paginate(15);

        return view('admin.tourist_places.index', compact('places'));
    }

    /* DOWNLOAD PDF (login required) */
    public function downloadPdf(TouristPlace $touristPlace)
    {
        abort_unless(auth()->check(), 403);

        if (
            empty($touristPlace->pdf_file) ||
            !Storage::disk('public')->exists($touristPlace->pdf_file)
        ) {
            abort(404, 'PDF file not found.');
        }

        return Storage::disk('public')->download(
            $touristPlace->pdf_file,
            Str::slug($touristPlace->name) . '.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /* CREATE */
    public function create()
    {
        return view('admin.tourist_places.create');
    }

    /* STORE */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        unset($data['remove_pdf']);

        $data['is_available'] = $request->has('is_available');

        // Stay fields sirf "stay" category ke liye
        if ($data['category'] !== 'stay') {
            $data['stay_days'] = null;
            $data['persons'] = null;
            $data['room_text'] = null;
        }

        // PDF upload
        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = $request
                ->file('pdf_file')
                ->store('tourist-place-pdfs', 'public');
        }

        // Images upload
        foreach (self::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request
                    ->file($field)
                    ->store('tourist-places', 'public');
            }
        }

        TouristPlace::create($data);

        return redirect()
            ->route('admin.tourist-places.index')
            ->with('success', 'Destination added successfully.');
    }

    /* EDIT */
    public function edit(TouristPlace $touristPlace)
    {
        return view('admin.tourist_places.edit', compact('touristPlace'));
    }

    /* UPDATE */
    public function update(Request $request, TouristPlace $touristPlace)
    {
        $data = $request->validate($this->rules());

        unset($data['remove_pdf']);

        $data['is_available'] = $request->has('is_available');

        if ($data['category'] !== 'stay') {
            $data['stay_days'] = null;
            $data['persons'] = null;
            $data['room_text'] = null;
        }

        // Images replace
        foreach (self::IMAGE_FIELDS as $field) {
            if ($request->hasFile($field)) {

                if (
                    !empty($touristPlace->{$field}) &&
                    Storage::disk('public')->exists($touristPlace->{$field})
                ) {
                    Storage::disk('public')->delete($touristPlace->{$field});
                }

                $data[$field] = $request
                    ->file($field)
                    ->store('tourist-places', 'public');
            }
        }

        // PDF replace (pehle naya store, phir purana delete)
        if ($request->hasFile('pdf_file')) {

            $newPdfPath = $request
                ->file('pdf_file')
                ->store('tourist-place-pdfs', 'public');

            if (
                $newPdfPath &&
                $touristPlace->pdf_file &&
                Storage::disk('public')->exists($touristPlace->pdf_file)
            ) {
                Storage::disk('public')->delete($touristPlace->pdf_file);
            }

            $data['pdf_file'] = $newPdfPath;

        // PDF remove (checkbox tick hai aur naya PDF nahi diya)
        } elseif ($request->boolean('remove_pdf')) {

            if (
                $touristPlace->pdf_file &&
                Storage::disk('public')->exists($touristPlace->pdf_file)
            ) {
                Storage::disk('public')->delete($touristPlace->pdf_file);
            }

            $data['pdf_file'] = null;
        }

        $touristPlace->update($data);

        return redirect()
            ->route('admin.tourist-places.index')
            ->with('success', 'Destination updated successfully.');
    }

    /* DELETE */
    public function destroy(TouristPlace $touristPlace)
    {
        foreach (self::IMAGE_FIELDS as $field) {
            if (
                !empty($touristPlace->{$field}) &&
                Storage::disk('public')->exists($touristPlace->{$field})
            ) {
                Storage::disk('public')->delete($touristPlace->{$field});
            }
        }

        if (
            $touristPlace->pdf_file &&
            Storage::disk('public')->exists($touristPlace->pdf_file)
        ) {
            Storage::disk('public')->delete($touristPlace->pdf_file);
        }

        $touristPlace->delete();

        return redirect()
            ->route('admin.tourist-places.index')
            ->with('success', 'Destination deleted successfully.');
    }
}