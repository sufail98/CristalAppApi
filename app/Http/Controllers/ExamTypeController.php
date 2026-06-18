<?php

namespace App\Http\Controllers;
use App\Models\ExamType;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ExamTypeController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_exam_type_by_branch(?, ?)',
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

    public function show($ExamTypeId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_exam_type_by_id(?)',
            [$ExamTypeId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'ExamTypeId not found'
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
        DB::beginTransaction();

        try {

            // Duplicate check
            $exists = DB::table('tbl_ExamType')
                ->whereRaw('LOWER("ExamTypeName") = LOWER(?)', [$request->ExamTypeName])
                ->where('branchId', $request->branchId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message'=> 'Exam Type Name Already Exists'
                ], 409);
            }

            DB::select(
                'SELECT public.insert_exam_type(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (ExamType::max('ExamTypeId') ?? 0) + 1,
                    $request->OrderNo,
                    $request->ExamTypeName,
                    $request->Weightage,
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

            // Duplicate check (ignore current id)
            $exists = DB::table('tbl_ExamType')
                ->whereRaw('LOWER("ExamTypeName") = LOWER(?)', [$request->ExamTypeName])
                ->where('branchId', $request->branchId)
                ->where('ExamTypeId', '!=', $id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message'=> 'Exam Type Name Already Exists'
                ], 409);
            }

            $result = DB::select(
                'SELECT * FROM public.update_exam_type(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (int)$id,
                    $request->OrderNo,
                    $request->ExamTypeName,
                    $request->Weightage,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated Successfully',
            ], 200);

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
            $ExamTypeId = ExamType::find($id);
            
            if (empty($ExamTypeId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'ExamTypeId not found',
                ], 404);
            }

            DB::select('SELECT delete_exam_type(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'ExamTypeId deleted successfully',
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
}
