<?php

namespace App\Http\Controllers;
use App\Models\ExamScholasticTerms;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ExamScholasticTermsController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_exam_scholastic_terms(?, ?)',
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
    public function show($ExamScholasticTermId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_exam_scholastic_term_by_id(?)',
            [$ExamScholasticTermId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'ExamScholasticTermId not found'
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
                'SELECT public.insert_exam_scholastic_term(?, ?, ?, ?, ?, ?)',
                [
                    (ExamScholasticTerms::max('ExamScholasticTermId') ?? 0) + 1,

                    $request->ExamScholasticTermName,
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
    
    public function update(Request $request, $ExamScholasticTermId)
    {
        DB::beginTransaction();

        try {
            $ExamScholasticTerms = ExamScholasticTerms::find($ExamScholasticTermId);

            if (!$ExamScholasticTerms) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'ExamScholasticTerms not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_exam_scholastic_term(?, ?, ?, ?, ?, ?) AS success',
                [
                    $ExamScholasticTermId,              // ✅ REQUIRED
                    $request->ExamScholasticTermName,
                    $request->Status,
                    $request->branchId,
                    now(),                              // ModifiedDate
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'ExamScholasticTerms updated successfully',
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
            $ExamScholasticTermId = ExamScholasticTerms::find($id);
            
            if (empty($ExamScholasticTermId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'ExamScholasticTermId not found',
                ], 404);
            }

            DB::select('SELECT delete_exam_scholastic_term(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'ExamScholasticTermId deleted successfully',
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
