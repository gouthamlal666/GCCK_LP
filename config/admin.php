<?php

return [
    // First admin account, created by `php artisan db:seed`. Set these in .env.
    'name' => env('ADMIN_NAME', 'RAG Admin'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
