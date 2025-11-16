<?php
namespace App\Aspects;

use Attribute;
use Illuminate\Support\Facades\Mail;

#[Attribute(Attribute::TARGET_METHOD)]
class OTPHandler
{
    public function after($request, $result)
    {
        $data=$request->getOriginalContent();
        $user =  $data;

        if ($user) {
            $code = rand(1000, 9999);
            $user->OTP_code = $code;
            $user->updated_at = now();
            $user->save();

            Mail::raw("Your verification code is: $code", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Email Verification Code');
            });

            //$result['data']['user'] = $user;
        }

        return response()->json([
            'message'=>'OTP code sent.',
            'data'=>$user
        ]);
    }
}
