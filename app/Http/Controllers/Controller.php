<?php

namespace App\Http\Controllers;
use App\Models\User;

abstract class Controller
{
    // app/Http/Controllers/UserController.php
public function index()
{
    $users = User::latest()->take(20)->get();
    return view('table', compact('users'));
}

}
