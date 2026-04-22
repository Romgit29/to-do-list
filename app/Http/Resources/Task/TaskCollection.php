<?php

namespace App\Http\Resources\Task;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

class TaskCollection extends ResourceCollection
{
    #[OA\Schema(
        schema: "TaskCollection",
        type: "array",
        items: new OA\Items(ref: "#/components/schemas/TaskResource")
    )]
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
