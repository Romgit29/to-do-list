<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\Task\TaskCollection;
use App\Http\Resources\Task\TaskResource;
use App\Models\Task;
use OpenApi\Attributes as OA;

class TaskController extends Controller
{
    #[OA\Get(
        path: '/tasks',
        summary: 'Список задач',
        tags: ['Task'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TaskCollection'
                        )
                    ]
                )
            )
        ]
    )]
    public function index(): TaskCollection
    {
        $tasks = Task::orderByDesc('id')->get();

        return TaskCollection::make($tasks);
    }

    #[OA\Post(
        path: '/tasks',
        summary: 'Добавление задачи',
        tags: ['Task'],
        requestBody: new OA\RequestBody(
            content: [
                new OA\MediaType(
                    mediaType: 'multipart/form-data',
                    schema: new OA\Schema(
                        required: ['title', 'status'],
                        properties: [
                            new OA\Property(property: 'title', type: 'string'),
                            new OA\Property(property: 'description', type: 'string'),
                            new OA\Property(property: 'status', type: 'integer'),
                        ]
                    )
                )
            ]
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(ref: '#/components/schemas/TaskResource')
            )
        ]
    )]
    public function store(StoreTaskRequest $request): TaskResource
    {
        $task = Task::create($request->validated());

        return TaskResource::make($task);
    }

    #[OA\Get(
        path: '/tasks/{id}',
        summary: 'Детали задачи',
        tags: ['Task'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/TaskResource'
                )
            )
        ]
    )]
    public function show(Task $task): TaskResource
    {
        return TaskResource::make($task);
    }


    #[OA\Put(
        path: '/tasks/{id}',
        tags: ['Task'],
        summary: 'Изменение задачи',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            content: [
                new OA\MediaType(
                    mediaType: 'multipart/form-data',
                    schema: new OA\Schema(
                        properties: [
                            new OA\Property(property: 'title', type: 'string'),
                            new OA\Property(property: 'description', type: 'string'),
                            new OA\Property(property: 'status', type: 'integer'),
                        ]
                    )
                )
            ]
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
                content: new OA\JsonContent(ref: '#/components/schemas/TaskResource')
            )
        ]
    )]
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->fill($request->validated())
            ->update();

        return TaskResource::make($task);
    }

    #[OA\Delete(
        path: '/tasks/{id}',
        summary: 'Удаление задачи',
        tags: ['Task'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Успешный ответ',
            )
        ]
    )]
    public function destroy(Task $task)
    {
        $result = $task->delete();

        return response()->json(['success' => $result]);
    }
}
