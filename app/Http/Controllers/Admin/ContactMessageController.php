<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::orderByRaw('read_at IS NOT NULL')->latest()->paginate(20);

        return view('admin.messages.index', compact('messages'));
    }

    /** Badilisha kati ya "imesomwa" na "haijasomwa". */
    public function update(ContactMessage $message)
    {
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return back();
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return back()->with('status', 'Ujumbe umefutwa.');
    }
}