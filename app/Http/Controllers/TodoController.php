<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoCreateRequest;
use App\Application\Todo\UseCases\CreateTodo;
use App\Domains\Todo\Repositories\TodoRepositoryInterface;
use App\Http\Resources\TodoResource;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function list(Request $request, TodoRepositoryInterface $repo)
    {
        return TodoResource::collection($repo->all($request->all()));
    }


    public function create(TodoCreateRequest $request, CreateTodo $useCase)
    {
        $todo = $useCase->execute($request->title, $request->description, false);
        // dd($todo);
        return new TodoResource($todo);
    }

    public function details($id, TodoRepositoryInterface $repo)
    {
        $data = $repo->details($id);
        return new TodoResource($data);
    }

    public function update(TodoCreateRequest $request, CreateTodo $useCase)
    {
        $todo = $useCase->execute($request->title, $request->description, false);
        // dd($todo);
        return new TodoResource($todo);
    }
}
