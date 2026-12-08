<?php

namespace App\Http\Controllers;

use App\Mail\ContactMailManager;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact_us');
    }

    public function store(Request $request)
    {
        // Honeypot - bots fill every field, humans never see this one
        if (!empty($request->website)) {
            return back();
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        // Store first - the enquiry must survive even if the mail server is down
        $enquiry = ContactEnquiry::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'ip_address' => $request->ip(),
        ]);

        $to = get_setting('contact_email') ?: env('MAIL_FROM_ADDRESS');

        if (!empty($to)) {
            $array = [
                'view'            => 'emails.contact_us',
                'subject'         => translate('Contact enquiry') . ': ' . $request->subject,
                'sender_name'     => $request->name,
                'sender_email'    => $request->email,
                'sender_phone'    => $request->phone,
                'enquiry_subject' => $request->subject,
                'enquiry_message' => $request->message,
            ];

            try {
                Mail::to($to)->queue(new ContactMailManager($array));
                $enquiry->update(['mail_sent' => 1]);
            } catch (\Exception $e) {
                // Saved to the database regardless - admin still sees it in the panel
                \Log::error('Contact enquiry #' . $enquiry->id . ' mail failed: ' . $e->getMessage());
            }
        }

        flash(translate('Thank you for reaching out. We will get back to you shortly.'))->success();
        return redirect()->route('contact-us');
    }
}
