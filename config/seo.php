<?php

return [
    // Preview and local environments are deliberately excluded from indexing.
    'indexable' => env('SEO_INDEXABLE', env('APP_ENV') === 'production'),
    // Set the final HTTPS domain on deployment; otherwise use the configured APP_URL.
    'canonical_url' => env('SEO_CANONICAL_URL', env('APP_URL')),
];
