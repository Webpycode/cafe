<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PositionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        self::$wrap = null;
        return [
            'data' => [
                'id' => $this->id,
                'table' => $this->table->name,
                'shift_workers' => $this->user->name,
                'create_at' => $this->created_at->toDateTimeString(),
                'status' => $this->status->name,
                'price' => $this->positions->sum(function ($orderMenu) {
                    return $orderMenu->product->price * $orderMenu->count;
                }),
                'positions' => $this->positions->map(function ($orderMenu) {
                    return [
                        'id' => $orderMenu->id,
                        'count' => $orderMenu->count,
                        'position' => $orderMenu->product->name,
                        'price' => $orderMenu->product->price * $orderMenu->count
                    ];
                }),
                'price_all' => $this->positions->sum(function ($orderMenu) {
                    return $orderMenu->product->price * $orderMenu->count;
                })
            ]
        ];
    }
}