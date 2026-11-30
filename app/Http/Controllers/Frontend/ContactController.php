<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function show()
    {
        return view('frontend.contact');
    }

    public function store(ContactRequest $request)
    {
        $thanks = 'Asante! Tumepokea ujumbe wako, tutakujibu hivi karibuni.';

        // Honeypot: binadamu hajazi sehemu iliyofichwa; bot ndiyo hujaza
        if (filled($request->input('contact_extra'))) {
            Log::warning('Honeypot imefyatuka', ['website' => $request->input('website')]);
            return redirect()->route('contact.show')->with('status', $thanks);
        }

        $message = ContactMessage::create($request->validated() + ['ip_address' => $request->ip()]);

        if ($to = config('lms.site.contact_email')) {
            try {
                Mail::raw(
                    "Ujumbe mpya kutoka {$message->name}\n"
                    . 'Simu: ' . ($message->phone ?? '-') . "\n"
                    . 'Barua pepe: ' . ($message->email ?? '-') . "\n\n"
                    . $message->message,
                    fn ($mail) => $mail->to($to)->subject('Ujumbe mpya wa mawasiliano')
                );
            } catch (Throwable $e) {
                report($e); // fomu isivunjike barua pepe ikishindwa; ujumbe umeshahifadhiwa
            }
        }

        return redirect()->route('contact.show')->with('status', $thanks);
    }
}