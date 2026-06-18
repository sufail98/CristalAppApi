<?php

namespace App\Http\Controllers;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DivisionController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_division(?, ?)',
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
    public function show($DivisionId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_division_byid(?)',
            [$DivisionId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'division not found'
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
                'SELECT public.insert_division(?, ?, ?, ?, ?)',
                [
                    (Division::max('DivisionId') ?? 0) + 1,

                    $request->Division,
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
    public function update(Request $request, $DivisionId)
    {
        DB::beginTransaction();

        try {
            $Division = Division::find($DivisionId);

            if (!$Division) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'division not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_division(?, ?, ?, ?,?)',
                [
                    $DivisionId,              // numeric
                    $request->Division,
                    $request->branchId,// varchar
                    now(),                    // timestamp
                    $request->ModifiedUser    // varchar
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Division updated successfully',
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
            $DivisionId = Division::find($id);
            
            if (empty($DivisionId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'division not found',
                ], 404);
            }

            DB::select('SELECT delete_division(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'division deleted successfully',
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
