<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\ApiResponseBuilder;
use App\Http\Controllers\Controller;
use App\Http\Requests\SignupRequest;
use App\Repositories\Auth\AuthRepository;

class AuthController extends Controller
{
    function signup(SignupRequest $request) {
        $user = (new AuthRepository)->createUser($request);
        return ApiResponseBuilder::success($user);
    }
}
