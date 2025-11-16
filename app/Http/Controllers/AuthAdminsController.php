<?php

namespace App\Http\Controllers;

use App\Aspects\RoleRequired;
use App\Http\Requests\AdminLoginRequest;
use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\JsonResponse;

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
        $token=$admin->createToken("API TOKEN")->plainTextToken;
        $data=[];
        $data['admin']=$admin;
        $data['token']=$token;
        return response()->json([
            'message'=>'You has Logged in successfully..',
            'data'=>$data   
        ]);        
    }

    #[RoleRequired('admin')]
   public function logout(): JsonResponse {
        Auth::user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>1,
            'data'=>[],
            'message'=>'logged out successfully'
        ]);
    }
}
