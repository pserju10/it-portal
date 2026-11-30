<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(StoreMessageRequest $request): RedirectResponse
    {
        Message::create($request->validated());

        return redirect()
            ->route('contact.create')
            ->with('status', 'Your message has been sent to the department.');
    }
}
