@extends('emails.layouts.master')

@section('header_title'){{ get_setting('site_name') }}@endsection
@section('header_subtitle'){{ translate('A reply to your enquiry') }}@endsection
@section('preheader'){{ translate('Re') }}: {{ $enquiry_subject }}@endsection

@section('content')
    @php $brand = get_setting('base_color', '#e62e04'); @endphp

    <p style="margin:0 0 16px 0;">
        {{ translate('Hi') }} <strong>{{ $sender_name }}</strong>,
    </p>

    <p style="margin:0 0 20px 0;">
        {{ translate('Thank you for getting in touch with us. Here is our reply to your enquiry.') }}
    </p>

    <div style="border-left:3px solid {{ $brand }}; background-color:#fbfbfc; padding:16px 18px; border-radius:0 6px 6px 0; font-size:15px; color:#3a3a44;">
        {!! nl2br(e($reply_message)) !!}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
           style="background-color:#f7f7f9; border:1px solid #ececf0; border-radius:8px; margin:24px 0 8px 0;">
        <tr>
            <td style="padding:14px 18px; font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#9a9aa5; line-height:1.6;">
                <strong style="color:#8d8d99;">{{ translate('Your original message') }}</strong>
                &mdash; {{ $enquiry_subject }}
                <div style="padding-top:8px; color:#8d8d99;">
                    {!! nl2br(e($enquiry_message)) !!}
                </div>
            </td>
        </tr>
    </table>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:24px 0 8px 0;">
        <tr>
            <td align="center" style="background-color:{{ $brand }}; border-radius:6px;">
                <a href="{{ route('home') }}"
                   style="display:inline-block; padding:12px 28px; font-family:Arial,Helvetica,sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;">
                    {{ translate('Visit Our Store') }}
                </a>
            </td>
        </tr>
    </table>

    <p style="margin:20px 0 0 0;">
        {{ translate('Regards') }},<br>
        <strong>{{ get_setting('site_name') }}</strong>
    </p>
@endsection

@section('footer_note'){{ translate('You can reply to this email if you need anything else.') }}@endsection
