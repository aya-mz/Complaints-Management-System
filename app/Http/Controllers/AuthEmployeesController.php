<?php

namespace App\Http\Controllers;

use App\Aspects\RoleRequired;
use App\Http\Requests\EmployeeLoginRequest;
use App\Models\employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthEmployeesController extends Controller
{
    public function Login(EmployeeLoginRequest $request){
        $employee=employee::query()->where('email','=',$request['email'])->first();
        if(!Hash::check($request->password, $employee->password)){
            return response()->json([
                'message'=>'Your password is incorrect..!',
                'data'=>0
            ],500);
        }
        $token=$employee->createToken("API TOKEN")->plainTextToken;
        $data=[];
        $data['employee']=$employee;
        $data['token']=$token;
        return response()->json([
            'message'=>'You has Logged in successfully..',
            'data'=>$data   
        ]);
    }

    #[RoleRequired('employee')]
    public function logout(): JsonResponse
    {
        Auth::user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>1,
            'data'=>[],
            'message'=>'logged out successfully'
        ]);
    }
}
