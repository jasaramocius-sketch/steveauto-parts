@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Contact Form Enquiries'),
    'crumbs' => [ translate('Content & Marketing') => null ],
])

<div class="card">
    <form class="" id="sort_enquiries" action="" method="GET">
        {{-- Filter bar --}}
        <div class="card-header">
            <div class="row gutters-5 w-100 align-items-end">
                <div class="col-lg-4 col-md-5 col-12 mb-2">
                    <label class="fs-12 text-muted mb-1">{{ translate('Search') }}</label>
                    <input type="text" class="form-control form-control-sm" id="search" name="search" @isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Name, email, phone, subject or message') }}">
                </div>
                <div class="col-lg-auto col-md-3 col-6 mb-2 ml-lg-auto d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm btn-block">{{ translate('Filter') }}</button>
                </div>
            </div>
        </div>
    </form>

    <div class="card-body">
        <table class="table mb-0 aiz-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ translate('Name') }}</th>
                    <th data-breakpoints="lg">{{ translate('Email') }}</th>
                    <th data-breakpoints="lg">{{ translate('Phone') }}</th>
                    <th>{{ translate('Subject') }}</th>
                    <th data-breakpoints="lg">{{ translate('Received') }}</th>
                    <th data-breakpoints="lg">{{ translate('Status') }}</th>
                    <th class="text-right">{{ translate('Options') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enquiries as $key => $enquiry)
                    <tr @if (!$enquiry->viewed) class="fw-600" @endif>
                        <td>{{ ($key + 1) + ($enquiries->currentPage() - 1) * $enquiries->perPage() }}</td>
                        <td>{{ $enquiry->name }}</td>
                        <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                        <td>{{ $enquiry->phone ?: '-' }}</td>
                        <td><div class="text-truncate mw-100">{{ $enquiry->subject }}</div></td>
                        <td>{{ date('d-m-Y h:i A', strtotime($enquiry->created_at)) }}</td>
                        <td>
                            @if ($enquiry->replied_at)
                                <span class="badge badge-inline badge-success">{{ translate('Replied') }}</span>
                            @elseif ($enquiry->viewed)
                                <span class="badge badge-inline badge-secondary">{{ translate('Read') }}</span>
                            @else
                                <span class="badge badge-inline badge-info">{{ translate('New') }}</span>
                            @endif
                            @if (!$enquiry->mail_sent)
                                <span class="badge badge-inline badge-warning" title="{{ translate('The notification email could not be delivered') }}">{{ translate('Not emailed') }}</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @can('view_contact_enquiries')
                                <a href="{{ route('contact_enquiries.show', $enquiry->id) }}" class="btn btn-soft-info btn-icon btn-circle btn-sm" title="{{ translate('View') }}">
                                    <i class="las la-eye"></i>
                                </a>
                            @endcan
                            @can('delete_contact_enquiry')
                                <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('contact_enquiries.destroy', $enquiry->id) }}" title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">{{ translate('No enquiries yet') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $enquiries->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
