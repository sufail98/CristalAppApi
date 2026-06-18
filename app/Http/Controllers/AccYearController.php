<?php

namespace App\Http\Controllers;
use App\Models\AccYear;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AccYearController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_accyears(?, ?)',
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
    public function show($AccYearId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_accyear_byid(?)',
            [$AccYearId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'AccYearId not found'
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
                'SELECT public.insert_accyear(?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (AccYear::max('AccYearId') ?? 0) + 1,
                    $request->AccYear,
                    $request->fromDate,
                    $request->toDate,
                    $request->status,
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
    public function update(Request $request, $AccYearId)
{
    DB::beginTransaction();

    try {
        $AccYear = AccYear::find($AccYearId);

        if (!$AccYear) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'accyear not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_accyear(?, ?, ?, ?,?, ?, ?, ?)',
            [
                $AccYearId,
                $request->AccYear,
                $request->fromDate,
                $request->toDate,              // numeric
                $request->status,
                $request->branchId,// varchar
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'accyear updated successfully',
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
            $AccYearId = AccYear::find($id);
            
            if (empty($AccYearId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'accyear not found',
                ], 404);
            }

            DB::select('SELECT delete_accyear(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'AccYear deleted successfully',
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
