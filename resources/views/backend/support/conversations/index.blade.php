@extends('backend.layouts.app')

@section('content')

@include('backend.inc.page_header', [
    'title'  => translate('Conversations'),
    'crumbs' => [ translate('Support') => null ],
])

<div class="card">
    <div class="card-body">
        <table class="table aiz-table mb-0" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th data-breakpoints="lg">#</th>
                    <th data-breakpoints="lg">{{ translate('Date') }}</th>
                    <th data-breakpoints="lg">{{translate('Title')}}</th>
                    <th>{{translate('Sender')}}</th>
                    <th>{{translate('Receiver')}}</th>
                    <th width="10%" class="text-right">{{translate('Options')}}</th>
                </tr>
            </thead>
            <tbody>
                    @forelse($conversations as $key => $conversation)
                    @php $unread = $conversation->isUnreadFor('receiver'); @endphp
                    <tr @if($unread) style="background:#fff4ef;" @endif>
                        <td>{{ ($key+1) + ($conversations->currentPage() - 1) * $conversations->perPage() }}</td>
                        <td>{{ $conversation->created_at }}</td>
                        <td>
                            <span class="{{ $unread ? 'fw-700' : '' }}">{{ $conversation->title }}</span>
                            @if ($unread)
                                <span class="badge badge-inline badge-danger ml-1">{{ translate('New message') }}</span>
                            @elseif ($conversation->lastReplyUnseenBy('receiver'))
                                <span class="badge badge-inline badge-secondary ml-1" title="{{ translate('The customer has not opened your last reply yet') }}">&#10003; {{ translate('Reply not seen yet') }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($conversation->sender != null)
                                {{ $conversation->sender->name }}
                            @endif
                        </td>
                        <td>
                            @if ($conversation->receiver != null)
                                {{ $conversation->receiver->name }}
                            @endif
                        </td>
                        <td class="text-right">
                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('conversations.admin_show', encrypt($conversation->id))}}" title="{{ translate('View') }}">
                                <i class="las la-eye"></i>
                            </a>
                            @can('delete_product_conversations')
                                <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('conversations.destroy', encrypt($conversation->id))}}" title="{{ translate('Delete') }}">
                                    <i class="las la-trash"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @empty
                        @include('backend.inc.empty_state', ['colspan' => 6])
                    @endforelse
            </tbody>
        </table>
        <div class="aiz-pagination">
            {{ $conversations->appends(request()->input())->links() }}
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
