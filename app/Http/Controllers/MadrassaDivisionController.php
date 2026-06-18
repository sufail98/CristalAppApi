<?php

namespace App\Http\Controllers;
use App\Models\MadrassaDivision;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MadrassaDivisionController extends Controller
{
    public function index(Request $request)
    {
        try {

            // ✅ both from request body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_madrassa_division(?, ?)',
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
    public function show($StandardId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_madrassa_division_byid(?)',
            [$StandardId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'madrassadivision not found'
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
                'SELECT public.insert_madrassa_division(?, ?, ?, ?, ?)',
                [
                    (MadrassaDivision::max('DivisionId') ?? 0) + 1,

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
        $Division = MadrassaDivision::find($DivisionId);

        if (!$Division) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'MadrassaDivision not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_madrassa_division(?, ?, ?, ?, ?)',
            [
                $DivisionId,
                $request->Division,
                $request->branchId,
                now(),
                $request->ModifiedUser
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'MadrassaDivision updated successfully',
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
            $DivisionId = MadrassaDivision::find($id);
            
            if (empty($DivisionId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'MadrassaDivision not found',
                ], 404);
            }

            DB::select('SELECT delete_madrassa_division(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'MadrassaDivision deleted successfully',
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
