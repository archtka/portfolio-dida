<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        ContactMessage::create($request->validated());

        return redirect()->route('contact.show')
            ->with('contact_success', 'Message sent. I will get back to you soon.');
    }
}
