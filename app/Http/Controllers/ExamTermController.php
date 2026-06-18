<?php

namespace App\Http\Controllers;
use App\Models\ExamTerm;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ExamTermController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_examterm(?, ?)',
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

    public function show($ExamTermId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_exam_term_by_id(?)',
            [$ExamTermId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'ExamTermId not found'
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

            // Check duplicate ExamTermName (case insensitive)
            $exists = DB::table('tbl_ExamTerm')
                ->whereRaw('LOWER("ExamTermName") = LOWER(?)', [$request->ExamTermName])
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => 409,
                    'error'   => true,
                    'message' => 'Exam Term Name Already Exists'
                ], 409);
            }

            // Insert using function
            $result = DB::select(
                'SELECT public.insert_exam_term(?, ?, ?, ?, ?, ?)',
                [
                    (ExamTerm::max('ExamTermId') ?? 0) + 1,
                    $request->ExamTermName,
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
                'message' => 'Inserted Successfully'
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



    public function update(Request $request, $ExamTermId)
    {
        DB::beginTransaction();

        try {
            $ExamTerm = ExamTerm::find($ExamTermId);

            if (!$ExamTerm) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Exam term not found',
                ], 404);
            }

            // Duplicate check (case insensitive, excluding current id)
            $exists = DB::table('tbl_ExamTerm')
                ->whereRaw('LOWER("ExamTermName") = LOWER(?)', [$request->ExamTermName])
                ->where('branchId', $request->branchId)
                ->where('ExamTermId', '!=', $ExamTermId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message'=> 'Exam Term Name Already Exists'
                ], 409);
            }

            DB::select(
                'SELECT public.update_exam_term(?, ?, ?, ?, ?, ?)',
                [
                    $ExamTermId,
                    $request->ExamTermName,
                    $request->Status,
                    $request->branchId,
                    now(),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Exam term updated successfully',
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
            $ExamTermId = ExamTerm::find($id);
            
            if (empty($ExamTermId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'ExamTermId not found',
                ], 404);
            }

            DB::select('SELECT delete_exam_term(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'ExamTermId deleted successfully',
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
