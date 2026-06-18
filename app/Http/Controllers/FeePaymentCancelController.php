<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeePaymentCancel;
use Illuminate\Support\Facades\DB;


class FeePaymentCancelController extends Controller
{

     public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_fee_payment_cancel(?, ?)',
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

    public function show($id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_fee_payment_cancel_by_id(?)',
                [$id]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Record not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => $result[0],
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
        //dd($request);
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.insert_fee_payment_cancel(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (DB::table('tbl_FeePaymentCancel')->max('FeeCancelId') ?? 0) + 1,
                    $request->FeePaymentDetailsId,
                    $request->AccYear,
                    $request->AdmNo,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->FeeMonthId,
                    $request->LedgerId,
                    $request->FeeCancelDate,
                    $request->Amount,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
            ], 201);
                // return response()->json([
                //     'status'  => $result[0]->status ?? 500,
                //     'error'   => ($result[0]->status ?? 500) != 200,
                //     'message' => $result[0]->message ?? 'Something went wrong',
                // ], ($result[0]->status ?? 500));

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.update_fee_payment_cancel(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id, // ✅ use ID from URL
                    $request->FeePaymentDetailsId,
                    $request->AccYear,
                    $request->AdmNo,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->FeeMonthId,
                    $request->LedgerId,
                    $request->FeeCancelDate,
                    $request->Amount,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                    'status'  => 201,
                    'error'   => false,
                    'message' => 'updated Successfully',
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

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $result = DB::select(
                'SELECT * FROM public.delete_fee_payment_cancel(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                    'status'  => 201,
                    'error'   => false,
                    'message' => 'deleted Successfully',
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

}
