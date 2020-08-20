<?php

namespace GlobalHelpers;

use App\Models\ProductDetailsSalesOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ResponseJson
{

    protected $validator;

    protected $request;

    public function __construct($request,$rules=[],$messages=[]) {
        if (is_array($request)) {
            $this->request = $request;
        } else {
            $this->request = $request->all();
        }
        $this->validator = Validator::make($this->request, $rules,$messages);
    }

    public function errorAdd($field,$error) {
        $this->validator->errors()->add($field, $error);
    }

    public function fails() {
        return count($this->validator->messages());
    }

    public function error($httpCode = 500) {
        return self::responseArray([
            'error' => [
                'code' => 'vjson',
                'message' => $this->validator->errors()
            ]
        ],$httpCode);

    }

    public static function responseException(\Exception $exception,$returnMessage = false, $toLog = false,$dbRollback = false) {
        if($toLog) {
            LogHelper::exception($exception);
        }

        if($dbRollback) {
            DB::rollback();
        }

        return self::responseArray([
            'error' => [
                'code' => 'system',
                'message' => $returnMessage ? $exception->getMessage() : 'Системная ошибка'
            ]
        ],500);
    }

    public static function responseMiddlewareAuth() {
        return self::responseArray([
            'error' => [
                'code' => 'auth',
                'message' => 'Access only for authorization'
            ]
        ],401);
    }

    public static function responseMiddlewareGuest() {
        return self::responseArray([
            'error' => [
                'code' => 'guest',
                'message' => 'Access only for guest'
            ]
        ],402);
    }


    public static function responseArray($array,$httpCode = 200) {
        return response()->json($array,$httpCode);
    }

    public static function responseError($messages,$code=0,$httpCode = 400)
    {
        return self::responseArray([
            'error' => [
                'code' => $code,
                'message' => $messages
            ]
        ],$httpCode);
    }

    public static function responseSuccess($data = [], $message = '',$httpCode = 200)
    {
        $response = [
            'result' => 'success'
        ];

        if(is_array($data) || !empty($data)) {
            $response['data'] = $data;
        }
        if(!empty($message)) {
            $response['message'] = $message;
        }


        return self::responseArray($response,$httpCode);
    }


}
