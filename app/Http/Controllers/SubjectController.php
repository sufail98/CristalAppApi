<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SubjectController extends Controller
{
    public function index(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_all_subjects(?, ?)',
                [
                    $request->branchId,
                    $request->userId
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
                'message' => $e->getMessage()
            ]);
        }
    }


    public function show($SubjectId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_subject_byid(?)',
            [$SubjectId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'subject not found'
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
                'SELECT public.insert_subject(?, ?, ?, ?, ?,?,?)',
                [
                    (Subject::max('SubjectId') ?? 0) + 1,

                    $request->SubjectName,
                    $request->ShortName,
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

    public function update(Request $request, $SubjectId)
    {
        DB::beginTransaction();

        try {
            $Subject = Subject::find($SubjectId);

            if (!$Subject) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'subject not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_subject(?, ?, ?, ?,?,?,?)',
                [
                    $SubjectId,
                    $request->SubjectName,
                    $request->ShortName,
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
                'message'=> 'subject updated successfully',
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
            $SubjectId = Subject::find($id);

            if (empty($SubjectId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'subject not found',
                ], 404);
            }

            DB::select('SELECT delete_subject(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'subject deleted successfully',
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