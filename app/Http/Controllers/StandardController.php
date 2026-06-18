<?php

namespace App\Http\Controllers;
use App\Models\Standard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StandardController extends Controller
{

    public function index(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_all_standard(?, ?)',
                [
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function show($StandardId)
{
    try {

        $result = DB::select(
            'SELECT * FROM public.get_standard_by_id(?)',
            [$StandardId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Standard not found'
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
                'SELECT public.insert_standard(?, ?, ?, ?, ?, ?, ?)',
                [
                    (Standard::max('StandardId') ?? 0) + 1,

                    $request->Standard,
                    $request->StandardWord,
                    $request->OrderNo,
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
        $Standard = Standard::find($StandardId);

        if (!$Standard) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'standard not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_standard(?, ?, ?, ?,?,? ,?)',
            [
                $StandardId,              // numeric
                $request->Standard,
                $request->StandardWord,
                $request->OrderNo,
                $request->branchId,
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'standard updated successfully',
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
            $StandardId = Standard::find($id);
            
            if (empty($StandardId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'standard not found',
                ], 404);
            }

            DB::select('SELECT delete_standard(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'standard deleted successfully',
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
