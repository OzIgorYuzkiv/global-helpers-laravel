<?php

namespace GlobalHelpers;

use Illuminate\Support\Facades\Log;

class LogHelper
{

    public static function exception($exception) {
        self::exceptionCustomMessage("Exception",$exception);
    }

    public static function error($message) {
        Log::error($message);
    }

    public static function info($message) {
        Log::info($message);
    }

    public static function exceptionToText(\Exception $exception) {
        return
            "type: " .  get_class($exception) .
            "| code: " . $exception->getCode() .
            "| message: " . $exception->getMessage() .
            "| file: " .  $exception->getFile() .
            "| line: " .  $exception->getLine();
    }

    public static function exceptionCustomMessage($message,\Exception $exception) {
        self::error("$message:" .  self::exceptionToText($exception));
    }

    public static function dump(\Exception $exception) {
        dump(self::exceptionToText($exception));
    }

    public static function variable($variable)
    {
        Log::info('Logged variable: ' . print_r($variable, true));
    }
}