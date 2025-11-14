<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthUsersController extends Controller
{
    public function Login(UserLoginRequest $request){
        if(is_numeric($request['phone_Number_or_email'])==1){
            $request->validate([
                'phone_Number_or_email'=>['digits:10','exists:users,phone_Number']
            ],[
                'phone_Number_or_email.exists'=>'The selected phone  number is invalid.'
            ]);
            $phone_Number=$request['phone_Number_or_email'];
            //return $phone_Number; 
            if(!Auth::attempt(['phone_Number' => $phone_Number, 'password' => $request['password']])){
                $message='Phone number and password does not match with our record.';
            return response()->json([
                 'data'=>[],
                 'status'=>0,
                 'message'=>$message
                ],500);
            }        
            $user=User::query()->where('phone_Number','=',$request['phone_Number_or_email'])->first();
            $token=$user->createToken("API TOKEN")->plainTextToken;
            $data=[];
            $data['user']=$user;
            $data['token']=$token;
            return response()->json([
                'status'=>1,
                'data'=>$data,
                'message'=>'User logged in successfully'
            ]);
        }else{
            $email=$request['phone_Number_or_email'];
            $request->validate([
                'phone_Number_or_email'=>['exists:users,email']
            ],[
                'phone_Number_or_email.exists'=>'The selected email is invalid.'
            ]);
            if(!Auth::attempt(['email' => $email, 'password' => $request['password']])){
                $message='Email and password does not match with our record.';
            return response()->json([
                'data'=>[],
                'status'=>0,
                'message'=>$message
               ],500);
            }
            $user=User::query()->where('email','=',$request['phone_Number_or_email'])->first();
            $token=$user->createToken("API TOKEN")->plainTextToken;
            $data=[];
            $data['user']=$user;
            $data['token']=$token;
            return response()->json([
                'status'=>1,
                'data'=>$data,
                'message'=>'User logged in successfully'
            ]);
       }
    }
}
