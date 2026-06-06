<?php

namespace App\Http\Resources;

use App\Support\ApiLocale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = ApiLocale::resolve();

        $images = $this->getMedia('images')->map(fn ($media) => $media->getUrl('card'))->values()->all();

        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', $locale) ?: $this->getTranslation('name', 'en'),
            'description' => $this->getTranslation('description', $locale),
            'price' => (float) $this->price,
            'compare_price' => $this->compare_price !== null ? (float) $this->compare_price : null,
            'is_available' => (bool) $this->is_available,
            'is_featured' => (bool) $this->is_featured,
            'allergens' => $this->allergens ?? [],
            'calories' => $this->calories,
            'sort_order' => (int) $this->sort_order,
            'images' => $images,
            'thumb_url' => $this->getFirstMediaUrl('images', 'thumb') ?: null,
        ];
    }
}
