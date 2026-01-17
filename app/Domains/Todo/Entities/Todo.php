<?php

namespace App\Domains\Todo\Entities;

class Todo
{
    private ?int $id;
    private string $title;
    private string $description;
    private bool $complete;

    public function __construct(?int $id, $title, $description, $complete = false)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->complete = $complete;
    }

    public function id(): int
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function completed(): bool
    {
        return $this->complete;
    }
}
