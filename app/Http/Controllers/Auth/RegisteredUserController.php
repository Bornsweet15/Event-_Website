<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationMail;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // dd('Form submission');

         try{

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        

        DB::beginTransaction(); //starting task like insert

      

        $otp = rand(100000, 999999);
        // $otp = sprintf('%06d', mt_rand(0, 999999));
        $verificationToken = Str::random(40);

        // manually assigned
        $user = new User(); //holding a new user table you want to insert a value into
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        // $user->role = 'user';

        // Mass assignment
        // $user = User::create()->request->all();


        // generate otp and token
        $user->email_verification_otp = $otp;
        $user->email_verification_token = $verificationToken;
        $user->save();

        Mail::to($user->email)->send(new VerificationMail($otp)); //creates a new instant class that would accept the otp.

        DB::commit(); //done with task and permenently commit to database

        // dd('Email sent');
        return redirect()->route('verify.otp', ['token' => $verificationToken])->with('success', 'We have sent you an OTP for your email verification'); //return to where you will enter otp. -> is called chaining statements together to get a particular statement. with is saved in a session

       } catch(Exception $e){
        DB::rollBack(); //if it couldn't send an email token this is where rollback comes in (undo task)
     
        Log::error('User registration failed: ' . $e->getMessage()); //gets actual message on why your registration is failing
        dd('Failed', $e->getMessage());
           return redirect()->back()->with('error', $e->getMessage());

       }

        // $user = User::create([  //hibrid method
        //     // create a new row for a new user
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        // ]);

        // event(new Registered($user));

        // Auth::login($user); 

        // return redirect(route('dashboard', absolute: false));
    }

    public function showVerificationForm($token)
    {
        // dd($token);
        // dd('we are in verification view');
        $user = User::where('email_verification_token', $token)->first();
        // dd($user);
        if(!$user) {
            abort(404, 'Invalid verification token');
        }

        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.verify-email', [
            'token' => $token, 
            'email' => $maskedEmail
        ]);
    }

    public function verifyOtp(Request $request, $token) 
    {

        // dd($token);

        try{
            $request->validate([
                'token' => 'required',
                'otp' => 'required|numeric|digits:6'
            ], [
                'otp.required' => 'Please enter the verification code',
            ]);

            $user = User::where('email_verification_token', $token)->first();
            // dd($user);

            if(!$user) {
                return redirect()->back()->with('error', 'Invalid verification token');
            }

            if($user->email_verification_otp !== $request->otp){
                return redirect()->back()->with('error', 'Invalid OTP, please try again');
            }



            $user->email_verified_at = now();
            $user->email_verification_token = null;
            $user->email_verification_otp = null;

            $user->save();

            // Auth::login($user);

            // dd('User is logged in');
            return redirect()->route('login')->with('success', 'Email verification completed, please login');
            // return redirect()->route('user.dashboard')->with('success', 'Your email has been verified and you have successfully logged in');

        } catch(Exception $e) {
            // dd($e->getMessage());
        }


    }

    private function maskEmail($email)
    {
    // validates whether it is an email or not
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //checks if the email is a valid email address if it is invalid the ! turns the condition true and makes sure the function does not process anything that is not a valid email
        return $email; //if $email is not an email return email without masking but if it is a email return email with masking
    }

    // split the email into parts. the email consists of the local part (the part before the @ i.e johndoe) and the domain part (the part after the @ i.e @gmail.com)
    list($localPart, $domain) = explode('@', $email); //explode splits the email at the @ symbol into an array ['johndoe', 'gmail.com']. 
    // list assigns the first part ['johndoe'] to the local part and the ['gmail.com'] to the domain part
    $localLength = strlen($localPart); //gets the length of the local part

    if ($localLength <= 2) { //if the local part is less than equals to 2 that is in a case where the local part of the email is short , it wont try to mask it in a fancy way but would i.e ab@gmail.com
        return '*@' . $domain; //the short email will returns with aestherics then @gmail.com (domain). **@gmail.com
    }

    // mask the local part
    $maskedLocal = $localPart[0] . str_repeat('*', $localLength - 2) . $localPart[$localLength - 1]; //localpart[0] takes the first letter of the local part, str_repeat('', localLength - 2) creates a string of aestherics and replaces all characters except first and last. 
    return $maskedLocal . '@' . $domain;

    }

    // where the assignment started
    public function resendOtp($token)
{
    $user = \App\Models\User::where('email_verification_token', $token)->first();

    if(!$user){
        return redirect()->back()->with('error', 'Invalid token');
    }

    $user->email_verification_otp = rand(100000, 999999);
    $user->save();

    Mail::to($user->email)->send(new \App\Mail\VerificationMail($user->email_verification_otp));

    return redirect()->back()->with('success', 'A new OTP has been sent to your email.');
    
}
//where it ended



}



//