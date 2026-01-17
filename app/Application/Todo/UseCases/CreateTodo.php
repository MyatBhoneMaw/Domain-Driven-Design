<?php

namespace App\Application\Todo\UseCases;

use App\Domains\Todo\Entities\Todo;
use App\Domains\Todo\Repositories\TodoRepositoryInterface;

class CreateTodo
{
    public function __construct(
        private TodoRepositoryInterface $repository
    ) {}

    public function execute(string $title, string $description)
    {
        $todo = new Todo(null, $title, $description, false);
        return $this->repository->create($todo);
    }
}
