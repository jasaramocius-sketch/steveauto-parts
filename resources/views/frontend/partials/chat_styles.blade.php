{{-- Styles for the product conversation chat (customer and admin pages). --}}
<style>
    .chat-box {
        max-height: 60vh;
        min-height: 240px;
        overflow-y: auto;
        background: #fff;
        padding: 8px 4px 16px;
        border-bottom: 1px dashed #dee2e6;
    }
    .chat-day { text-align: center; margin: 14px 0 10px; }
    .chat-day span {
        display: inline-block;
        background: #f5f5f5;
        color: #6c757d;
        font-size: 12px;
        padding: 4px 14px;
        border-radius: 14px;
    }
    .chat-row { display: flex; margin: 10px 0; }
    .chat-mine { justify-content: flex-end; }
    .chat-theirs { justify-content: flex-start; }
    .chat-bubble {
        max-width: 70%;
        min-width: 120px;
        padding: 10px 16px 8px;
        border-radius: 10px;
        overflow-wrap: anywhere;
    }
    .chat-theirs .chat-bubble { background: #f8f9fa; border: 1px solid #e9ecef; }
    .chat-mine .chat-bubble { background: #fdf1ec; border: 1px solid #f8d3c4; }
    .chat-author { font-size: 13px; color: var(--primary, #e62e04); margin-bottom: 2px; }
    .chat-text { font-size: 14px; color: #212529; line-height: 1.5; }
    .chat-text a { color: var(--primary, #e62e04); text-decoration: underline; }
    .chat-meta { font-size: 11px; color: #6c757d; margin-top: 4px; white-space: nowrap; }
    .chat-tick { margin-left: 4px; color: #adb5bd; letter-spacing: -3px; }
    .chat-tick-seen { color: var(--primary, #e62e04); }
    @media (max-width: 575.98px) {
        .chat-bubble { max-width: 88%; }
    }
</style>
