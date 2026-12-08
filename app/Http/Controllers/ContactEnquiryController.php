<?php

namespace App\Http\Controllers;

use App\Mail\ContactMailManager;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ContactEnquiryController extends Controller
{
    public function __construct()
    {
        // Staff Permission Check
        $this->middleware(['permission:view_contact_enquiries'])->only(['index', 'show']);
        $this->middleware(['permission:reply_contact_enquiry'])->only('reply');
        $this->middleware(['permission:delete_contact_enquiry'])->only('destroy');
    }

    public function index(Request $request)
    {
        $sort_search = null;
        $enquiries   = ContactEnquiry::latest();

        if ($request->has('search') && $request->search != null) {
            $sort_search = $request->search;
            $enquiries = $enquiries->where(function ($query) use ($sort_search) {
                $query->where('name', 'like', '%' . $sort_search . '%')
                      ->orWhere('email', 'like', '%' . $sort_search . '%')
                      ->orWhere('phone', 'like', '%' . $sort_search . '%')
                      ->orWhere('subject', 'like', '%' . $sort_search . '%')
                      ->orWhere('message', 'like', '%' . $sort_search . '%');
            });
        }

        $enquiries = $enquiries->paginate(15);

        return view('backend.website_settings.contact_enquiries.index', compact('enquiries', 'sort_search'));
    }

    public function show($id)
    {
        $enquiry = ContactEnquiry::findOrFail($id);
        $enquiry->update(['viewed' => 1]);

        return view('backend.website_settings.contact_enquiries.show', compact('enquiry'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string|max:5000',
        ]);

        $enquiry = ContactEnquiry::findOrFail($id);

        $array = [
            'view'            => 'emails.contact_reply',
            'subject'         => translate('Re') . ': ' . $enquiry->subject,
            'sender_name'     => $enquiry->name,
            'reply_to_email'  => get_setting('contact_email') ?: env('MAIL_FROM_ADDRESS'),
            'reply_to_name'   => get_setting('site_name'),
            'reply_message'   => $request->reply_message,
            'enquiry_subject' => $enquiry->subject,
            'enquiry_message' => $enquiry->message,
        ];

        try {
            Mail::to($enquiry->email)->send(new ContactMailManager($array));
        } catch (\Exception $e) {
            \Log::error('Reply to contact enquiry #' . $enquiry->id . ' failed: ' . $e->getMessage());
            flash(translate('The reply could not be sent. Please check your SMTP settings.'))->error();
            return back()->withInput();
        }

        $enquiry->update([
            'reply_message' => $request->reply_message,
            'replied_at'    => now(),
            'replied_by'    => Auth::id(),
        ]);

        flash(translate('Reply has been sent to') . ' ' . $enquiry->email)->success();
        return redirect()->route('contact_enquiries.show', $enquiry->id);
    }

    public function destroy($id)
    {
        ContactEnquiry::findOrFail($id)->delete();

        flash(translate('Enquiry has been deleted successfully'))->success();
        return redirect()->route('contact_enquiries.index');
    }
}
