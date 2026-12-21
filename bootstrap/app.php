<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Controllers\File;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'login',
            'asset-add',
            'asset-delete',
            'asset-update',
            'asset-by-id',
            'create-liability',
            'create-acconts-payable',
            'accounts-payable-by-id',
            'delete-liability',
            'update-liability',
            'get-liability-by-id',
            'create-earning',
            'get-earning-by',
            'delete-earning',
            'edit-earning',
            'get-earning-by-id',
            'expense-create',
            'delete-expense',
            'get-expense-by-id',
            'update-expense',
            'create-business-profile'
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
