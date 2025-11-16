<?php

namespace App\Http\Controllers;

use App\Aspects\RoleRequired;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    #[RoleRequired('admin')]
    public function admin(){
        return response()->json(['admin']);
    }

    #[RoleRequired('user')]
    public function user(){
        return response()->json(['user']);
    }

    #[RoleRequired('employee')]
    public function employee(){
        return response()->json(['employee']);
    }
}
