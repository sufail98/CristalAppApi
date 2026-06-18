<?php

namespace App\Http\Controllers;
use App\Models\MadrassaStandard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MadrassaStandardController extends Controller
{
    public function index(Request $request)
    {
        try {

            // ✅ both from request body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_madrassa_standard(?, ?)',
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
            'SELECT * FROM public.get_madrassa_standard_byid(?)',
            [$StandardId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'madrassastandard not found'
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
                'SELECT public.insert_madrassa_standard(?, ?, ?, ?, ?)',
                [
                    (MadrassaStandard::max('StandardId') ?? 0) + 1,

                    $request->Standard,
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
    public function update(Request $request, $StandardId)
{
    DB::beginTransaction();

    try {
        $Standard = MadrassaStandard::find($StandardId);

        if (!$StandardId) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'MadrassaStandard not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_madrassa_standard(?, ?, ?, ?,?)',
            [
                $StandardId,              // numeric
                $request->Standard,
                $request->branchId,// varchar
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'MadrassaStandard updated successfully',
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
            $StandardId = MadrassaStandard::find($id);
            
            if (empty($StandardId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Standard not found',
                ], 404);
            }

            DB::select('SELECT delete_madrassa_standard(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Standard deleted successfully',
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
