<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        return [
            'id'=> $this->id,
            'title'=> $this->title,
            'description'=> $this->description,
            'status'=> $this->status,
            'userId'=> $this->user_id,
            'createdAt'=> $this->created_at->toDateTimeString(),
            'updatedAt'=> $this->updated_at->toDateTimeString(),
        ];
    }
}
