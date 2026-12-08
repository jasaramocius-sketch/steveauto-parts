@extends('backend.layouts.app')

@section('content')

<div class="row">
    <div class="col-lg-8 mx-auto">
@include('backend.inc.page_header', [
    'title'  => translate('Enquiry Details'),
    'crumbs' => [ translate('Content & Marketing') => null ],
])

        <div class="card">
            <div class="card-header">
                <div class="row align-items-center gutters-5 w-100 justify-content-end">
                    <div class="col-auto">
                        <a href="{{ route('contact_enquiries.index') }}" class="btn btn-sm btn-circle btn-light">
                            <i class="las la-arrow-left"></i> {{ translate('Back to list') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-4">
                    <tr>
                        <td class="w-30 fw-600">{{ translate('Name') }}</td>
                        <td>{{ $enquiry->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('Email') }}</td>
                        <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('Phone') }}</td>
                        <td>
                            @if ($enquiry->phone)
                                <a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('Subject') }}</td>
                        <td>{{ $enquiry->subject }}</td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('Received') }}</td>
                        <td>{{ date('d-m-Y h:i A', strtotime($enquiry->created_at)) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('IP Address') }}</td>
                        <td>{{ $enquiry->ip_address ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-600">{{ translate('Email Notification') }}</td>
                        <td>
                            @if ($enquiry->mail_sent)
                                <span class="badge badge-inline badge-success">{{ translate('Delivered') }}</span>
                            @else
                                <span class="badge badge-inline badge-warning">{{ translate('Failed or not configured') }}</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <h6 class="fw-600 mb-2">{{ translate('Message') }}</h6>
                <div class="p-3 bg-light rounded" style="white-space: pre-wrap;">{{ $enquiry->message }}</div>

                @if ($enquiry->replied_at)
                    <h6 class="fw-600 mb-2 mt-4">
                        {{ translate('Your Reply') }}
                        <span class="fs-12 fw-400 text-muted ml-1">
                            {{ translate('sent') }} {{ date('d-m-Y h:i A', strtotime($enquiry->replied_at)) }}@if ($enquiry->repliedBy) {{ translate('by') }} {{ $enquiry->repliedBy->name }}@endif
                        </span>
                    </h6>
                    <div class="p-3 bg-soft-success rounded mb-2" style="white-space: pre-wrap;">{{ $enquiry->reply_message }}</div>
                @endif

                @can('reply_contact_enquiry')
                    <form action="{{ route('contact_enquiries.reply', $enquiry->id) }}" method="POST" class="mt-4">
                        @csrf
                        <h6 class="fw-600 mb-2">
                            {{ $enquiry->replied_at ? translate('Send Another Reply') : translate('Reply') }}
                        </h6>
                        <p class="fs-12 text-muted mb-2">
                            {{ translate('This is emailed directly to') }} <strong>{{ $enquiry->email }}</strong>{{ translate(', no mail app needed.') }}
                        </p>
                        <div class="form-group">
                            <textarea name="reply_message" rows="6" class="form-control" placeholder="{{ translate('Type your reply here...') }}" required>{{ old('reply_message') }}</textarea>
                            @error('reply_message')<span class="text-danger fs-12">{{ $message }}</span>@enderror
                        </div>
                        <div class="text-right">
                            @can('delete_contact_enquiry')
                                <a href="#" class="btn btn-danger btn-sm confirm-delete" data-href="{{ route('contact_enquiries.destroy', $enquiry->id) }}">
                                    <i class="las la-trash"></i> {{ translate('Delete') }}
                                </a>
                            @endcan
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="las la-paper-plane"></i> {{ translate('Send Reply') }}
                            </button>
                        </div>
                    </form>
                @else
                    <div class="mt-4 text-right">
                        @can('delete_contact_enquiry')
                            <a href="#" class="btn btn-danger btn-sm confirm-delete" data-href="{{ route('contact_enquiries.destroy', $enquiry->id) }}">
                                <i class="las la-trash"></i> {{ translate('Delete') }}
                            </a>
                        @endcan
                    </div>
                @endcan
            </div>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
