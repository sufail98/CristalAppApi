<?php

namespace App\Http\Controllers;
use App\Models\ExamScholasticActivities;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class ExamScholasticActivitiesController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_exam_scholastic_activities(?, ?)',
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


public function show($ScholasticActivitiesId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_exam_scholastic_activity_by_id(?)',
            [$ScholasticActivitiesId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'ScholasticActivitiesId not found'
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
                'SELECT public.insert_exam_scholastic_activities(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (ExamScholasticActivities::max('ScholasticActivitiesId') ?? 0) + 1,

                    $request->OrderNo,
                    $request->ScholasticActivities,
                    $request->Part,
                    $request->Weightage,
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
    
    public function update(Request $request, $ScholasticActivitiesId)
    {
        DB::beginTransaction();

        try {
            $ExamScholasticActivities = ExamScholasticActivities::find($ScholasticActivitiesId);

            if (!$ExamScholasticActivities) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'ScholasticActivitiesId not found',
                ], 404);
            }

            DB::selectOne(
                'SELECT public.update_exam_scholastic_activities(?, ?, ?, ?, ?, ?, ?, ?, ?) AS success',
                [
                    $ScholasticActivitiesId,              // ✅ MISSING FIX
                    $request->OrderNo,
                    $request->ScholasticActivities,
                    $request->Part,
                    $request->Weightage,
                    $request->Status,
                    $request->branchId,
                    now(),                                // ModifiedDate
                    $request->ModifiedUser
                ]
            );


            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'ScholasticActivitiesId updated successfully',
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
            $ScholasticActivitiesId = ExamScholasticActivities::find($id);
            
            if (empty($ScholasticActivitiesId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'ScholasticActivitiesId not found',
                ], 404);
            }

            DB::select('SELECT delete_exam_scholastic_activity(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'ScholasticActivitiesId deleted successfully',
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
