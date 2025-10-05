<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BooksResource extends JsonResource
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
            'users' => [
                'id' => $this->users->id,
                'name' => $this->users->name,
                'role' => $this->users->role
            ],
            'categories' =>  [
                'id' => $this->categories->id,
                'category_name' => $this->categories->category_name
            ],
            'publisher' => $this->publisher,
            'cover' => $this->cover,
            'title' => $this->title,
            'description' => $this->description,
            'author' => $this->author,
            'published_date' => $this->published_date->format('Y-m-d'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
