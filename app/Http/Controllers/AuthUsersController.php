<?php

namespace App\Http\Controllers;

use App\Aspects\OTPHandler;
use App\Aspects\RoleRequired;
use App\Http\Requests\RESendOTPCodeRequest;
use App\Http\Requests\SendOTPCodeRequest;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthUsersController extends Controller
{
    #[OTPHandler]
    public function Register(UserRegisterRequest $request){
        $user=User::query()->where('email','=',$request['email'])->where('phone_number','=',$request['phone_number'])->first();
        //return $user;
        if($user!=null&&$user['is_active']==true){
            return response()->json([
                'message'=>'This account is already exists You have log in..'
            ],422);
        }
        $users=User::query()->where('email','=',$request['email'])
                            ->orwhere('phone_number','=',$request['phone_number'])
                            ->get();
        foreach($users as $a){
            if($a['is_active']==true){
                if($a['email']==$request['email'])
                    $data=$request['email'];
                else $data=$request['phone_number'];
                return response()->json([
                    'message'=>'You entered data is already exists enter another..',
                    'data'=>$data
                ],422);                
            }
            User::query()->find($a['id'])->delete();
        }
        $user=User::query()->create([
            'name'=>$request['name'],
            'email'=>$request['email'],
            'phone_number'=>$request['phone_number'],
            'password'=>$request['password'],
            'OTP_code'=>null
        ]);       
        // return $user;
        $code = rand(1000, 9999);
        $email=$request['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Email Verification Code');
        });
        $user->OTP_code = $code;
        $user->updated_at = now();
        $user->save();
        return response()->json([
            'message'=>'OTP code sent.',
            'data'=>$user
        ]);
    }

    public function SendOTP(SendOTPCodeRequest $request){
        $user=User::query()->find($request['id']);
        if($user['updated_at']>=Carbon::now()->subHour()){
            if($user['OTP_code']==$request['code']){
                $token=$user->createToken("API TOKEN")->plainTextToken;
                $user->is_active=true;
                $user->trying_count=0;
                $user->updated_at=Carbon::now();
                $user->save();
                $data=[];
                $data['user']=$user;
                $data['token']=$token;
                return response()->json([
                    'status'=>1,
                    'data'=>$data,
                    'message'=>'User logged in successfully'
                ]);
            }
            return response()->json(['This Code is not correct.!'],500);
        }
        return response()->json([
            'message'=>'This Code is inactive now try enter email and password again..',
        ],422);
    }
    
    public function ReSendOTP(RESendOTPCodeRequest $request){
        $code=rand(1000,9999);
        $user=User::query()->find($request['id']);
        $user->OTP_code=$code;
        $user->updated_at=Carbon::now();
        $user->save();
        $email=$user['email'];
        Mail::raw("Your verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('New Email Verification Code');
        });
        return response()->json([
            'message' => 'OTP code sent.',
            'data'=>$user
        ]);        
    }
    
    public function Login(UserLoginRequest $request){
        if(is_numeric($request['phone_Number_or_email'])==1){
            $request->validate([
                'phone_Number_or_email'=>['digits:10','exists:users,phone_number']
            ],[
                'phone_Number_or_email.exists'=>'The selected phone  number is invalid.'
            ]);
            $phone_Number=$request['phone_Number_or_email'];
            //return $phone_Number; 
            $user=User::query()->where('phone_number','=',$phone_Number)->first();
            if($user['updated_at']<=Carbon::now()->subHour()&&$user['trying_count']==3)$user->trying_count=0;
            if($user['trying_count']<3){
                if(!Auth::attempt(['phone_number' => $phone_Number, 'password' => $request['password']])){
                    $message='Phone number and password does not match with our record.';
                    $user->trying_count=$user['trying_count']+1;
                    $user->updated_at=Carbon::now();
                    $user->save();
                    return response()->json([
                        'data'=>[],
                        'status'=>0,
                        'message'=>$message
                        ],500);
                }        
                $token=$user->createToken("API TOKEN")->plainTextToken;
                $user->is_active=true;
                $user->trying_count=0;
                $user->updated_at=Carbon::now();
                $user->save();
                $data=[];
                $data['user']=$user;
                $data['token']=$token;
                return response()->json([
                    'status'=>1,
                    'data'=>$data,
                    'message'=>'User logged in successfully'
                ]);
            }
            else {
                return response()->json([
                'message'=>'This account is unavailable now try again later..',
                ],422);
            }
        }
        else{
            $email=$request['phone_Number_or_email'];
            $request->validate([
                'phone_Number_or_email'=>['exists:users,email']
            ],[
                'phone_Number_or_email.exists'=>'The selected email is invalid.'
            ]);
            $user=User::query()->where('email','=',$email)->first();
            if($user['updated_at']<=Carbon::now()->subHour()&&$user['trying_count']==3)$user->trying_count=0;
            if($user['trying_count']<3){
                if(!Auth::attempt(['email' => $email, 'password' => $request['password']])){
                    $message='Email and password does not match with our record.';
                    $user->trying_count=$user['trying_count']+1;
                    $user->updated_at=Carbon::now();
                    $user->save();
                    return response()->json([
                        'data'=>[],
                        'status'=>0,
                        'message'=>$message
                    ],500);
                }
                $token=$user->createToken("API TOKEN")->plainTextToken;
                $user->is_active=true;
                $user->trying_count=0;
                $user->updated_at=Carbon::now();
                $user->save();
                $data=[];
                $data['user']=$user;
                $data['token']=$token;
                return response()->json([
                    'status'=>1,
                    'data'=>$data,
                    'message'=>'User logged in successfully'
                ]);
            }
            else {
                return response()->json([
                'message'=>'This account is unavailable now try again later..',
                ],422);
            }
       }
    }

    #[RoleRequired('user')]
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
