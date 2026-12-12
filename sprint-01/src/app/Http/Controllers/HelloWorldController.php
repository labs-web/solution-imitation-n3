<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Throwable;

class HelloWorldController extends Controller
{
    public function index(): View
    {
        $mysqlStatus = [
            'connected' => false,
            'version' => null,
            'database' => config('database.connections.mysql.database'),
            'error' => null,
        ];

        try {
            $result = DB::connection('mysql')->selectOne('SELECT VERSION() AS version');
            $mysqlStatus['connected'] = true;
            $mysqlStatus['version'] = $result?->version ?? 'MySQL';
        } catch (Throwable $exception) {
            $mysqlStatus['error'] = $exception->getMessage();
        }

        return view('hello', [
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'mysqlStatus' => $mysqlStatus,
        ]);
    }
}
