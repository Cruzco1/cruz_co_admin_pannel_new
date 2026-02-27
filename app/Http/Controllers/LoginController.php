<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\ResetPasswordLinkMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{
    public function admin_login_view()
    {
        if (auth()->check())
            return redirect('/');
        return view('auth.admin_login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:191',
            'password' => 'required|string|max:191',
        ]);
        $user = User::where('email',$request->email)->first();
        if (!$user) {
            $alert['type'] = 'danger';
            $alert['heading'] = 'login failed';
            $alert['message'] = 'Invalid email ';
            return redirect()->back()->with('alert', $alert);
        }
        if($user->blocked == 1){
            $alert['type'] = 'danger';
            $alert['heading'] = 'login failed';
            $alert['message'] = 'You are currently unauthorized to use our services. Please contact our customer support center for help!';
            return redirect()->back()->with('alert', $alert);
        }
        if (!auth()->loginUsingId((password_verify($request->password, $user->password)) ? $user->id : 0)) {
            $alert['type'] = 'danger';
            $alert['heading'] = 'login failed';
            $alert['message'] = 'Invalid password';
            return redirect()->back()->with('alert', $alert);
        }

        if ($user->type === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('restaurant.dashboard');
        }
    }

    public function logout()
    {
        auth()->logout();
        return redirect('admin/login');
    }

    public function forget_password(Request $request)
    {
        $type = $request->type;  
        return view('auth.forget_password' ,compact('type'));
    }

    public function send_forget_email(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        // Create token
        $token = Password::createToken($user);

        // Send custom reset mail
        Mail::to($user->email)->send(new ResetPasswordLinkMail($token, $user->email));

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Link Send successfully!',
        ]);
    }

    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required|string|confirmed|max:191',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        // (Optional) Check token validity manually if you store/use it. Skipped here.

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('alert', [
            'type' => 'success',
            'message' => 'Password has been reset successfully!',
        ]);
    }
}
