<?php

namespace App\Application\Auth\UseCases;

use App\Domains\User\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Exception;

class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function execute(string $email, string $password): int
    {
        // dd("i'm HErer");
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            throw new Exception('User not found');
        }

        if (!Hash::check($password, $user->getPassword())) {
            throw new Exception('Invalid password');
        }

        return $user->getId();
    }
}
