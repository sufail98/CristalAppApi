<?php

namespace App\Http\Controllers;
use App\Models\ExamGradeSettings;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamGradeSettingsController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->query('branchId');
            $userId   = $request->query('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_exam_grade_settings(?, ?)',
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

    public function show($GradeSettingId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_exam_grade_settings_by_id(?)',
            [$GradeSettingId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'GradeSettingId not found'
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
                'SELECT public.insert_exam_grade_settings(?, ?, ?, ?, ?,?,?,?,?,?,?,?)',
                [
                    (ExamGradeSettings::max('GradeSettingId') ?? 0) + 1,

                    $request->GradeSettingName,
                    $request->Description,
                    $request->GradePlanId,
                    $request->GradePoint,
                    $request->PercentageMin,
                    $request->PercentageMax,
                    $request->Result,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser   // CreatedUser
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

    public function update(Request $request, $GradeSettingId)
    {
        DB::beginTransaction();

        try {
            $GradeSetting = ExamGradeSettings::find($GradeSettingId);

            if (!$GradeSetting) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> ' GradeSettings not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_exam_grade_settings(?, ?, ?, ?,?,?,?,?,?,?,?,?)',
                [
                    $GradeSettingId,
                    $request->GradeSettingName,
                    $request->Description,
                    $request->GradePlanId,
                    $request->GradePoint,
                    $request->PercentageMin,
                    $request->PercentageMax,
                    $request->Result,
                    $request->Status,
                    $request->branchId,// varchar
                    now(),                    // timestamp
                    $request->ModifiedUser    // varchar
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'GradeSettings updated successfully',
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
            $GradeSettingId = ExamGradeSettings::find($id);
            
            if (empty($GradeSettingId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'examGradeSettingId not found',
                ], 404);
            }

            DB::select('SELECT delete_exam_grade_settings(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'examGradeSettingId deleted successfully',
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
