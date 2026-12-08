@php
    // Brand colours pulled from the site settings so the mails follow the storefront
    $brand      = get_setting('base_color', '#e62e04');
    $brand_dark = get_setting('base_hov_color', '#c22503');
    $site_name  = get_setting('site_name', env('APP_NAME'));
@endphp
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('header_title', $site_name)</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f3f5; -webkit-font-smoothing:antialiased;">

    {{-- Preheader: the grey preview line in the inbox list --}}
    <div style="display:none; font-size:1px; color:#f2f3f5; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden;">
        @yield('preheader', $site_name)
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f2f3f5;">
        <tr>
            <td align="center" style="padding:24px 12px;">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.08);">

                    {{-- Brand header band --}}
                    <tr>
                        <td align="center" style="background-color:{{ $brand }}; padding:28px 24px;">
                            <div style="font-family:Arial,Helvetica,sans-serif; font-size:22px; font-weight:bold; color:#ffffff; line-height:1.3;">
                                @yield('header_title', $site_name)
                            </div>
                            <div style="font-family:Arial,Helvetica,sans-serif; font-size:13px; color:#ffe4dd; padding-top:6px; line-height:1.4;">
                                @yield('header_subtitle')
                            </div>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px 32px 24px 32px; font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:1.6; color:#3a3a44;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="background-color:#fafafb; border-top:1px solid #ececf0; padding:20px 24px; font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#9a9aa5; line-height:1.6;">
                            &copy; {{ date('Y') }} {{ $site_name }}. {{ translate('All rights reserved.') }}
                            <br>
                            @section('footer_note')
                                {{ translate('This is an automated email. Please do not reply.') }}
                            @show
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
