<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersResource extends JsonResource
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
            'user_id' => [
                'id' => $this->users->id,
                'name' => $this->users->name,
                'roles' => $this->users->role
            ],
            'book_id' => [
                'id' => $this->books->id,
                'title' => $this->books->title,
                'author'=> $this->books->author,
                'categories' => [
                    'id' => $this->books->categories->id,
                    'category_name' => $this->books->categories->category_name
                ]
            ],
            'order_date' => $this->order_date->format('Y-m-d'),
            'status' => $this->status,
            'return_date' => $this->return_date->format('Y-m-d'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s')
        ];
    }
}
