<?php

namespace App\Http\Resources\Task;

use App\Http\Enums\Task\Status;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class TaskResource extends JsonResource
{
    #[OA\Schema(
        schema: "TaskResource",
        type: "object",
        properties: [
            new OA\Property(property: "id", type: "integer"),
            new OA\Property(property: "title", type: "string"),
            new OA\Property(property: "description", type: "string", nullable: true),
            new OA\Property(property: "status", type: "string")
        ]
    )]
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => Status::from($this->status)->label(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
