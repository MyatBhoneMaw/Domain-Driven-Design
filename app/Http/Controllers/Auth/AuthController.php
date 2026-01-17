<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Application\Auth\UseCases\LoginUserUseCase;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request, LoginUserUseCase $useCase)
    {
        $userId = $useCase->execute(
            $request->email,
            $request->password
        );

        Auth::loginUsingId($userId);

        return response()->json([
            'message' => 'Login success'
        ]);
    }
}
