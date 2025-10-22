<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data'=>[
                'id' => $this->id,
                'table'=>$this->table->name,
                'shift_workers'=>$this->user->name,
                'create_at'=>$this->created_at,
                'status'=>$this->status->name,
                'positions' => $this->orderMenus->map(function ($orderMenu) {
                    return [
                        'id' => $orderMenu->id,
                        'count' => $orderMenu->count,
                        'position' => $orderMenu->menu->name,
                        'price' => $orderMenu->menu->price * $orderMenu->count,
                    ];
                }),
                'price_all'=>$this->orderMenus->sum(function($orderMenu){
                    return $orderMenu->menu->price * $orderMenu->count;
            })
            ]
        ];
    }
}