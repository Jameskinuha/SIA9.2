<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', function () {
    return view('jobs', [
        'supabaseUrl' => env('SUPABASE_URL', 'https://YOUR_PROJECT_ID.supabase.co'),
        'supabaseKey' => env('SUPABASE_KEY', 'YOUR_ANON_PUBLIC_KEY'),
    ]);
});

Route::get('/jobs/{id}', function ($id) {
    return view('job-detail', [
        'supabaseUrl' => env('SUPABASE_URL', 'https://YOUR_PROJECT_ID.supabase.co'),
        'supabaseKey' => env('SUPABASE_KEY', 'YOUR_ANON_PUBLIC_KEY'),
        'jobId' => $id,
    ]);
});
