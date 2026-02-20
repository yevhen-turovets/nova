<?php

namespace App\Services;

use App\Models\DiagnosticsLog;

class LoggingService
{
    public static function log($level, $authorService, $shortMessage, $fullMessage = null)
    {
        DiagnosticsLog::create([
            'level' => $level,
            'author_service' => $authorService,
            'short_message' => $shortMessage,
            'full_message' => $fullMessage,
        ]);
    }
}