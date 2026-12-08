@extends('backend.layouts.app')

@section('content')


@include('backend.inc.page_header', [
    'title'  => translate('Conversation'),
    'crumbs' => [
        translate('Support') => null,
        translate('Product Conversations') => route('conversations.admin_index'),
    ],
])
<div class="col-lg-12">
    <div class="mb-3 text-right">
        <a href="{{ route('conversations.admin_index') }}" class="btn btn-soft-primary">
            <i class="las la-angle-left"></i> {{ translate('Back to Product Conversations') }}
        </a>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">#{{ $conversation->title }} (Between @if($conversation->sender != null) {{ $conversation->sender->name }} @endif and @if($conversation->receiver != null) {{ $conversation->receiver->name }} @endif)
            </h5>
        </div>

        <div class="card-body">
            @include('frontend.partials.chat_styles')
            <div id="messages" class="chat-box mb-3">
                @include('frontend.partials.messages')
            </div>
            @if ($conversation->receiver != null && $conversation->receiver->user_type == 'admin' && auth()->user()->can('reply_to_product_conversations'))
                <form action="{{ route('messages.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
                    <div class="row">
                        <div class="col-md-12">
                            <textarea class="form-control" rows="3" name="message" placeholder="{{ translate('Type your reply') }}" required></textarea>
                        </div>
                    </div>
                    <br>
                    <div class="text-right">
                        <button type="submit" class="btn btn-info">{{translate('Send')}}</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection

@section('script')
    @include('frontend.partials.chat_script')
@endsection
