<?php

namespace App\Http\Resources\Book;

use App\Http\Resources\Author\MinifiedAuthorResource;
use App\Http\Resources\Publisher\MinifiedPublisherResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->getId(),
            'title' => $this->resource->getTitle(),
            'description' => $this->resource->getDescription(),
            'price' => $this->resource->getPrice(),
            'author' => new MinifiedAuthorResource($this->resource->getAuthor()),
            'publisher' => new MinifiedPublisherResource($this->resource->getPublisher()),
        ];
    }
}
