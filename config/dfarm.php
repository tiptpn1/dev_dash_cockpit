<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DFarm Iframe Embed Configuration
    |--------------------------------------------------------------------------
    | Shared secret untuk memverifikasi signed link (HMAC-SHA256) dari DFarm.
    | Wajib diisi di .env (DFARM_EMBED_SECRET) pada kedua aplikasi.
    */
    'secret' => env('DFARM_EMBED_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Token Time-To-Live (detik)
    |--------------------------------------------------------------------------
    | Batas maksimal umur token yang diterima dari DFarm (default 300 detik).
    */
    'ttl' => (int) env('DFARM_EMBED_TTL', 300),

    /*
    |--------------------------------------------------------------------------
    | CSP Frame Ancestors
    |--------------------------------------------------------------------------
    | Domain yang diizinkan meng-embed halaman /arealproduksi_repl via iframe.
    */
    'frame_ancestors' => env('DFARM_FRAME_ANCESTORS', "'self'"),
];

