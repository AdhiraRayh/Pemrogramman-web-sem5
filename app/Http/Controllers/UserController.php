<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::all());
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load('media')); // koleksi pengguna
    }
}
