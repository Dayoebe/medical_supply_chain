<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageSubmitted;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.public.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()
                ->route('contact')
                ->with('status', 'Thanks. Your message has been received and our implementation team will respond shortly.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['nullable', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:20', 'max:4000'],
            'website' => ['nullable', 'max:0'],
        ]);

        unset($data['website']);

        $contactMessage = ContactMessage::create([
            ...$data,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Mail::to(config('mail.contact_to'))->send(new ContactMessageSubmitted($contactMessage));

        return redirect()
            ->route('contact')
            ->with('status', 'Thanks. Your message has been received and our implementation team will respond shortly.');
    }
}
