<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeSetting;
use Illuminate\Support\Facades\DB;

class FeeSettingController extends Controller
{
        public function index(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_all_feesetting(?::integer, ?::varchar, ?::numeric, ?::numeric, ?::varchar)',
                [
                    $request->branchId ?: null,
                    $request->accyear ?: null,
                    $request->class ?: null,
                    $request->feemonth ?: null,
                    $request->userId ?: null
                ]
            );
            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage(),
            ], 500);
        }
    }


    public function show($id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_feesetting_by_id(?)',
                [$id]
            );

            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'FeeSetting not found',
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result[0]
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
                'SELECT * FROM public.insert_feesetting(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (FeeSetting::max('FeeSettingId') ?? 0) + 1,
                    $request->AccYear,
                    $request->LedgerId,
                    $request->StandardId,
                    $request->FeeMonthId,
                    $request->Amount,
                    $request->StartingDate,
                    $request->DueDate,
                    $request->Refundable,
                    $request->NewAdmission,
                    $request->Consession,
                    $request->Status,
                    $request->taxId,
                    $request->taxType,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'FeeSetting Inserted Successfully',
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
    public function update(Request $request, $FeeSettingId)
    {
        DB::beginTransaction();

        try {

            $FeeSetting = FeeSetting::find($FeeSettingId);

            if (!$FeeSetting) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'FeeSetting not found',
                ], 404);
            }

            DB::select(
                'SELECT * FROM public.update_feesetting(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $FeeSettingId,
                    $request->AccYear,
                    $request->LedgerId,
                    $request->StandardId,
                    $request->FeeMonthId,
                    $request->Amount,
                    $request->StartingDate,
                    $request->DueDate,
                    $request->Refundable,
                    $request->NewAdmission,
                    $request->Consession,
                    $request->Status,
                    $request->taxId,
                    $request->taxType,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'FeeSetting updated successfully',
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

            $exists = FeeSetting::find($id);

            if (!$exists) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'FeeSetting not found',
                ], 404);
            }

            DB::select(
                'SELECT * FROM public.delete_feesetting(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'FeeSetting deleted successfully',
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

}