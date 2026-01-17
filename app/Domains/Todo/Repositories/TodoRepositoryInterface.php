<?php

namespace App\Domains\Todo\Repositories;

use App\Domains\Todo\Entities\Todo;

interface TodoRepositoryInterface
{
    public function all($request);
    public function create(Todo $todo);
    public function details($id);
}
