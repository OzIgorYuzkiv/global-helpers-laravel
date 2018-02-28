<?php

namespace GlobalHelpers;

use Illuminate\Support\Facades\Log;

class LogHelper
{

    public static function exception($exception) {
        Log::error("Exception information:\n code: {$exception->getCode()}\n message: {$exception->getMessage()} \n file: {$exception->getFile()}\n line:{$exception->getLine()}");
    }

    public static function error($message) {
        Log::error($message);
    }
}