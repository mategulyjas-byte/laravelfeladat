<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = __('Profile');

        return view('profile', compact('title'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $title = __('Modify my details');

        return view('changinguserdata', compact('title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:4|max:70',
            'email' => ['required', 'email', Rule::unique('users')->ignore(Auth::id())],
            'phone' => 'required|numeric|digits_between:4,20',
            "current_password"=>"required|current_password",
            'password' => 'required|min:5|max:40|confirmed',
        ]);

        Auth::user()->update($validated);

        return redirect()->to('/profile')->with('success', __('You have successfully modified your details dear :name .', ['name' => Auth::user()->name]));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {}
}
