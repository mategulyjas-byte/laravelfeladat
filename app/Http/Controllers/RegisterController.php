<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerificationMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = __('Registration');

        return view('register', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|min:4|max:70',
            'email' => 'required|email|unique:users,email,',
            'phone' => 'required|numeric|digits_between:4,20',
            'password' => 'required|min:5|max:40|confirmed',
        ]);

        $user = User::create($validated);

        $user->email_verified_token = Str::random(30);
        $user->save();

        Mail::to($user->email)->send(new EmailVerificationMail($user->email_verified_token, $user));

        return redirect()->to('/login/create')->with('success', __('I have sent a registration confirmation email to your email address ( :email ). Please click the link provided in the email to confirm your registration, after which you will be able to access your personal account.', ['email' => $request->email, 'time' => now()->addDays(2)->locale(config('app.locale'))->translatedFormat('Y-m-d -l H:i')]));

    }

    public function emailValidate($email_verified_token)
    {

        $user = User::where('email_verified_token', $email_verified_token)->first();

        if (! $user) {
            return redirect()->to('/register/create')->with('error', __('The time allowed for confirming your registration has expired. Please repeat the registration process.'));        }

       
         else {
            $user->update(['email_verified_at' => now(), 'email_verified_token' => Str::random(30)]);

            return redirect()->to('/login/create')->with('success', __('Dear :name ! You can now access your personal area!', ['name' => $user->name]));
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
