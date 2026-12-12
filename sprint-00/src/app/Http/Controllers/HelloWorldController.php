<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Throwable;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        $mysqlConnected = false;

        try {
            DB::connection()->getPdo();
            $mysqlConnected = true;
        } catch (Throwable) {
            $mysqlConnected = false;
        }

        return view('hello', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'mysqlConnected' => $mysqlConnected,
            'databaseName' => config('database.connections.mysql.database'),
        ]);
    }
}
