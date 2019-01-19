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
        try {
            $limit = $request->get('per_page',15);
            $offset =  ($request->get('page',1) - 1) * $limit;
            $query = Log::limit($limit)
                ->offset($offset)
                ->latest();
            if(!is_null($request->input('from.date'))) {
                $dateFrom = $request->input('from.date') . ' ' . $request->input('from.time','00:00');
                $query->where('created_at','>=',$dateFrom);
            }
            if(!is_null($request->has('to.date'))) {
                LogHelper::info('=' . (is_null($request->input('to.date')) ? 'null' : 'not null') . '=');
                $dateTo = $request->input('to.date') . ' ' . $request->input('to.time','00:00');
                LogHelper::info('=' . $dateTo . '=');
                $query->where('created_at','<=',$dateTo);
            }
            if(!is_null($request->has('company'))) {
                $query->where('code','like','company_' . $request->input('company') . '_%');
            }
            LogHelper::info($query->toSql());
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