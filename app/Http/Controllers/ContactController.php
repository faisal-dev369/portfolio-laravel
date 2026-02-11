<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Save to DB
        ContactMessage::create($data);

        // Send email notification
        Mail::to(config('mail.from.address'))
            ->send(new ContactReceived($data));

        // ✅ Return JSON instead of redirect
        return response()->json([
            'success' => true,
            'message' => 'Thanks! Your message has been sent.'
        ]);
    }
}
