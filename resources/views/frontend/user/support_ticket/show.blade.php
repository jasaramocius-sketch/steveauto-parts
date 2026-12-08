@extends('frontend.layouts.user_panel')

@section('panel_content')
    <style>
        .ticket-wrap .ticket-head { border-bottom: 1px solid #eee; }
        .ticket-wrap .ticket-head { display: block; }
        .ticket-head-row { display: flex; width: 100%; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem; }
        .ticket-head-row > div:first-child { margin-right: auto; }
        .ticket-head-row .status-badge { margin-left: auto; }
        .ticket-wrap .status-badge { border-radius: 25px; min-width: 90px; text-align: center; }
        .ticket-thread { display: flex; flex-direction: column; gap: 1.25rem; }
        .msg-row { display: flex; align-items: flex-start; gap: .75rem; max-width: 82%; }
        .msg-row.support { align-self: flex-start; }
        .msg-row.owner { align-self: flex-end; flex-direction: row-reverse; text-align: right; }
        .msg-avatar { width: 40px; height: 40px; border-radius: 50%; overflow: hidden; flex: 0 0 40px; background:#f1f1f1; }
        .msg-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .msg-bubble { padding: .85rem 1.1rem; border-radius: 14px; position: relative; }
        .msg-row.support .msg-bubble { background: #f4f5f7; border-top-left-radius: 4px; }
        .msg-row.owner .msg-bubble { background: #fdecea; border-top-right-radius: 4px; }
        .msg-meta { display: flex; align-items: baseline; gap: .5rem; margin-bottom: .35rem; }
        .msg-row.owner .msg-meta { flex-direction: row-reverse; }
        .msg-name { font-weight: 700; font-size: 14px; color: #222; }
        .msg-time { font-size: 11px; color: #9aa0a6; }
        .msg-body { font-size: 14px; color: #333; word-break: break-word; }
        .msg-body p:last-child { margin-bottom: 0; }
        .msg-file { display:inline-block; margin-top:.5rem; }
        .reply-box { background:#fff; border:1px solid #eee; border-radius: 8px; padding: 1.25rem; margin-top: 1.5rem; }
    </style>

    <!-- Titlebar -->
    <div class="aiz-titlebar mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="fs-20 fw-700 text-dark">{{ translate('Support Ticket') }}</h1>
            </div>
            <div class="col-md-6 text-md-right mt-3 mt-md-0">
                <a href="{{ route('support_ticket.index') }}" class="btn btn-soft-primary">
                    <i class="las la-angle-left"></i> {{ translate('Back to Support Tickets') }}
                </a>
            </div>
        </div>
    </div>

    <div class="card rounded-0 shadow-none border ticket-wrap">
        <!-- Ticket info -->
        <div class="card-header ticket-head">
            <div class="ticket-head-row">
                <div>
                    <h5 class="mb-1 fs-18 fs-md-20 fw-700 text-dark">{{ $ticket->subject }} <span class="text-secondary fw-400">#{{ $ticket->code }}</span></h5>
                    <div class="fs-13 text-secondary">
                        <span class="fw-600 text-dark">{{ $ticket->user->name }}</span>
                        <span class="mx-1">•</span>
                        <span>{{ date('d M Y, h:i A', strtotime($ticket->created_at)) }}</span>
                    </div>
                </div>
                @php
                    $statusClass = $ticket->status == 'solved' ? 'badge-success'
                        : ($ticket->status == 'pending' ? 'badge-warning' : 'badge-gray');
                @endphp
                <span class="badge {{ $statusClass }} status-badge p-2 fs-12">{{ translate(ucfirst($ticket->status)) }}</span>
            </div>
        </div>

        <div class="card-body">
            {{-- Build one chronological message list: original ticket first, then replies oldest→newest --}}
            @php
                $thread = [];
                $thread[] = [
                    'user'    => $ticket->user,
                    'body'    => $ticket->details,
                    'files'   => $ticket->files,
                    'created' => $ticket->created_at,
                    'is_owner'=> true,
                ];
                foreach ($ticket->ticketreplies as $r) {
                    $thread[] = [
                        'user'    => $r->user,
                        'body'    => $r->reply,
                        'files'   => $r->files,
                        'created' => $r->created_at,
                        'is_owner'=> ($r->user_id == $ticket->user_id),
                    ];
                }
                // Order the whole thread by time (oldest first) — WhatsApp-style chat flow.
                usort($thread, function ($a, $b) {
                    return strtotime($a['created']) <=> strtotime($b['created']);
                });
            @endphp

            <div class="ticket-thread">
                @foreach($thread as $msg)
                    @php
                        $mUser  = $msg['user'];
                        $avatar = ($mUser && $mUser->avatar_original != null)
                            ? uploaded_asset($mUser->avatar_original)
                            : static_asset('assets/img/avatar-place.png');
                    @endphp
                    <div class="msg-row {{ $msg['is_owner'] ? 'owner' : 'support' }}">
                        <span class="msg-avatar">
                            <img src="{{ $avatar }}" onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                        </span>
                        <div class="msg-bubble">
                            <div class="msg-meta">
                                <span class="msg-name">{{ $mUser ? $mUser->name : translate('Unknown') }}</span>
                                <span class="msg-time">{{ date('d M Y, h:i A', strtotime($msg['created'])) }}</span>
                            </div>
                            <div class="msg-body">
                                {!! $msg['body'] !!}
                            </div>
                            @if(!empty($msg['files']))
                                @foreach ((explode(",", $msg['files'])) as $file)
                                    @php $file_detail = \App\Models\Upload::where('id', $file)->first(); @endphp
                                    @if($file_detail != null)
                                        <a href="{{ uploaded_asset($file) }}" download="" class="badge badge-lg badge-inline badge-light msg-file">
                                            <i class="las la-download text-muted"></i> {{ $file_detail->file_original_name.'.'.$file_detail->extension }}
                                        </a>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Reply form -->
            <div class="reply-box">
                <h6 class="fw-700 text-dark mb-3">{{ translate('Reply to this ticket') }}</h6>
                <form action="{{route('support_ticket.seller_store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{$ticket->id}}" required>
                    <input type="hidden" name="user_id" value="{{$ticket->user_id}}">
                    <div class="form-group">
                        <textarea class="aiz-text-editor rounded-0" name="reply" data-buttons='[["font", ["bold", "underline", "italic"]],["para", ["ul", "ol"]],["view", ["undo","redo"]]]' required></textarea>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-12">
                            <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium rounded-0">{{ translate('Browse')}}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="attachments" class="selected-files">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0 text-right">
                        <button type="submit" class="btn btn-sm btn-primary rounded-0 w-150px" onclick="submit_reply('pending')">{{ translate('Send Reply') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
