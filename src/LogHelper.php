<?php

namespace GlobalHelpers;

use Illuminate\Support\Facades\Log;

class LogHelper
{

    public static function exception(\Exception $exception) {
        self::exceptionCustomMessage("Exception",$exception);
        if(config('global-helpers.general.logger_driver') == 'db') {
            self::writeToDb([
               'type' => 'exception',
               'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'message' => $exception->getMessage(),
                'trace' => json_encode($exception->getTrace())
            ]);
        }
    }

    public static function error($message,$exception = false) {
        Log::error($message);
        if(!$exception)
        {
            if(config('global-helpers.general.logger_driver') == 'db') {
                self::writeToDb([
                    'message' => $message
                ]);
            }
        }

    }

    public static function info($message) {
        Log::info($message);
        if(config('global-helpers.general.logger_driver') == 'db') {
            self::writeToDb([
                'type' => 'info',
                'message' => $message
            ]);
        }
    }

    public static function exceptionToText(\Exception $exception) {
        return
            "type: " .  get_class($exception) . PHP_EOL .
            "| code: " . $exception->getCode() . PHP_EOL .
            "| message: " . $exception->getMessage()  . PHP_EOL .
            "| file: " .  $exception->getFile()  . PHP_EOL .
            "| line: " .  $exception->getLine()  . PHP_EOL .
            "| trace" . $exception->getTraceAsString();
    }

    public static function exceptionCustomMessage($message,\Exception $exception) {
        self::error("$message:" .  self::exceptionToText($exception),true);
    }

    public static function dump(\Exception $exception) {
        dump(self::exceptionToText($exception));
    }

    public static function variable($variable)
    {
        self::info('Logged variable: ' . print_r($variable, true));
    }

    public static function writeToDb($record)
    {
        \GlobalHelpers\Models\Log::create($record);
    }
}