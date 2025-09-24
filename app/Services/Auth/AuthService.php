<?php
namespace App\Services\Auth;

use App\Repositories\Auth\AuthRepository;
use Illuminate\Http\Request;

function signup(Request $request)
{
    return (new AuthRepository)->createUser($request);
}
