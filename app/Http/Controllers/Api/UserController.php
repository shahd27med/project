<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::withCount('posts')->paginate(10);
        return UserResource::collection($users);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->loadCount('posts');
        return new UserResource($user);
    }
}
