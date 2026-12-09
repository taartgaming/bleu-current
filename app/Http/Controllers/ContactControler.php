<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Services\ContactMailer;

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
//        Mail::to($contact->email)->send(new ContactMessage($contact));
        app(ContactMailer::class)->send($contact);

        return redirect()->route('contactMessage');
    }
}
