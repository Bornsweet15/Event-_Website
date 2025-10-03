<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use Exception;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\password;

class ForgetPasswordController extends Controller
{
    public function ShowEmailForm()
    {
        return view("auth.passwords.forgetpassword");
    }

    public function submitEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        try {

            DB::beginTransaction();
            $user = User::where('email', $request->email)->first();

            // dd($user);

            if (!$user) {
                return redirect()->back()->withErrors(['email' => 'we could not find a user with this email address']);
            }

            $resetToken = Str::random(40);
            $otp = rand(100000, 999999);

            $user->password_reset_token = $resetToken;
            $user->password_reset_otp = $otp;
            $user->password_reset_token_expires_at = now()->addMinutes(30);

            $user->save();

            Mail::to($user->email)->send(new PasswordResetOtpMail($otp));
            DB::commit();

           

            return redirect()->route('confirm.code', ['token' => $resetToken])->with('success', 'we have sent an OTP to 
          your email to reset your password ');
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong, pls try agin later');
        }
    }

    public function showConfirmationCode($token)
    {
        $user = User::where('password_reset_token', $token)
            ->where('password_reset_token_expires_at', '>', now())->first();
        if (!$user) {
            return redirect()->back()->with('error', 'invalid or expired token');
        }

        $maskedEmail = $this->maskEmail($user->email);


        return view('auth.passwords.confirm-code', [
            'token' => $token,
            'email' => $maskedEmail,
            'expiresAt' => $user->password_reset_token_expires_at
        ]);
        
    }

public function verifyPasswordOtp(Request $request, $token){
     try{
            $request->validate([
                'token' => 'required',
                'otp' => 'required|numeric|digits:6'
            ], [
                'otp.required' => 'Please enter the verification code',
            ]);

            $user = User::where('password_reset_token', $token)
            ->where('password_reset_token_expires_at', '>', now())->first();

            
// 
            if(!$user) {
                return redirect()->back()->with('error', 'Invalid or expired token');
            }

            if($user->password_reset_otp !== $request->otp) {
                return redirect()->back()->with('error', 'Invalid OTP, please try again');
            }

// dd($user);

            // $user->email_verified_at = now();
            // $user->email_verification_token = null;
            // $user->email_verification_otp = null;

            $user->save();

            // Auth::login($user);

            // dd('User is logged in');
            return redirect()->route('password.reset.form', ['token' => $token]);
            // return redirect()->route('user.dashboard')->with('success', 'Your email has been verified and you have successfully logged in');

        } catch(Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
}

public function showResetPasswordForm($token) {
     $user = User::where('password_reset_token', $token)
            ->where('password_reset_token_expires_at', '>', now())->first();

        if(!$user) {
                return redirect()->back()->with('error', 'Invalid or expired token');
            }    


    // return view('auth.passwords.reset-password', ['token' => $token]);
    return view('auth.passwords.reset-password',compact('token'));

}

    // email masking 
private function maskEmail($email): string
    {
        $emailParts = explode("@", $email);
        $name = $emailParts[0];
        $domain = $emailParts[1];

        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));

        return $maskedName . '@' . $domain;

        
    }
}

// [
//             'email.required' => 'please enter your email address',
//             'email' => 'this does not look like a valid email address',
//             'email.exists' => 'this email does not exist'
//         ]
// return back()->with('success', 'an otp has been sent to your email address');