<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    return [
        'data' => [
            'id' => $this->id ?? null,
            'table' => $this->table ? '' . $this->table->name : null,
            'shift_workers' => $this->shiftWorker->user->name ?? null,
            'create_at' => $this->created_at?->toDateTimeString() ?? now()->toDateTimeString(),
            'status' => $this->statusOrder->name ?? 'Принят',
            'price' => 0,
        ]
    ];
}
}