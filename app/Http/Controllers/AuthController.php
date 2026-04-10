<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Models\User;
use App\Services\ResponseService;
class AuthController extends Controller
{
    protected $responseService;

    public function __construct(ResponseService $responseService)
    {
        $this->responseService = $responseService;
    }

    public function login()
    {
        return view('pages.auth.login');
    }

    public function storeLogin(AuthLoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        return $this->responseService->redirectWeb('tasks.index');
    }

    public function register()
    {
        return view('pages.auth.register');
    }

    public function storeRegister(AuthRegisterRequest $request)
    {
        $user = User::create($request->validated());

        auth()->login($user);

         return $this->responseService->redirectWeb('tasks.index', 'Registration successful. Welcome to the Task App!');
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->responseService->redirectWeb('login');
    }
}
