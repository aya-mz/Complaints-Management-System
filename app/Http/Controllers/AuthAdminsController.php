<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthAdminsController extends Controller
{
    public function login(AdminLoginRequest $request){
        $admin=admin::query()->where('email','=',$request['email'])->first();
        if(!Hash::check($request->password, $admin->password)){
            return response()->json([
                'message'=>'Your password is incorrect..!',
                'data'=>0
            ],500);
        }
        $token=$admin->createToken("admin-token")->plainTextToken;
        $data=[];
        $data['admin']=$admin;
        $data['token']=$token;
        return response()->json([
            'message'=>'You has Logged in successfully..',
            'data'=>$data   
        ]);        
    }
}
