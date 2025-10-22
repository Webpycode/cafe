<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkShiftResource extends JsonResource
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
                'id' => $this->id,
                'start' => $this->start,
                'end' => $this->end,
                'active' => $this->active,
                'orders' => $this->orders->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'table' => $order->table->name,
                        'shift_workers' => $order->user->name,
                        'create_at' => $order->created_at,
                        'status' => $order->status->name,
                        'price' => $order->orderMenus->sum(function ($orderMenu) {
                            return $orderMenu->menu->price * $orderMenu->count;
                        })
                    ];
                }),
                'amount_for_all' => $this->orders->sum(function ($order) {
                    return $order->orderMenus->sum(function ($orderMenu) {
                        return $orderMenu->menu->price * $orderMenu->count;
                    });
                })
            ]
        ];
    }
}
