@extends('emails.layouts.master')

@section('header_title'){{ translate('New Contact Enquiry') }}@endsection
@section('header_subtitle'){{ translate('Someone has submitted the contact form on your website') }}@endsection
@section('preheader'){{ $sender_name }} - {{ $enquiry_subject }}@endsection

@section('content')
    @php
        $brand = get_setting('base_color', '#e62e04');
        $label = 'font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#8d8d99; padding:6px 12px 6px 0; vertical-align:top; white-space:nowrap;';
        $value = 'font-family:Arial,Helvetica,sans-serif; font-size:14px; color:#3a3a44; padding:6px 0; vertical-align:top;';
    @endphp

    <p style="margin:0 0 20px 0;">
        {{ translate('You have received a new enquiry through the contact form. The details are below.') }}
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
           style="background-color:#f7f7f9; border:1px solid #ececf0; border-radius:8px; padding:8px 16px; margin-bottom:20px;">
        <tr>
            <td style="{{ $label }}">{{ translate('Name') }}</td>
            <td style="{{ $value }}"><strong>{{ $sender_name }}</strong></td>
        </tr>
        <tr>
            <td style="{{ $label }}">{{ translate('Email') }}</td>
            <td style="{{ $value }}">
                <a href="mailto:{{ $sender_email }}" style="color:{{ $brand }}; text-decoration:none;">{{ $sender_email }}</a>
            </td>
        </tr>
        @if (!empty($sender_phone))
            <tr>
                <td style="{{ $label }}">{{ translate('Phone') }}</td>
                <td style="{{ $value }}">
                    <a href="tel:{{ $sender_phone }}" style="color:{{ $brand }}; text-decoration:none;">{{ $sender_phone }}</a>
                </td>
            </tr>
        @endif
        <tr>
            <td style="{{ $label }}">{{ translate('Subject') }}</td>
            <td style="{{ $value }}">{{ $enquiry_subject }}</td>
        </tr>
    </table>

    <div style="font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#8d8d99; margin-bottom:8px;">
        {{ translate('Message') }}
    </div>
    <div style="border-left:3px solid {{ $brand }}; background-color:#fbfbfc; padding:14px 16px; border-radius:0 6px 6px 0; font-size:15px; color:#3a3a44;">
        {!! nl2br(e($enquiry_message)) !!}
    </div>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:28px 0 8px 0;">
        <tr>
            <td align="center" style="background-color:{{ $brand }}; border-radius:6px;">
                <a href="{{ route('contact_enquiries.index') }}"
                   style="display:inline-block; padding:12px 28px; font-family:Arial,Helvetica,sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;">
                    {{ translate('View in Admin Panel') }}
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:16px 0 0 0; font-size:12px; color:#9a9aa5;">
        {{ translate('You can reply to this enquiry directly from the admin panel, or just hit Reply on this email.') }}
    </p>
@endsection

@section('footer_note'){{ translate('Sent automatically from your website contact form.') }}@endsection
