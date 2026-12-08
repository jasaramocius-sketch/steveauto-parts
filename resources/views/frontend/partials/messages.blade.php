{{--
    Chat bubbles for a product conversation. Rendered inside
    #messages on the customer and admin chat pages, and re-fetched every few
    seconds by conversations.refresh.
    The viewer's side is on the right; on the shop side, any non-customer
    author (admin or staff) counts as "us". Own messages carry a tick:
    single grey = sent, double (brand colour) = seen by the other side.
--}}
@php
    $side = $conversation->sideOf(Auth::user()->id);
@endphp
@forelse ($conversation->messages()->with('user.shop')->orderBy('id')->get() as $message)
    @php
        $mine = $side === 'sender'
            ? $message->user_id == $conversation->sender_id
            : $message->user_id != $conversation->sender_id;
        $author = $message->user
            ? ($message->user->shop->name ?? $message->user->name)
            : translate('Deleted user');
        $seen = $mine && $conversation->seenByOtherSide($side, $message->created_at);
        // Escape first, then turn plain URLs into links.
        $text = preg_replace(
            '~(https?://[^\s<]+)~',
            '<a href="$1" target="_blank" rel="noopener nofollow">$1</a>',
            e($message->message)
        );
    @endphp

    <div class="chat-row {{ $mine ? 'chat-mine' : 'chat-theirs' }}">
        <div class="chat-bubble">
            @unless ($mine)
                <div class="chat-author">{{ $author }}</div>
            @endunless
            <div class="chat-text">{!! nl2br($text) !!}</div>
            <div class="chat-meta">
                {{ $message->created_at->format('d M, Y h:i A') }}
                @if ($mine)
                    @if ($seen)
                        <span class="chat-tick chat-tick-seen" title="{{ translate('Seen') }}">&#10003;&#10003;</span>
                    @else
                        <span class="chat-tick" title="{{ translate('Sent - not seen yet') }}">&#10003;</span>
                    @endif
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="text-center text-secondary py-5">{{ translate('No messages yet') }}</div>
@endforelse
