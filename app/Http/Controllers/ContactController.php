<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        Message::create(
            $request->validate([
                'name'    => 'required',
                'email'   => 'required|email',
                'subject' => 'nullable',
                'message' => 'required',
            ])
        );

        return back()->with('success', 'Message sent!');
    }
}

