<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\VerificationMail;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = User::find(Auth::id());

        // dd($user);
        // dd([
        //     'isAdmin' => Gate::allows('access-admin-dashboard'),
        //     'isUser' => Gate::allows('access-user-dashboard'),
        //     'userRole' => Auth::user()->role,

        // ]);

        // check if user needs verification
        if(!$user-> email_verified_at){
            Auth::logout();
            
            try {
                DB::beginTransaction();

                $otp = rand(100000, 999999);
                $verificationToken = Str::random(40);

                $user->email_verification_otp = $otp;
                $user->email_verification_token = $verificationToken;
                $user->save();

                Mail::to($user->email_verified_at)->send(new VerificationMail($otp));
                DB::commit();

                return redirect()->route('verify.otp',['token' => $verificationToken])->with('info','please verify your email.A verification codde has been sent');


            } catch(Exception $e) {
                DB::rollBack();

                dd($e->getMessage());

                return redirect()->route('login')->with('error','verification process failed. please try again');
            }
        }

        $request->session()->regenerate();

        // return redirect()->intended(route('dashboard', absolute: false));
        return $this->sendLoginResponse($request);
    }

    protected function sendLoginResponse(): RedirectResponse
    {
        $redirectRoutes = [
            'access-admin-dashboard' => 'admin.dashboard',
            'access-user-dashboard' => 'user.dashboard',
        ];

        foreach ($redirectRoutes as $gate => $route) {
          if (Gate::allows($gate)){
            Log::info("Redirecting to route: {$route}");
            return redirect()->intended(route($route, absolute: false));
          }
        }

        Auth::logout();
        return redirect()->route('login')->with('error', 'your account does not exist');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
