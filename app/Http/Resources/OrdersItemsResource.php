<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersItemsResource extends JsonResource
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
            'orders' => [
                'id' => optional($this->orders)->id,
                'users' => [
                    'id'=> optional(optional($this->orders)->users)->id,
                    'name' => optional(optional($this->orders)->users)->name
                ],
                'status' => optional($this->orders)->status,
                'return_date' => optional(optional($this->orders)->return_date)->format('Y-m-d')
            ],
            'books' => [
                'id' => optional($this->books)->id,
                'categories' => [
                    'id' => optional(optional($this->books)->categories)->id,
                    'name' => optional(optional($this->books)->categories)->category_name
                ],
                'title' => optional($this->books)->title,
                'author' => optional($this->books)->author
            ],
            'qty' => $this->qty,
            'created_at' => optional($this->created_at)->format('Y-m-d H:i:s'),
            'updated_at' => optional($this->updated_at)->format('Y-m-d H:i:s')
        ];
    }
}
