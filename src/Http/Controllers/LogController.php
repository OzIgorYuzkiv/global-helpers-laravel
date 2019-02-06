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
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;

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
            $limit = $request->get('per_page',20);
            $offset =  ($request->get('page',1) - 1) * $limit;
            $query = Log::limit($limit)
                ->offset($offset)
                ->latest();
            $fromDate = $request->input('from.date');
            if(!empty($fromDate)) {
                $fromDate .= ' ' . $request->input('from.time','00:00');
                $query->where('created_at','>=',$fromDate);
            }
            $toDate = $request->input('to.date');
            if(!empty($toDate)) {
                $toDate .= ' ' . $request->input('to.time','00:00');
                $query->where('created_at','<=',$toDate);
            }
            $company = $request->input('company');
            if(!empty($company)) {
                $query->where('code','like','company_' . $company . '_%');
            }
            $records = $query->get();
            return ResponseJson::responseArray([
                'records' => $records,
                'count' => count($records)
            ]);
        } catch (\Exception $exception) {
            LogHelper::exception($exception);
            return ResponseJson::responseException($exception,true);
        }

    }

    public function clear(Request $request)
    {
        try {
            $limit = $request->get('per_page',20);
            $idsChunk = $request->input('ids',[]);
            $records = [];
            if(count($idsChunk)) {
                $idsChunk = array_chunk($idsChunk,50);
                DB::beginTransaction();
                foreach ($idsChunk as $ids) {
                    Log::whereIn('id',$ids)->delete();
                }
                DB::commit();
                $records = LogHelper::limit($limit)->get();
            } else {
                Log::truncate();
                return ResponseJson::responseArray([
                    'records' => [],
                    'count' => 0
                ]);
            }

            return ResponseJson::responseArray([
                'records' => $records,
                'count' => Log::count()
            ]);
        } catch (\Exception $exception) {
            LogHelper::exception($exception);
            return ResponseJson::responseException($exception,true);
        }

    }

}