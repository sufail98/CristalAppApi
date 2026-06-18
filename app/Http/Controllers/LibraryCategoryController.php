<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryCategory;
use Illuminate\Support\Facades\DB;


class LibraryCategoryController extends Controller
{


     public function index(Request $request)
    {
        try {

            $branchId = $request->branchId ?? null;
            $userId   = $request->userId ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_library_category(?, ?)',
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
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
     public function show($CategoryId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_library_category_by_id(?)',
            [$CategoryId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'CategoryId not found'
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
                'SELECT public.insert_library_category(?, ?, ?, ?, ?, ?
                    )',
                [
                    (LibraryCategory::max('CategoryId') ?? 0) + 1,

                    $request->CategoryName,
                    $request->Narration,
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

    public function update(Request $request, $CategoryId)
    {
      DB::beginTransaction();

      try {
        $Category = LibraryCategory::find($CategoryId);

        if (!$Category) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'librarycategoryId not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_library_category(?, ?, ?, ?, ?, ?)',
            [
                $CategoryId,
                $request->CategoryName,
                $request->Narration,
                $request->branchId,
                now()->setTimezone('Asia/Kolkata'),        
                $request->ModifiedUser   // modifiedUser
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'librarycategory updated successfully',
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
            $CategoryId = LibraryCategory::find($id);
            
            if (empty($CategoryId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'CategoryId not found',
                ], 404);
            }

            DB::select('SELECT delete_library_category(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'CategoryId deleted successfully',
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
