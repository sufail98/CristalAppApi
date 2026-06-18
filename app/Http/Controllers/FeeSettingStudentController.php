<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeSettingStudent;
use Illuminate\Support\Facades\DB;

class FeeSettingStudentController extends Controller
{
    public function index(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_all_feesettingstudent(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $request->branchId ?? null,
                    $request->accyear ?? null,
                    $request->fromdate ?? null,
                    $request->todate ?? null,
                    $request->admno ?? null,
                    $request->standardId ?? null,
                    $request->divisionId ?? null,
                    $request->name ?? null,
                    $request->userId ?? null
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

        public function show($id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_feesettingstudent_by_id(?)',
                [$id]
            );

            // 🔍 Check if data exists
            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Record not found',
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'data'    => $result,
            ]);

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
        DB::beginTransaction();

        try {

            DB::statement(
                'SELECT public.insert_feesettingstudent(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (FeeSettingStudent::max('StudentFeeSettingId') ?? 0) + 1,
                    $request->AccYear,
                    $request->Date,
                    $request->Admno,
                    $request->FeeMonthId,
                    $request->LedgerId,
                    $request->Narration,
                    $request->Amount,
                    $request->Status,
                    $request->branchId,
                    now(),
                    $request->CreatedUser,
                    $request->taxtype,
                    $request->taxId
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'feesettingstudent Inserted Successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.update_feesettingstudent(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->AccYear,
                    $request->Date,
                    $request->Admno,
                    $request->FeeMonthId,
                    $request->LedgerId,
                    $request->Narration,
                    $request->Amount,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser,
                    $request->taxtype,
                    $request->taxId
                ]
            );

            if ($result[0]->status != 200) {
                DB::rollBack();

                return response()->json([
                    'status'  => $result[0]->status,
                    'error'   => true,
                    'message' => $result[0]->message,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated Successfully',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $result = DB::select(
                'SELECT * FROM public.delete_feesettingstudent(?)',
                [$id]
            );

            if ($result[0]->status != 200) {
                DB::rollBack();

                return response()->json([
                    'status'  => $result[0]->status,
                    'error'   => true,
                    'message' => $result[0]->message,
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Deleted Successfully',
            ]);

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
