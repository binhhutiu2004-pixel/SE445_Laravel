<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogViewerController extends Controller
{
    public function index(Request $request)
    {
        $path = storage_path('logs/rabbitmq.log');

        if (!file_exists($path)) {
            $log = "Log file not found: {$path}";
        } else {
            $lines = @file($path, FILE_IGNORE_NEW_LINES);
            if ($lines === false) {
                $log = "Cannot read log file: {$path}";
            } else {
                $tail = array_slice($lines, -1000);
                $log = implode("\n", $tail);
            }
        }

        $modified = file_exists($path) ? date('Y-m-d H:i:s', filemtime($path)) : null;

        return view('welcome', [
            'log' => $log,
            'modified' => $modified,
        ]);
    }
}
