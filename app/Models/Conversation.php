<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $casts = [
        'sender_seen_at'   => 'datetime',
        'receiver_seen_at' => 'datetime',
    ];

    public function messages(){
        return $this->hasMany(Message::class);
    }

    public function sender(){
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(){
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // 'sender' (the customer who started it) or 'receiver' (the shop / admin).
    public function sideOf($userId)
    {
        return $userId == $this->sender_id ? 'sender' : 'receiver';
    }

    // The given side has opened the conversation now: clear its unread flag
    // and record when, so the other side's messages show as seen.
    public function markSeenBy($side)
    {
        $this->{$side . '_viewed'} = 1;
        $this->{$side . '_seen_at'} = now();
        $this->save();
    }

    // A new message was posted by $side: it has seen everything, the other
    // side now has something unread.
    public function messagePostedBy($side)
    {
        $other = $side === 'sender' ? 'receiver' : 'sender';
        $this->{$side . '_viewed'} = 1;
        $this->{$side . '_seen_at'} = now();
        $this->{$other . '_viewed'} = 0;
        $this->save();
    }

    // Whether the side opposite to $side has seen a message created at $at.
    public function seenByOtherSide($side, $at)
    {
        $seenAt = $side === 'sender' ? $this->receiver_seen_at : $this->sender_seen_at;
        return $seenAt !== null && $at !== null && $seenAt->gte($at);
    }

    // Unread for $side: the other side wrote something it hasn't opened yet.
    public function isUnreadFor($side)
    {
        return (int) $this->{$side . '_viewed'} === 0;
    }

    // $side's latest message hasn't been seen by the other side yet.
    public function lastReplyUnseenBy($side)
    {
        $myId = $side === 'sender' ? $this->sender_id : $this->receiver_id;
        $last = $this->messages()->latest('id')->first();
        if ($last === null) {
            return false;
        }
        // On the shop side any non-customer author (admin or staff) counts as "us".
        $mine = $side === 'sender' ? $last->user_id == $myId : $last->user_id != $this->sender_id;
        return $mine && !$this->seenByOtherSide($side, $last->created_at);
    }
}
