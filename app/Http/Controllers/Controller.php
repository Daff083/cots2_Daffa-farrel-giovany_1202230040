<?php

namespace App\Http\Controllers;
// import Controller
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
// import BaseController
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
