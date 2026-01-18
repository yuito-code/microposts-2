<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserfollowController extends Controller
{
    public function store(string $id)
    {
        \Auth::user()->follow(intval($id));

        return back();
    }

    public function destroy(string $id)
    {
        \Auth::user()->unfollow(intval($id));

        return back();
    }
}
