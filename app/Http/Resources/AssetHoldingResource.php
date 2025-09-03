<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssetHoldingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asset_name' => $this->asset->name,
            'amount' => $this->amount,
            // 'asset_id' => $this->asset_id,
            'month' => $this->month,
            'year' => $this->year,
            // 'created_at' => $this->created_at->toDateTimeString(),

            // Optionally include related asset details
        ];
    }
}
