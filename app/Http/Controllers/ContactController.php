<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\OwnerMail;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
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
        $title = __('Connection');
        $situations = ['emotional', 'workplace', 'relationship', 'positive'];

        return view('contact', compact('title', 'situations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|min:1',
            'email' => 'required',
            'phone' => 'required|numeric|digits_between:6,20',
            'situation' => 'required|in:emotional,workplace,relationship,positive',
            'contactmessage' => 'nullable|string',

        ]);

        $contact = Contact::create($validated);

        Mail::to($contact->email)->send(new ContactMail($contact->name, $contact->situation));

        $owner = env('MAIL_OWNER');
        Mail::to($owner)->send(new OwnerMail($contact));

        return redirect()->to('/')->with('success', __('Thank you for sharing your situation with me and for placing your trust in me! I have received your inquiry regarding a mental health consultation. I will be in touch within 24 hours to discuss the next steps.'));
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
