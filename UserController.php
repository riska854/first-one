<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function show($ids)
    {
        echo "<h1>You Enter the : " . $ids . "</h1>";
    }
}
