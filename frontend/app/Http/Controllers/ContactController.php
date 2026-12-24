<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.required' => 'Please enter your email.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please add a subject.',
            'subject.min' => 'Subject must be at least 3 characters.',
            'message.required' => 'Please write a message.',
            'message.min' => 'Message must be at least 10 characters.',
        ]);

        $message = ContactMessage::query()->create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        $success = SiteSetting::current()->toSiteArray()['contact']['success_message']
            ?? 'Thanks! Your message has been received.';

        return response()->json([
            'message' => $success,
            'id' => $message->id,
        ], 201);
    }
}
