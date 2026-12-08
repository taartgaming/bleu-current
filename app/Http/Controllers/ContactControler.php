<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactControler
{

    public function create()
    {
        return view('contact.create');
    }


    public function store(Request $request)

    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required|string|max:1000',

        ]);

        $contact = new Contact();
        $contact->name = $request->input('name');
        $contact->email = $request->input('email');
        $contact->subject = $request->input('subject');
        $contact->message = $request->input('message');


        $contact->save();
        Mail::to($contact->email)->send(new ContactMessage($contact));

        return redirect()->route('contactMessage');
    }
}
