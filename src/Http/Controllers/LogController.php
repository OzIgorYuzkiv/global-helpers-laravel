<?php
/**
 * Created by PhpStorm.
 * User: dinisimys
 * Date: 24.12.18
 * Time: 19:09
 */

namespace GlobalHelpers\Http\Controllers;


use App\Http\Controllers\Controller;
use GlobalHelpers\LogHelper;
use GlobalHelpers\Models\Log;
use GlobalHelpers\ResponseJson;
use Illuminate\Http\Request;

class LogController extends Controller
{

    public function show(Request $request)
    {
        try {
            $limit = $request->get('per_page',50);
            $offset =  ($request->get('page',1) - 1) * $limit;
            $records = Log::limit($limit)
                ->offset($offset)
                ->latest()
                ->get();
            return ResponseJson::responseArray([
                'records' => $records,
                'count' => Log::count()
            ]);
        } catch (\Exception $exception) {
            LogHelper::exception($exception);
            return ResponseJson::responseException($exception,true);
        }
        
    }

    public function filters(Request $request)
    {
        LogHelper::info($request->input('company'));
        try {
            $limit = $request->get('per_page',50);
            $offset =  ($request->get('page',1) - 1) * $limit;
            $query = Log::limit($limit)
                ->offset($offset)
                ->latest();
            if($request->has('from.date')) {
                $dateFrom = $request->input('from.date') . ' ' . $request->input('from.time');
                $query->where('created_at','>=',$dateFrom);
            }
            if($request->has('to.date')) {
                $dateTo = $request->input('to.date') . ' ' . $request->input('to.time');
                $query->where('created_at','<=',$dateTo);
            }
            if($request->has('company')) {
                $query->where('code','like','company_' . $request->input('company') . '_%');
            }
            return ResponseJson::responseArray([
                'records' => $query->get(),
                'count' => Log::count()
            ]);
        } catch (\Exception $exception) {
            LogHelper::exception($exception);
            return ResponseJson::responseException($exception,true);
        }

    }
}