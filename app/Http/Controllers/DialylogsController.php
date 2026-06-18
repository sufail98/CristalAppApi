<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dialylogs;
use Illuminate\Support\Facades\DB;

class DialylogsController extends Controller
{


   public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_dailylogs(?, ?)',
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

    public function show($DailyLogsId)
    {
      try {
        $result = DB::select(
            'SELECT * FROM public.get_dailylogs_by_id(?)',
            [(int) $DailyLogsId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'DailyLogsId not found'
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
                'SELECT public.insert_dailylogs(?, ?, ?, ?, ?, ?, ?)',
                [
                    (Dialylogs::max('DailyLogsId') ?? 0) + 1,

                    $request->log_date,
                    $request->notes,
                    $request->created_by,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser,   // CreatedUser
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
            $Dialylogs = Dialylogs::find($Id);

            if (!$Dialylogs) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Dialylogs not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_dailylogs( ?, ?, ?, ?, ?, ?, ?)',
                [
                    $Id,   // ✅ numeric
                    $request->log_date,
                    $request->notes,
                    $request->created_by,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // ModifiedDate
                    $request->ModifiedUser ,  // CreatedUser      // varchar
                    $request->branchId
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Dialylogs updated successfully',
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
            $Dialylogs = Dialylogs::find($id);
            
            if (empty($Dialylogs)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Dialylogs not found',
                ], 404);
            }

            DB::select('SELECT delete_dailylogs(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Dialylogs deleted successfully',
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


    public function dailyLogsReport(Request $request)
    {
        try {

            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date ?? null;
            $userId   = $request->userId ?? null;

            // ✅ Call PostgreSQL function

            //logdate
            $data = DB::select(
                'SELECT * FROM public.dailylogs_report(?, ?, ?)',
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
