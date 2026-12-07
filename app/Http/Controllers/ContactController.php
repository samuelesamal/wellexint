<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    public function send(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'min:4', 'max:150'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        $recipient = config('site.contact_recipient') ?: config('site.contact.email');

        Mail::raw(
            "Name: {$data['name']}\nEmail: {$data['email']}\n\n{$data['message']}",
            fn ($mail) => $mail->to($recipient)->replyTo($data['email'], $data['name'])
                ->subject('Website enquiry: '.$data['subject'])
        );

        return $request->expectsJson()
            ? response()->json(['message' => 'Thank you, your message has been sent.'])
            : back()->with('status', 'Thank you, your message has been sent.');
    }
}
