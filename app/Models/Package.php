<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public const IMAGE_FIELDS = ['image_1', 'image_2', 'image_3', 'image_4'];

    protected $fillable = [
        'package_type',
        'tag_label',
        'title',
        'route_text',
        'duration',
        'short_description',
        'description',

        'location',
        'area',
        'district',
        'contact_no',

        'old_price',
        'price',
        'price_note',

        'image_1',
        'image_2',
        'image_3',
        'image_4',

        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Upload ki hui sabhi images ke URL (max 4) */
    public function getImageUrlsAttribute(): array
    {
        $urls = [];

        foreach (self::IMAGE_FIELDS as $field) {
            if (!empty($this->{$field})) {
                $urls[] = asset('storage/' . $this->{$field});
            }
        }

        return $urls;
    }

    /** Pehli image (card ke liye) */
    public function getCoverAttribute(): ?string
    {
        return $this->image_urls[0] ?? null;
    }
}