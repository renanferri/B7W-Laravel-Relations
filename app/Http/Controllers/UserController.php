<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $user = User::all();
        return $user;
    }

    public function findOne(Request $r)
    {
        $user = User::find($r->id);
        $user['addresses'] = $user->addresses;
        return $user;
    }

    public function create(Request $r)
    {
        $validator = Validator::make($r->only(['name', 'email', 'password']),[
            'name' => 'string|required',
            'email' => 'string|email|required|unique:users',
            'password' => 'string|required'
        ]);

        if ($validator->fails())
            return $validator->errors()->messages();

        $user = new User();
        $user->name = $r->name;
        $user->email = $r->email;
        $user->password = password_hash($r->password, PASSWORD_DEFAULT);
        $user->save();

        return $user;
    }
}
