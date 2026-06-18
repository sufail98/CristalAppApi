<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryBookReturnStaff;
use Illuminate\Support\Facades\DB;


class LibraryBookReturnStaffController extends Controller
{
      public function index(Request $request)
    {
        try {

            // ✅ Get values from POST body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_library_book_return_staff(?, ?)',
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
    public function show($BookReturnId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_library_book_return_staff_by_id(?)',
            [$BookReturnId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'BookReturnId not found'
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
                'SELECT public.insert_library_book_return_staff(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (LibraryBookReturnStaff::max('BookReturnId') ?? 0) + 1,

                    $request->BookReturnNo,
                    $request->BookIssueId,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->EmployeeId,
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

    public function update(Request $request, $BookReturnId)
    {
        DB::beginTransaction();

        try {
            $LibraryBookReturnStaff = LibraryBookReturnStaff::find($BookReturnId);

            if (!$LibraryBookReturnStaff) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'LibraryBookReturnStaff not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_library_book_return_staff(?, ?, ?, ?,?, ?, ?, ?, ?, ?)',
                [
                    $BookReturnId,              // numeric
                    $request->BookReturnNo,
                    $request->BookIssueId,
                    $request->ReturnDate,
                    $request->BookDetailsId,
                    $request->EmployeeId,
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
                'message'=> 'LibraryBookReturnStaff updated successfully',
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
            $BookReturnId = LibraryBookReturnStaff::find($id);
            
            if (empty($BookReturnId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'BookReturnId not found',
                ], 404);
            }

            DB::select('SELECT delete_library_book_return_staff(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'BookReturnId deleted successfully',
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
