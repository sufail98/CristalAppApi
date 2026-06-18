<?php

namespace App\Http\Controllers;
use App\Models\ReligionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ReligionCategoryController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_religion_categories(?, ?)',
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
    public function show($ReligionCategoryId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_religion_category_byid(?)',
            [$ReligionCategoryId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'religioncategory not found'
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
                'SELECT public.insert_religion_category(?, ?, ?, ?, ?)',
                [
                    (ReligionCategory::max('ReligionCategoryId') ?? 0) + 1,

                    $request->ReligionCategory,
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

    public function update(Request $request, $ReligionCategoryId)
{
    DB::beginTransaction();

    try {
        $ReligionCategory = ReligionCategory::find($ReligionCategoryId);

        if (!$ReligionCategory) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Religioncategory not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_religioncategory(?, ?, ?, ?,?)',
            [
                $ReligionCategoryId,              // numeric
                $request->ReligionCategory,
                $request->branchId,    // varchar
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Religioncategory updated successfully',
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
            $ReligionCategory = ReligionCategory::find($id);
            
            if (empty($ReligionCategory)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'religioncategory not found',
                ], 404);
            }

            DB::select('SELECT delete_religioncategory(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'religioncategory deleted successfully',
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
