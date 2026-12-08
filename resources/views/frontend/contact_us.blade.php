@extends('frontend.layouts.app')

@section('meta_title'){{ translate('Contact Us') }} | {{ get_setting('site_name') }}@stop

@section('meta_description'){{ translate('Get in touch with our team - send us a message, call us or email us and we will get back to you.') }}@stop

@section('content')
    <section class="pt-4 mb-4">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left">
                    <h1 class="fw-700 fs-20 fs-md-24 text-dark">{{ translate('Contact Us') }}</h1>
                </div>
                <div class="col-lg-6">
                    <ul class="breadcrumb bg-transparent p-0 justify-content-center justify-content-lg-end">
                        <li class="breadcrumb-item has-transition opacity-50 hov-opacity-100">
                            <a class="text-reset" href="{{ route('home') }}">{{ translate('Home') }}</a>
                        </li>
                        <li class="text-dark fw-600 breadcrumb-item">
                            "{{ translate('Contact Us') }}"
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="container text-left">
            <div class="row">
                {{-- Contact details --}}
                <div class="col-lg-4 mb-4">
                    <div class="bg-white border rounded-0 h-100">
                        <div class="fs-15 fw-600 p-3 border-bottom">
                            {{ translate('Get In Touch') }}
                        </div>
                        <div class="p-3">
                            <p class="fs-14 text-secondary mb-4">
                                {{ translate('Have a question about a part, an order or a return? Send us a message and our team will get back to you within one business day.') }}
                            </p>

                            @if (!empty(get_setting('contact_address', null, App::getLocale())))
                                <div class="d-flex mb-3">
                                    <i class="las la-map-marker fs-20 text-primary mr-2"></i>
                                    <div>
                                        <div class="fw-600 fs-13 text-dark">{{ translate('Address') }}</div>
                                        <div class="fs-13 text-secondary">{{ get_setting('contact_address', null, App::getLocale()) }}</div>
                                    </div>
                                </div>
                            @endif

                            @if (!empty(get_setting('contact_phone')))
                                <div class="d-flex mb-3">
                                    <i class="las la-phone fs-20 text-primary mr-2"></i>
                                    <div>
                                        <div class="fw-600 fs-13 text-dark">{{ translate('Phone') }}</div>
                                        <a href="tel:{{ get_setting('contact_phone') }}" class="fs-13 text-secondary">{{ get_setting('contact_phone') }}</a>
                                    </div>
                                </div>
                            @endif

                            @if (!empty(get_setting('contact_email')))
                                <div class="d-flex mb-3">
                                    <i class="las la-envelope fs-20 text-primary mr-2"></i>
                                    <div>
                                        <div class="fw-600 fs-13 text-dark">{{ translate('Email') }}</div>
                                        <a href="mailto:{{ get_setting('contact_email') }}" class="fs-13 text-secondary">{{ get_setting('contact_email') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Enquiry form --}}
                <div class="col-lg-8">
                    <form action="{{ route('contact-us.store') }}" method="POST">
                        @csrf
                        <div class="bg-white border rounded-0">
                            <div class="fs-15 fw-600 p-3 border-bottom">
                                {{ translate('Send Us a Message') }}
                            </div>
                            <div class="p-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="fs-13 fw-600">{{ translate('Your Name') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control rounded-0" name="name" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" placeholder="{{ translate('Your Name') }}" required>
                                            @error('name')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="fs-13 fw-600">{{ translate('Email') }} <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control rounded-0" name="email" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" placeholder="{{ translate('Email') }}" required>
                                            @error('email')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="fs-13 fw-600">{{ translate('Phone') }}</label>
                                            <input type="text" class="form-control rounded-0" name="phone" value="{{ old('phone') }}" placeholder="{{ translate('Phone') }}">
                                            @error('phone')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="fs-13 fw-600">{{ translate('Subject') }} <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control rounded-0" name="subject" value="{{ old('subject') }}" placeholder="{{ translate('Subject') }}" required>
                                            @error('subject')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="fs-13 fw-600">{{ translate('Message') }} <span class="text-danger">*</span></label>
                                            <textarea class="form-control rounded-0" name="message" rows="6" placeholder="{{ translate('How can we help you?') }}" required>{{ old('message') }}</textarea>
                                            @error('message')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Honeypot: hidden from users, filled in by bots --}}
                                <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary rounded-0 w-150px">{{ translate('Send Message') }}</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
