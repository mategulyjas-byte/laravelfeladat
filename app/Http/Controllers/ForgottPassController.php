<?php

namespace App\Http\Controllers;

use App\Mail\ForgottPassMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgottPassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = __('New password');

        return view('forgottpass', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate(['email' => 'required| email']);

        $forgottuser = User::where('email', $request->email)->first();

        if ($forgottuser) {
            $forgottuser->password_token = Str::random(50);
            $forgottuser->password_token_send_at = now();
            $forgottuser->save();

            Mail::to($forgottuser->email)->send(new ForgottPassMail($forgottuser->password_token, $forgottuser->name, $forgottuser->email));
        }

        return redirect()->to('forgottpass/create')->with('success', __('If you are indeed a registered user, your password reminder has been sent to the provided email address (:email).', ['email' => $request->email]));
    }

    public function forgottPassVerified($password_token)
    {
        $activuser = User::where('password_token', $password_token)->first();

        if ($activuser && $activuser->email_verified_at) {
            Auth::login($activuser);
            $activuser->password_token = Str::random(50);
            $activuser->save();

            return redirect()->to('/newpass/create');

        } else {
            return redirect()->to('/login/create')->with('error', __('Your password reminder has expired; please request a new one.'));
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
