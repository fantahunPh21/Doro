<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/health-check', function () {
    $dbOk = false;
    $dbError = null;
    $hasUsersTable = false;

    try {
        DB::connection()->getPdo();
        $dbOk = true;
        $hasUsersTable = Schema::hasTable('users');
    } catch (\Throwable $e) {
        $dbError = $e->getMessage();
    }

    return response()->json([
        'app_key_set' => filled(config('app.key')),
        'db_connection' => config('database.default'),
        'db_ok' => $dbOk,
        'has_users_table' => $hasUsersTable,
        'db_error' => $dbError,
    ]);
});
