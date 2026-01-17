<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Models\User as EloquentUser;
use App\Domains\User\Entities\User;
use App\Domains\User\Repositories\UserRepositoryInterface;

class UserEloquentRepository implements UserRepositoryInterface
{
    public function findByEmail(string $email): ?User
    {
        $user = EloquentUser::where('email', $email)->first();

        if (!$user) {
            return null;
        }

        return new User(
            $user->id,
            $user->email,
            $user->password
        );
    }
}
