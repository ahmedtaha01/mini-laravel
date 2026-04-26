<?php

namespace App\Controllers;

use App\Services\UserService;

class UserController
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        
        return "Hello from UserController 🚀";
    }

    public function show($id)
    {
        return "User from Controller: " . $id;
    }
}