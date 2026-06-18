<?php

namespace App\Http\Controllers;
use App\Models\EmployeeCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class EmployeeCategoryController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_employeecategory(?, ?)',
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
    
    public function show($EmployeeCategoryId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_employeecategory_byid(?)',
            [$EmployeeCategoryId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'employeecategory not found'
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

            // Validate request
            $request->validate([
                'EmployeeCategory' => 'required|string|max:255',
                'branchId' => 'required|integer',
                'CreatedUser' => 'required|string|max:100'
            ]);

            // Duplicate check (case-insensitive)
            $exists = DB::table('tbl_EmployeeCategory')
                ->whereRaw('LOWER("EmployeeCategory") = LOWER(?)', [$request->EmployeeCategory])
                ->where('branchId', $request->branchId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 409,
                    'error' => true,
                    'message' => 'Employee Category already exists'
                ], 409);
            }

            // Generate next ID
            $EmployeeCategoryId = (EmployeeCategory::max('EmployeeCategoryId') ?? 0) + 1;

            // Call PostgreSQL function
            DB::select(
                'SELECT public.insert_employeecategory(?, ?, ?, ?, ?, ?)',
                [
                    $EmployeeCategoryId,
                    $request->EmployeeCategory,
                    $request->Narration,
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
                'EmployeeCategoryId' => $EmployeeCategoryId
            ], 201);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    public function update(Request $request, $EmployeeCategoryId)
    {
        DB::beginTransaction();

        try {

            $EmployeeCategory = EmployeeCategory::find($EmployeeCategoryId);

            if (!$EmployeeCategory) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'Employee category not found',
                ], 404);
            }

            // Duplicate Check
            $duplicate = DB::table('tbl_EmployeeCategory')
                ->where('EmployeeCategory', $request->EmployeeCategory)
                ->where('branchId', $request->branchId)
                ->where('EmployeeCategoryId', '!=', $EmployeeCategoryId)
                ->exists();

            if ($duplicate) {
                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message'=> 'Employee category already exists'
                ], 409);
            }

            // Update Function Call
            DB::select(
                'SELECT public.update_employeecategory(?, ?, ?, ?, ?, ?)',
                [
                    $EmployeeCategoryId,
                    $request->EmployeeCategory,
                    $request->Narration,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Employee category updated successfully',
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
            $EmployeeCategoryId = EmployeeCategory::find($id);
            
            if (empty($EmployeeCategoryId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'employeecategory not found',
                ], 404);
            }

            DB::select('SELECT delete_employeecategory(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'employeecategory deleted successfully',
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
