<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeMonth;
use Illuminate\Support\Facades\DB;


class FeeMonthController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;
            $busMonth = $request->busMonth;

            $branchId = ($branchId === 'null' || $branchId === null)
                ? null
                : (int) $branchId;

            $userId = ($userId === 'null' || $userId === null)
                ? null
                : (string) $userId;

            // Convert array to PostgreSQL array format
            $busMonth = empty($busMonth)
                ? null
                : '{' . implode(',', $busMonth) . '}';

            $result = DB::select(
                'SELECT * FROM public.get_feemonth(
                    ?::integer,
                    ?::varchar,
                    ?::text[]
                )',
                [
                    $branchId,
                    $userId,
                    $busMonth
                ]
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
    public function show($FeeMonthId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_feemonth_by_id(?)',
                [$FeeMonthId]
            );

            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'FeeMonth not found',
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result[0]   // return single record
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.insert_feemonth(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (FeeMonth::max('FeeMonthId') ?? 0) + 1,
                    $request->FeeMonth,
                    $request->OrderNo,
                    $request->BusMonth,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => $result[0]->status,
                'error'   => $result[0]->status != 200,
                'message' => $result[0]->message,
            ], $result[0]->status);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function update(Request $request, $FeeMonthId)
    {
        DB::beginTransaction();

        try {

            $FeeMonth = FeeMonth::find($FeeMonthId);

            if (!$FeeMonth) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'FeeMonth not found',
                ], 404);
            }

            DB::select(
                'SELECT * FROM public.update_feemonth(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $FeeMonthId,
                    $request->FeeMonth,
                    $request->OrderNo,
                    $request->BusMonth,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'FeeMonth updated successfully',
            ]);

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

            $FeeMonth = FeeMonth::find($id);

            if (empty($FeeMonth)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'FeeMonth not found',
                ], 404);
            }

            DB::select(
                'SELECT delete_feemonth(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'FeeMonth deleted successfully',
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
     public function getOrderNo()
    {
        try {
            // Call function
            $data = DB::select('SELECT * FROM public.get_feemonth_orderno()');

            // Convert to collection and get max
            $maxOrderNo = (collect($data)->max('OrderNo') ?? 0) + 1;

            // Handle empty case
            $maxOrderNo = $maxOrderNo ?? 0;

            return response()->json([
                'status' => 200,
                'error'  => false,
                'OrderNo' => $maxOrderNo
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage()
            ]);
        }
    }

}