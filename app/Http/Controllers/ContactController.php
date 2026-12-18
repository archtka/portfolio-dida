<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        ContactMessage::create($request->validated());

        return redirect('/#selv-deck')
            ->with('contact_success', 'Terima kasih! Pesan Anda telah tersimpan dan akan segera saya balas.');
    }
}
