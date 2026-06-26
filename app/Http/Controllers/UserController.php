<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Events\UserRetrieved;
use App\Listeners\CreateLogListener;
use Illuminate\Support\Facades\Event;

class UserController extends Controller
{
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function getUsers()
    {
        $users = User::all();
        foreach ($users as $user) {
            event(new UserRetrieved($user));
        }
        return $users;
    }
}
