<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domains\Todo\Entities\Todo;
use App\Domains\Todo\Repositories\TodoRepositoryInterface;
use App\Http\Resources\TodoResource;

class TodoEloquentRepository implements TodoRepositoryInterface
{
    public function all($request)
    {
        $model = TodoModel::latest()->get();
        return $model;
    }

    public function create(Todo $todo)
    {
        $model = TodoModel::create([
            'title'       => $todo->title(),
            'description' => $todo->description(),
            'complete'   => $todo->completed(),
        ]);
        return $model;
        // return new Todo($model->id, $model->title, $model->description, $model->complete);
    }

    public function details($id)
    {
        $model = TodoModel::find($id);
        return $model;
    }
}
