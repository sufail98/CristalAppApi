<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryBookIssueStaff;
use Illuminate\Support\Facades\DB;



class LibraryBookIssueStaffController extends Controller
{


      public function index(Request $request)
    {
        try {

            // ✅ Get values from POST body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_library_book_issue_staff(?, ?)',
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
            'SELECT * FROM public.get_library_book_issue_staff_by_id(?)',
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
        DB::beginTransaction();

        try {

            DB::select(
                'SELECT public.insert_library_book_issue_staff(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (LibraryBookIssueStaff::max('BookIssueId') ?? 0) + 1,

                    $request->IssueNo,
                    $request->IssueDate,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->EmployeeId,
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

      public function update(Request $request, $BookIssueId)
    {
        DB::beginTransaction();

        try {
            $BookIssue = LibraryBookIssueStaff::find($BookIssueId);

            if (!$BookIssue) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'BookIssueId not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_library_book_issue_staff(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $BookIssueId,
                    $request->IssueNo,
                    $request->IssueDate,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->EmployeeId,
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
                'message'=> 'BookIssueId updated successfully',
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
            $BookIssueId = LibraryBookIssueStaff::find($id);
            
            if (empty($BookIssueId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'LibraryBookIssueStaff not found',
                ], 404);
            }

            DB::select('SELECT delete_library_book_issue_staff(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'LibraryBookIssueStaff deleted successfully',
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

