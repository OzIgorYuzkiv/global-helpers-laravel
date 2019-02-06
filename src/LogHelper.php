<?php

namespace GlobalHelpers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Monolog\Formatter\LineFormatter;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

class LogHelper
{

    public static function exception(\Exception $exception) {
        self::exceptionCustomMessage("Exception",$exception);
        if(config('global-helpers.general.logger_driver') == 'db') {
            self::writeToDb(self::exceptionToArray($exception));
        }
    }

    public static function error($message,$exception = false) {
        $companyId = cache('current_company_id');
        $pathFile = !is_null($companyId) ? 'logs/company_' . $companyId . '/laravel.log' : 'logs/laravel.log';
        $formatter = new LineFormatter();
        $formatter->allowInlineLineBreaks();
        $stream = new StreamHandler(storage_path($pathFile), Logger::ERROR);
        $stream->setFormatter($formatter);
        $log = new Logger('log');
        $log->pushHandler($stream);
        $log->error($message);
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


    public static function exceptionToArray($exception) {
        $companyId = cache('current_company_id');
        $code = (is_null($companyId) ? '' : 'company_' . $companyId . '_') . $exception->getCode();
        return [
<<<<<<< HEAD
            "type" => get_class($exception),
            "code" => $code,
            "message" => $exception->getMessage(),
            "file" => $exception->getFile(),
            "line" => $exception->getLine(),
            "trace" => $exception->getTrace()
=======
            "type" => get_class($exception) . PHP_EOL,
            "code" => $code . PHP_EOL,
            "message" => $exception->getMessage() . PHP_EOL,
            "file" => $exception->getFile() . PHP_EOL,
            "line" => $exception->getLine() . PHP_EOL,
            "trace" => $exception->getTraceAsString()
>>>>>>> 3e46f9e0127f3165b61b59c0806860080a17969b
        ];
    }

    public static function exceptionToText(\Exception $exception) {
        $companyId = cache('current_company_id');
        $code = (is_null($companyId) ? '' : 'company_' . $companyId . '_') . $exception->getCode();
        return
            "type: " .  get_class($exception) . PHP_EOL .
            "| code: " . $code . PHP_EOL .
            "| message: " . $exception->getMessage()  . PHP_EOL .
            "| file: " .  $exception->getFile()  . PHP_EOL .
            "| line: " .  $exception->getLine()  . PHP_EOL .
            "| trace" . $exception->getTraceAsString();
    }

    public static function exceptionCustomMessage($message,\Exception $exception) {
        self::error("$message:" . self::exceptionToText($exception) ,true);
    }

    public static function dump(\Exception $exception) {
        dump(self::exceptionToArray($exception));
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