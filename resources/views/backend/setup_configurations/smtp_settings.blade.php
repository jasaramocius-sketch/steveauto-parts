@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('SMTP Settings'),
    'crumbs' => [ translate('Settings') => null ],
])
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('SMTP Settings')}}</h5>
            </div>
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('env_key_update.update') }}" method="POST">
                    @csrf
                    <div class="form-group row">
                        <input type="hidden" name="types[]" value="MAIL_DRIVER">
                        <label class="col-md-3 col-form-label">{{translate('Type')}}</label>
                        <div class="col-md-9">
                            <select class="form-control aiz-selectpicker mb-2 mb-md-0" name="MAIL_DRIVER" onchange="checkMailDriver()">
                                <option value="sendmail" @if (env('MAIL_DRIVER') == "sendmail") selected @endif>{{ translate('Sendmail') }}</option>
                                <option value="smtp" @if (env('MAIL_DRIVER') == "smtp") selected @endif>{{ translate('SMTP') }}</option>
                                <option value="mailgun" @if (env('MAIL_DRIVER') == "mailgun") selected @endif>{{ translate('Mailgun') }}</option>
                                <option value="microsoft" @if (env('MAIL_DRIVER') == "microsoft") selected @endif>{{ translate('Microsoft') }}</option>
                            </select>
                        </div>
                    </div>
                    <div id="smtp">
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_HOST">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL HOST')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_HOST" value="{{  env('MAIL_HOST') }}" placeholder="{{ translate('MAIL HOST') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_PORT">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL PORT')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_PORT" value="{{  env('MAIL_PORT') }}" placeholder="{{ translate('MAIL PORT') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_USERNAME">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL USERNAME')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_USERNAME" value="{{  env('MAIL_USERNAME') }}" placeholder="{{ translate('MAIL USERNAME') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_PASSWORD">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL PASSWORD')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_PASSWORD" value="{{  env('MAIL_PASSWORD') }}" placeholder="{{ translate('MAIL PASSWORD') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_ENCRYPTION">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL ENCRYPTION')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_ENCRYPTION" value="{{  env('MAIL_ENCRYPTION') }}" placeholder="{{ translate('MAIL ENCRYPTION') }}">
                            </div>
                        </div>
                    </div>
                    {{-- Shared: From Address & From Name apply to every mail type --}}
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_FROM_ADDRESS">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL FROM ADDRESS')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="email" class="form-control" name="MAIL_FROM_ADDRESS" value="{{  env('MAIL_FROM_ADDRESS') }}" placeholder="{{ translate('MAIL FROM ADDRESS') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_FROM_NAME">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAIL FROM NAME')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_FROM_NAME" value="{{  env('MAIL_FROM_NAME') }}" placeholder="{{ translate('MAIL FROM NAME') }}">
                            </div>
                        </div>
                    <div id="mailgun">
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAILGUN_DOMAIN">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAILGUN DOMAIN')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAILGUN_DOMAIN" value="{{  env('MAILGUN_DOMAIN') }}" placeholder="{{ translate('MAILGUN DOMAIN') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAILGUN_SECRET">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('MAILGUN SECRET')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAILGUN_SECRET" value="{{  env('MAILGUN_SECRET') }}" placeholder="{{ translate('MAILGUN SECRET') }}">
                            </div>
                        </div>
                    </div>
                    <div id="microsoft">
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_TENANT_ID">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('Tenant ID')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_TENANT_ID" value="{{ env('MAIL_TENANT_ID') }}" placeholder="{{ translate('Tenant ID') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_CLIENT_ID">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('Client ID')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_CLIENT_ID" value="{{ env('MAIL_CLIENT_ID') }}" placeholder="{{ translate('Client ID') }}">
                            </div>
                        </div>
                        <div class="form-group row">
                            <input type="hidden" name="types[]" value="MAIL_CLIENT_SECRET">
                            <div class="col-md-3">
                                <label class="col-from-label">{{translate('Client Secret Value')}}</label>
                            </div>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="MAIL_CLIENT_SECRET" value="{{ env('MAIL_CLIENT_SECRET') }}" placeholder="{{ translate('Client Secret Value') }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-primary">{{translate('Save Configuration')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Test SMTP configuration')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('test.smtp') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col">
                            <input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}" placeholder="{{ translate('Enter your email address') }}">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">{{ translate('Send test email') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6">{{translate('Instruction')}}</h5>
            </div>
            <div class="card-body">
                <p class="text-danger">{{ translate('Please be carefull when you are configuring SMTP. For incorrect configuration you will get error at the time of order place, new registration, sending newsletter.') }}</p>
                <h6 class="text-muted">{{ translate('For Non-SSL') }}</h6>
                <ul class="list-group">
                    <li class="list-group-item text-dark">{{ translate('Select sendmail for Mail Driver if you face any issue after configuring smtp as Mail Driver ') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail Host according to your server Mail Client Manual Settings') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail port as 587') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail Encryption as ssl if you face issue with tls') }}</li>
                </ul>
                <br>
                <h6 class="text-muted">{{ translate('For SSL') }}</h6>
                <ul class="list-group mar-no">
                    <li class="list-group-item text-dark">{{ translate('Select sendmail for Mail Driver if you face any issue after configuring smtp as Mail Driver') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail Host according to your server Mail Client Manual Settings') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail port as 465') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Set Mail Encryption as ssl') }}</li>
                </ul>
                <br>
                <h6 class="text-muted">{{ translate('For Microsoft (Azure)') }}</h6>
                <p class="text-dark mb-2">{{ translate('Send mail through a Microsoft 365 mailbox using the Microsoft Graph API. Create an app registration in the Azure portal, then paste the values below.') }}</p>
                <ul class="list-group mar-no">
                    <li class="list-group-item text-dark">
                        {{ translate('Open') }}
                        <a href="https://portal.azure.com/" target="_blank" rel="noopener">portal.azure.com</a>
                        &rarr; <b>{{ translate('App registrations') }}</b> &rarr; <b>{{ translate('New registration') }}</b>.
                    </li>
                    <li class="list-group-item text-dark">{{ translate('From the app Overview page, copy the') }} <b>{{ translate('Directory (tenant) ID') }}</b> &rarr; {{ translate('paste into') }} <b>{{ translate('Tenant ID') }}</b>.</li>
                    <li class="list-group-item text-dark">{{ translate('Copy the') }} <b>{{ translate('Application (client) ID') }}</b> &rarr; {{ translate('paste into') }} <b>{{ translate('Client ID') }}</b>.</li>
                    <li class="list-group-item text-dark">{{ translate('Go to') }} <b>{{ translate('Certificates & secrets') }}</b> &rarr; <b>{{ translate('New client secret') }}</b> &rarr; {{ translate('copy the secret') }} <b>{{ translate('Value') }}</b> {{ translate('(shown only once)') }} &rarr; {{ translate('paste into') }} <b>{{ translate('Client Secret Value') }}</b>.</li>
                    <li class="list-group-item text-dark">{{ translate('Go to') }} <b>{{ translate('API permissions') }}</b> &rarr; <b>{{ translate('Add a permission') }}</b> &rarr; <b>{{ translate('Microsoft Graph') }}</b> &rarr; <b>{{ translate('Application permissions') }}</b> &rarr; {{ translate('add') }} <b>Mail.Send</b> &rarr; {{ translate('then click') }} <b>{{ translate('Grant admin consent') }}</b>.</li>
                    <li class="list-group-item text-dark">{{ translate('Set') }} <b>{{ translate('From Email') }}</b> {{ translate('to a real, licensed mailbox in your tenant (mail is sent as this mailbox).') }}</li>
                    <li class="list-group-item text-dark">{{ translate('Save the configuration, click Clear Cache, then send a test email above.') }}</li>
                    <li class="list-group-item text-warning">{{ translate('Note: the client secret expires on the date you chose in Azure. When it expires, generate a new secret and update the Client Secret Value here.') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

    <script type="text/javascript">
        $(document).ready(function(){
            checkMailDriver();
        });
        function checkMailDriver(){
            var driver = $('select[name=MAIL_DRIVER]').val();
            $('#smtp').toggle(driver == 'smtp' || driver == 'sendmail');
            $('#mailgun').toggle(driver == 'mailgun');
            $('#microsoft').toggle(driver == 'microsoft');
        }
    </script>

@endsection
