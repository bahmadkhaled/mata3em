<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QrCodeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'token' => $this->token,
            'scans_count' => (int) $this->scans_count,
            'menu_url' => $this->menuUrl(),
            'branch_id' => $this->branch_id,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
