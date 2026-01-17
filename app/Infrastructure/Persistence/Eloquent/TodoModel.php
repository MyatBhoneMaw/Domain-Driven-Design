<?php

namespace App\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;

class TodoModel extends Model
{
    protected $table = 'todos';
    protected $fillable = [
        'title',
        'description',
        'complete'
    ];
}
