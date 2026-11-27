<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TouristPlace extends Model
{
    protected $fillable = [
        'category',
        'district',
        'destination_type',

        'name',
        'description',
        'highlights',
        'things_to_do',

        'city',
        'area',
        'state',
        'country',

        'actual_price',
        'discount_price',
        'time_taking',

        'stay_days',
        'persons',
        'room_text',

        'is_available',

        'activity_image_1',
        'activity_image_2',
        'activity_image_3',

        'place_image_1',
        'place_image_2',
        'place_image_3',
        'place_image_4',
        'place_image_5',

        'google_map_link',
        'nearby_attractions',
        'contact_no',
        'pdf_file',
    ];

    protected $casts = [
        'actual_price'   => 'decimal:2',
        'discount_price' => 'decimal:2',
        'stay_days'      => 'integer',
        'persons'        => 'integer',
        'is_available'   => 'boolean',
    ];
}
