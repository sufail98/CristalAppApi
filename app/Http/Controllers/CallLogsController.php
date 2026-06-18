<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CallLogs;
use Illuminate\Support\Facades\DB;

class CallLogsController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_call_logs(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($calllogId)
    {
      try {
        $result = DB::select(
            'SELECT * FROM public.get_call_logs_by_id(?)',
            [(int) $calllogId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'calllogId not found'
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'error'  => false,
            'data'   => $result[0]
        ], 200);

       } catch (\Throwable $e) {
        return response()->json([
            'status'  => 500,
            'error'   => true,
            'message' => $e->getMessage(),
        ], 500);
       }
    }
    public function store(Request $request)
    {
        //dd($request->all());
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_call_logs(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (CallLogs::max('CallLogId') ?? 0) + 1,

                    $request->caller_name,
                    $request->phone,
                    $request->call_type,
                    $request->purpose,
                    $request->message,
                    $request->forwarded_to,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser ,  // CreatedUser
                    $request->branchId
                ]
            );



            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $Id)
    {
        //dd($request->all());
        DB::beginTransaction();

        try {
            $calllogs = CallLogs::find($Id);

            if (!$calllogs) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'calllogs not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_call_logs(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $Id,   // ✅ numeric
                    $request->caller_name,
                    $request->phone,
                    $request->call_type,
                    $request->purpose,
                    $request->message,
                    $request->forwarded_to,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // ModifiedDate
                    $request->ModifiedUser,   // CreatedUser      // varchar
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'calllogs updated successfully',
            ], 200);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $calllogId = CallLogs::find($id);
            
            if (empty($calllogId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'calllogId not found',
                ], 404);
            }

            DB::select('SELECT delete_call_logs(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'calllogId deleted successfully',
            ]);
        } catch (\Throwable $e) {
			DB::rollBack();
			return response()->json([
				'status' => 500,
				'error' => true,
				'message' => $e->getMessage(),
			], 500);
		}
    }

    public function callLogsReport(Request $request)
    {
        try {

            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date ?? null;
            $userId   = $request->userId ?? null;

            $data = DB::select(
                'SELECT * FROM public.calllogs_report(?, ? ,?)',
                [$fromDate, $toDate, $userId]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
