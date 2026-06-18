<?php

namespace App\Http\Controllers;
use App\Models\Nationality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class NationalityController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_nationalities(?, ?)',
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
    public function show($NationalityId)
    {
      try {
        $result = DB::select(
            'SELECT * FROM public.get_nationality_by_id(?)',
            [(int) $NationalityId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Nationality not found'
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
                'SELECT public.insert_nationality(?, ?, ?, ?, ?)',
                [
                    (Nationality::max('NationalityId') ?? 0) + 1,

                    $request->Nationality,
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

    
    public function update(Request $request, $NationalityId)
{
    //dd($request->all());
    DB::beginTransaction();

    try {
        // Find record using model
        $nationality = Nationality::find($NationalityId);

        if (!$nationality) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Nationality not found',
            ], 404);
        }

        // Call PostgreSQL function with SCALAR values
        DB::select(
            'SELECT public.update_nationality(?, ?, ?, ?, ?)',
            [
                $NationalityId,   // ✅ numeric
                $request->Nationality,          // varchar
                $request->branchId,                   // integer / null
                now('Asia/Kolkata'),                  // timestamp
                $request->ModifiedUser,        // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Nationality updated successfully',
        ], 200);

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
            $NationalityId = Nationality::find($id);
            
            if (empty($NationalityId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'nationality not found',
                ], 404);
            }

            DB::select('SELECT delete_nationality(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'nationality deleted successfully',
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
