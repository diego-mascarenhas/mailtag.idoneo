<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sync via queue (UI actions)
    |--------------------------------------------------------------------------
    |
    | When true, "Sync now" and "Sync all mailboxes" dispatch jobs to the queue
    | instead of running synchronously. Use in production so the request
    | returns quickly and a queue worker processes the sync.
    |
    | When false, sync runs in the same request (useful for local testing
    | without a queue worker). Defaults to true in production.
    |
    */
    'sync_via_queue' => env('MAILBOX_SYNC_VIA_QUEUE', env('APP_ENV', 'production') === 'production'),

    /*
    |--------------------------------------------------------------------------
    | Classify immediately when sync is synchronous (e.g. local)
    |--------------------------------------------------------------------------
    |
    | When sync runs in the same request (sync_via_queue = false), run
    | classification in-process for unclassified emails instead of queuing.
    | classify_immediate_limit caps how many per mailbox to avoid timeout.
    |
    */
    'classify_immediate_limit' => (int) env('MAILBOX_CLASSIFY_IMMEDIATE_LIMIT', 20),

];
