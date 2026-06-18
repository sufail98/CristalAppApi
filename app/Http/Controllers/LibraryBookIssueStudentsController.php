<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryBookIssueStudents;
use Illuminate\Support\Facades\DB;


class LibraryBookIssueStudentsController extends Controller
{

       public function index(Request $request)
    {
        try {

            // ✅ Get values from POST body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_library_book_issue_students(?, ?)',
                [
                    $branchId,
                    $userId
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
      public function show($BookIssueId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_library_book_issue_students_by_id(?)',
            [$BookIssueId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'BookIssueId not found'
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
                'SELECT public.insert_library_book_issue_students(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (LibraryBookIssueStudents::max('BookIssueId') ?? 0) + 1,

                    $request->IssueNo,
                    $request->AccYear,
                    $request->IssueDate,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->Admno,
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

    public function update(Request $request, $BookIssueId)
    {
        DB::beginTransaction();

        try {
            $LibraryBookIssueStudents = LibraryBookIssueStudents::find($BookIssueId);

            if (!$LibraryBookIssueStudents) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'LibraryBookIssueStudents not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_library_book_issue_students(?, ?, ?, ?,?, ?, ?, ?, ?, ?, ?)',
                [
                    $BookIssueId,              // numeric
                    $request->IssueNo,
                    $request->AccYear,
                    $request->IssueDate,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->Admno,
                    $request->Status,
                    $request->branchId,
                    now(),                    // timestamp
                    $request->ModifiedUser    // varchar
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'LibraryBookIssueStudents updated successfully',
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
            $BookIssueId = LibraryBookIssueStudents::find($id);
            
            if (empty($BookIssueId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'LibraryBookIssueStudents not found',
                ], 404);
            }

            DB::select('SELECT delete_library_book_issue_students(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'LibraryBookIssueStudents deleted successfully',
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
