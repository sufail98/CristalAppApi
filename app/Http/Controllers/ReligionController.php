<?php

namespace App\Http\Controllers;
use App\Models\Religion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ReligionController extends Controller
{
    
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_religions(?, ?)',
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
    
    public function show($ReligionId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_religion_byid(?)',
            [$ReligionId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'religion not found'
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
                'SELECT public.insert_religion(?, ?, ?, ?, ?)',
                [
                    (Religion::max('ReligionId') ?? 0) + 1,

                    $request->Religion,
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

    public function update(Request $request, $ReligionId)
{
    DB::beginTransaction();

    try {
        $religion = Religion::find($ReligionId);

        if (!$religion) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Religion not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_religion(?, ?, ?, ?,?)',
            [
                $ReligionId,              // numeric
                $request->Religion,
                $request->branchId,// varchar
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Religion updated successfully',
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
            $ReligionId = Religion::find($id);
            
            if (empty($ReligionId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'religion not found',
                ], 404);
            }

            DB::select('SELECT delete_religion(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'religion deleted successfully',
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
