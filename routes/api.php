<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->prefix('v1')->group(function () {
    Route::get('/me', function () {
        $developer = request()->get('developer');
        return response()->json([
            'developer' => $developer->name,
            'permissions' => $developer->permissions,
        ]);
    });
});
