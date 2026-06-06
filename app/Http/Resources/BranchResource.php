<?php

namespace App\Http\Resources;

use App\Support\ApiLocale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = ApiLocale::resolve();

        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', $locale) ?: $this->getTranslation('name', 'en'),
            'address' => $this->getTranslation('address', $locale),
            'phone' => $this->phone,
            'whatsapp_number' => $this->whatsapp_number,
            'google_maps_url' => $this->google_maps_url,
            'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
            'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
            'opening_hours' => $this->opening_hours,
            'is_active' => (bool) $this->is_active,
            'is_open_now' => $this->isOpenNow(),
        ];
    }

    protected function isOpenNow(): bool
    {
        $day = strtolower(now()->format('l'));
        $hours = $this->opening_hours[$day] ?? null;

        if (! $hours || ! ($hours['open'] ?? false)) {
            return false;
        }

        $now = now()->format('H:i');

        return $now >= ($hours['from'] ?? '00:00') && $now <= ($hours['to'] ?? '23:59');
    }
}
