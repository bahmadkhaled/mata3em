<?php

namespace App\Http\Resources;

use App\Support\ApiLocale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = ApiLocale::resolve();

        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', $locale) ?: $this->getTranslation('name', 'en'),
            'description' => $this->getTranslation('description', $locale),
            'image_url' => $this->getFirstMediaUrl('image', 'card') ?: null,
            'sort_order' => (int) $this->sort_order,
            'is_active' => (bool) $this->is_active,
            'items_count' => $this->when(isset($this->menu_items_count), (int) $this->menu_items_count),
            'items' => MenuItemResource::collection($this->whenLoaded('menuItems')),
        ];
    }
}
